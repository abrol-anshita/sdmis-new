<?php

namespace backend\controllers;

use Yii;
use result\models\LogPlaResultApi;
use common\models\caching\ModelCache;
use common\models\AuthItem;
use common\models\BeanstalkJob;
use components\Security;
use components\UllasApi;
use Exception;

/**
 * LogPlaResultController handles CRUD and status update operations 
 * for Log PLA result entries in the admin panel.
 *
 * @author Jasbeer Singh<jasbeer@inspheresolutions.in>
 */
class LogPlaResultController extends AdminController
{
    /**
     * Ensures the user has permission to access this module before executing any action.
     */
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::STREAM)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        return parent::beforeAction($action);
    }

    /**
     * Renders a summary view of the Log PLA results.
     */
    public function actionSummary()
    {
        if (!Yii::$app->user->can(AuthItem::LOG_PLA_RESULT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $searchModel = new \result\models\search\LogPlaResultApiSearch();
        $dataProvider = $searchModel->searchSummary(\Yii::$app->request->queryParams);

        return $this->render('summary', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Lists all Log PLA result entries.
     */
    public function actionIndex()
    {
        if (!Yii::$app->user->can(AuthItem::LOG_PLA_RESULT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $searchModel = new \result\models\search\LogPlaResultApiSearch();
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Displays the detailed view of a specific learner's PLA result.
     */
    public function actionView($learnerId)
    {
        if (!Yii::$app->user->can(AuthItem::LOG_PLA_RESULT_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        try {
            $model = LogPlaResultApi::findByLearnerId($learnerId, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);

            if ($model === NULL) {
                throw new \yii\web\HttpException("Invalid Log PLA Result!");
            }

            return $this->render('view', [
                'model' => $model
            ]);
        }
        catch (\Exception $ex) {
            echo $ex->getMessage(); die;
            throw new \yii\web\HttpException("Invalid request.");
        }
    }

    /**
     * Updates the status (Approved/Rejected) for one or more learners.
     */
    public function actionUpdateStatus()
    {
        ini_set("memory_limit", "-1");
        set_time_limit(0);

        try {
            if (!Yii::$app->user->can(AuthItem::LOG_PLA_RESULT_EDIT)) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }

            $postParams = Yii::$app->request->post();

            // Validate required input
            if (!isset($postParams['id']) || empty($postParams['id'])) {
                throw new \components\exceptions\AppException("Invalid learner Id!");
            }

            // Decrypt input parameters
            $status = (int) Security::cryptoAesDecrypt($postParams['status'], Yii::$app->params['hashKey']);
            $message = Security::cryptoAesDecrypt($postParams['message'], Yii::$app->params['hashKey']);
            $id = Security::cryptoAesDecrypt($postParams['id'], Yii::$app->params['hashKey']);
            $id = explode(',', $id);

            if (!in_array($status, [LogPlaResultApi::STATUS_APPROVED, LogPlaResultApi::STATUS_REJECTED])) {
                throw new \components\exceptions\AppException("Invalid status");
            }

            // Fetch models by ID
            $models = LogPlaResultApi::findById($id, [
                'mhtNoIn' => ['N/A'],
                'resultCount' => ModelCache::RETURN_ALL,
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);

            if ($models === NULL) {
                throw new \yii\web\HttpException("Invalid Learner ID!");
            }

            // Prepare data to send to Ullas API
            $apiData = ["ackRecords" => []];
            foreach($models as $model) {
                if ($status == LogPlaResultApi::STATUS_APPROVED) {
                    $apiData["ackRecords"][] = [
                        "nic_result_id" => (int) $model->nic_result_id,
                        "nios_status" => LogPlaResultApi::STATUS_APPROVED,
                        "mhtno" => LogPlaResultApi::generateMhtNo($model)
                    ];
                } else {
                    $apiData["ackRecords"][] = [
                        "nic_result_id" => (int) $model->nic_result_id,
                        "nios_status" => LogPlaResultApi::STATUS_REJECTED,
                        "discrepancy_details" => $message
                    ];
                }
            }

            // Send acknowledgment to Ullas API
            $ullasApiObj = new UllasApi();
            $ullasApiObj->acknowledgeRecords($apiData);

            $this->setSuccessMessage('Log PLA Result updated successfully.');
            return \components\Helper::outputJsonResponse(['success' => 1, 'message' => 'Log PLA Result updated successfully.']);
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    /**
     * Initiates a bulk PLA result status update via scheduler using Beanstalk.
     */
    public function actionUpdateStatusAll()
    {
        ini_set("memory_limit", "-1");
        set_time_limit(0);

        try {
            if (!Yii::$app->user->can(AuthItem::LOG_PLA_RESULT_EDIT)) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }

            $postParams = Yii::$app->request->post();

            if (!isset($postParams['examYear']) || empty($postParams['examYear'])) {
                // throw new \components\exceptions\AppException("Invalid learner Id!");
            }

            // Decrypt all required input fields
            $examYear = Security::cryptoAesDecrypt($postParams['examYear'], Yii::$app->params['hashKey']);
            $examMonth = Security::cryptoAesDecrypt($postParams['examMonth'], Yii::$app->params['hashKey']);
            $examDate = Security::cryptoAesDecrypt($postParams['examDate'], Yii::$app->params['hashKey']);
            $state = Security::cryptoAesDecrypt($postParams['state'], Yii::$app->params['hashKey']);
            $district = Security::cryptoAesDecrypt($postParams['district'], Yii::$app->params['hashKey']);
            $status = (int) Security::cryptoAesDecrypt($postParams['status'], Yii::$app->params['hashKey']);
            $message = Security::cryptoAesDecrypt($postParams['message'], Yii::$app->params['hashKey']);

            if (!in_array($status, [LogPlaResultApi::STATUS_APPROVED, LogPlaResultApi::STATUS_REJECTED])) {
                throw new \components\exceptions\AppException("Invalid status");
            }

            // Dispatch job to background queue
            $beanstalkJobId = BeanstalkJob::createBulkResultPlaSchedulerJob([
                'resultData' => [
                    'examYear' => $examYear, 
                    'examMonth' => $examMonth,
                    'examDate' => $examDate,
                    'state' => $state,
                    'district' => $district,
                    'status' => $status,
                    'message' => $message
                ]
            ]);

            $this->setSuccessMessage('Log PLA Result updated successfully.');
            return \components\Helper::outputJsonResponse(['success' => 1, 'message' => 'Log PLA Result updated successfully.']);
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    /**
     * Toggles the active status (is_active) of a PLA result by learner ID (GUID).
     */
    public function actionStatus($guid)
    {
        if (!Yii::$app->user->can(AuthItem::STREAM_EDIT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        try {
            $model = LogPlaResultApi::findByLearnerId($guid, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);

            if ($model === NULL) {
                throw new \components\exceptions\AppException("Invalid Stream!");
            }

            // Toggle active status
            $status = ($model->is_active == ModelCache::IS_ACTIVE_YES) ? ModelCache::IS_ACTIVE_NO : ModelCache::IS_ACTIVE_YES;
            $model->is_active = $status;
            $model->save(TRUE, ['is_active']);

            return \components\Helper::outputJsonResponse(['success' => 1, 'status' => $status]);
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException("Invalid request.");
        }
    }

    /**
     * Finds and returns a model by learner GUID.
     */
    private function findByModel($guid)
    {
        $model = LogPlaResultApi::findByLearnerId($guid, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if ($model === NULL) {
            throw new \components\exceptions\AppException("Invalid Stream!");
        }

        return $model;
    }
}
