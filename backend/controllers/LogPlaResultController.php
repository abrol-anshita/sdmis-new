<?php

namespace backend\controllers;

use Yii;
use result\models\LogPlaResultApi;
use common\models\caching\ModelCache;
use common\models\AuthItem;
use common\models\BeanstalkJob;
use common\models\location\District;
use common\models\location\State;
use components\Security;
use components\UllasApi;
use Exception;

/**
 * LogPlaResultController handles CRUD and status update operations 
 * for Log ULLAS result entries in the admin panel.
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
        if (!Yii::$app->user->can(AuthItem::LOG_PLA_RESULT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        return parent::beforeAction($action);
    }

    /**
     * Renders a summary view of the Log ULLAS results.
     */
    public function actionSummary()
    {
        if (!Yii::$app->user->can(AuthItem::LOG_PLA_RESULT_VIEW_BULK)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $searchModel = new \result\models\search\LogPlaResultApiSearch();
        $searchModel->scenario = \result\models\search\LogPlaResultApiSearch::SCENARIO_SUMMARY;
        $queryParams = \Yii::$app->request->queryParams;
        $dataProvider = null;
        if (is_array($queryParams) && isset($queryParams['LogPlaResultApiSearch']) && !empty($queryParams['LogPlaResultApiSearch']['exam_year'])  && !empty($queryParams['LogPlaResultApiSearch']['exam_month']) && !empty($queryParams['LogPlaResultApiSearch']['exam_date']) && !empty($queryParams['LogPlaResultApiSearch']['state'])) {
            $dataProvider = $searchModel->searchSummary($queryParams);
        }


        return $this->render('summary', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Lists all Log ULLAS result entries.
     */
    public function actionIndex($export = 0)
    {
        if (!Yii::$app->user->can(AuthItem::LOG_PLA_RESULT_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $searchModel = new \result\models\search\LogPlaResultApiSearch();
        
        $queryParams = \Yii::$app->request->queryParams;
        if ($export == 1) {
            set_time_limit(0);
            ini_set('memory_limit', '-1');
            $queryParams['LogPlaResultApiSearch']['page_size'] = 100000;
        }

        $searchModel->scenario = \result\models\search\LogPlaResultApiSearch::SCENARIO_LIST;
        $dataProvider = $searchModel->search($queryParams);
        if ($export == 1) {
            return $this->_export($dataProvider, $queryParams);
        }

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    private function _export($dataProvider, $queryParams)
    {
        $allocatedModels = $dataProvider->getModels();
        // echo "<pre>"; print_r(count($allocatedModels));die;
        $filename = 'ULLAS-RESULT-'.time().'.csv';
        
        $headerFields = [
                0 => 'Sr No',
                1 => 'NIC Result ID',
                2 => 'Learner ID',
                3 => 'Enrollment No',
                4 => 'MHTNO',
                5 => 'First Name',
                6 => 'Last Name',
                7 => 'Father Name',
                8 => 'Mother Name',
                9 => 'Age',
                10 => 'Gender',
                11 => 'Social Category',
                12 => 'Profession',
                13 => 'UDISE Code',
                14 => 'State',
                15 => 'District',
                16 => 'Mobile',
                17 => 'Exam ID',
                18 => 'Exam Title',
                19 => 'Exam Date',
                20 => 'Financial Year',
                21 => 'Total Marks',
                22 => 'Marks Status',
                23 => 'Status Key',
                24 => 'Reading',
                25 => 'Writing',
                26 => 'Numeracy',
                27 => 'Reading Grace Mark',
                28 => 'Writing Grace Mark',
                29 => 'Numeracy Grace Mark',
                30 => 'Exam Year',
                31 => 'Exam Month',
                32 => 'Result',
                33 => 'Result Date',
                34 => 'Created On',
                35 => 'Status',
                36 => 'Discrepancy Details',
                37 => 'NIC API Error',
            ];

        $output = "";
        for ($f = 0; $f < count($headerFields); $f++) {
            $output .= '"' . $headerFields[$f] . '",';
        }
        $output .= "\r\n";
        $stateParams = [];
        $districtParams = [];
        if (isset($queryParams['LogPlaResultApiSearch']['state'])) {
            $stateParams['nilpStateCode'] = (int) $queryParams['LogPlaResultApiSearch']['state'];
        }
        if (isset( $queryParams['LogPlaResultApiSearch']['district'])) {
            $districtParams['nilpDistrictCode'] = $queryParams['LogPlaResultApiSearch']['district'];
        }
        $stateList = State::getNilpStateDropdown($stateParams);
        $districtList = District::getNilpDistrictDropdown($districtParams);
        if(!empty($allocatedModels)){
            foreach ($allocatedModels as $key=>$model) {
                $output .= '"' . ($key+1) . '",' ; 
                $output .= '"' . $model->nic_result_id . '",' ; 
                $output .= '"' . $model->learner_id . '",' ; 
                $output .= '"' . $model->enrollment_no . '",' ; 
                $output .= '"' . $model->mhtno . '",' ; 
                $output .= '"' . $model->first_name . '",' ; 
                $output .= '"' . ($model->last_name != 'None' ? $model->last_name : '') . '",' ; 
                $output .= '"' . ($model->father_name != 'None' ? $model->father_name : '') . '",' ; 
                $output .= '"' . ($model->mother_name != 'None' ? $model->mother_name : '') . '",' ; 
                $output .= '"' . $model->age . '",' ; 
                $output .= '"' . (!empty($model->gender)?LogPlaResultApi::getGenderArr($model->gender):'') . '",' ; 
                $output .= '"' . $model->social_category . '",' ; 
                $output .= '"' . $model->profession . '",' ; 
                $output .= '"' . $model->udise_code . '",' ; 
                $output .= '"' . $stateList[(int) $model->state] . '",' ; 
                $output .= '"' . $districtList[$model->district] . '",' ; 
                $output .= '"' . $model->mobile . '",' ; 
                $output .= '"' . $model->exam_id . '",' ; 
                $output .= '"' . $model->exam_title . '",' ; 
                $output .= '"' . date('d-M-Y', strtotime($model->exam_date)) . '",' ; 
                $output .= '"' . $model->financial_year . '",' ; 
                $output .= '"' . $model->total_marks . '",' ; 
                $output .= '"' . $model->marks_status . '",' ; 
                $output .= '"' . $model->status_key . '",' ; 
                $output .= '"' . $model->reading . '",' ; 
                $output .= '"' . $model->writing . '",' ; 
                $output .= '"' . $model->numeracy . '",' ; 
                $output .= '"' . $model->reading_grace_mark . '",' ; 
                $output .= '"' . $model->writing_grace_mark . '",' ; 
                $output .= '"' . $model->numeracy_grace_mark . '",' ; 
                $output .= '"' . $model->exam_year . '",' ; 
                $output .= '"' . LogPlaResultApi::getMonthNameArr(str_pad($model->exam_month, 2, '0', STR_PAD_LEFT)) . '",' ; 
                $output .= '"' . $model->result . '",' ; 
                $output .= '"' . $model->result_date . '",' ; 
                $output .= '"' . date('d-M-Y', $model->created_on) . '",' ; 
                $output .= '"' . LogPlaResultApi::getLogResultPlaStatusTitle($model->status) . '",' ; 
                $output .= '"' . $model->discrepancy_details . '",' ; 
                $output .= '"' . $model->nic_api_error . '",' ;
                $output .= "\r\n";
            }
        }
        $response = Yii::$app->getResponse();
        $response->setDownloadHeaders($filename);
        $response->content = $output;
        return $response;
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
                throw new \yii\web\HttpException("Invalid Log ULLAS Result!");
            }

            return $this->render('view', [
                'model' => $model
            ]);
        } catch (\Exception $ex) {
            echo $ex->getMessage();
            die;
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
            $resultDate = Security::cryptoAesDecrypt($postParams['resultDate'], Yii::$app->params['hashKey']);
            $id = Security::cryptoAesDecrypt($postParams['id'], Yii::$app->params['hashKey']);
            $id = explode(',', $id);

            if (!in_array($status, [LogPlaResultApi::STATUS_APPROVED, LogPlaResultApi::STATUS_REJECTED])) {
                throw new \components\exceptions\AppException("Invalid status");
            }

            // Fetch models by ID
            $models = LogPlaResultApi::findById($id, [
                // 'mhtNoIn' => ['N/A'],
                'resultCount' => ModelCache::RETURN_ALL,
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);

            if ($models === NULL) {
                throw new \yii\web\HttpException("Invalid Learner ID!");
            }

            // Prepare data to send to Ullas API
            $apiData = ["ackRecords" => []];
            foreach ($models as $model) {
                if ($status == LogPlaResultApi::STATUS_APPROVED) {
                    $apiData["ackRecords"][] = [
                        "nic_result_id" => (int) $model->nic_result_id,
                        "nios_status" => LogPlaResultApi::STATUS_APPROVED,
                        "mhtno" => (!empty($model->mhtno) && $model->mhtno != 'N/A') ? $model->mhtno : LogPlaResultApi::generateMhtNo($model),
                        'result_date' => $resultDate,
                    ];
                    $model->save(true, ['result_date']);
                } else {
                    $apiData["ackRecords"][] = [
                        "nic_result_id" => (int) $model->nic_result_id,
                        "nios_status" => LogPlaResultApi::STATUS_REJECTED,
                        "discrepancy_details" => $message
                    ];
                }
                $model->result_date = $resultDate;
            }
            // print_r($apiData);die;
            // Send acknowledgment to Ullas API
            $ullasApiObj = new UllasApi();
            $ullasApiObj->acknowledgeRecords($apiData);

            $this->setSuccessMessage('Log ULLAS Result updated successfully.');
            return \components\Helper::outputJsonResponse(['success' => 1, 'message' => 'Log ULLAS Result updated successfully.']);
        } catch (\Exception $ex) {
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
            $resultDate = Security::cryptoAesDecrypt($postParams['resultDate'], Yii::$app->params['hashKey']);

            if (!in_array($status, [LogPlaResultApi::STATUS_APPROVED, LogPlaResultApi::STATUS_REJECTED])) {
                throw new \components\exceptions\AppException("Invalid status");
            }

            // update status of all rows
            LogPlaResultApi::updateAll(
                [
                    'status' => $status,
                    'result_date' => $resultDate,
                    'discrepancy_details' => $message,
                    'is_processed' => LogPlaResultApi::IS_NOT_PROCESS
                ],
                [
                    'exam_year' => $examYear,
                    'exam_month' => $examMonth,
                    'exam_date' => $examDate,
                    'state' => $state,
                    'district' => $district,
                    'status' => LogPlaResultApi::STATUS_PENDING
                ]
            );

            // // Dispatch job to background queue
            // $beanstalkJobId = BeanstalkJob::createBulkResultPlaSchedulerJob([
            //     'resultData' => [
            //         'examYear' => $examYear,
            //         'examMonth' => $examMonth,
            //         'examDate' => $examDate,
            //         'state' => $state,
            //         'district' => $district,
            //         'status' => $status,
            //         'message' => $message
            //     ]
            // ]);

            $this->setSuccessMessage('Log ULLAS Result updated successfully.');
            return \components\Helper::outputJsonResponse(['success' => 1, 'message' => 'Log ULLAS Result updated successfully.']);
        } catch (\Exception $ex) {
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
        } catch (\Exception $ex) {
            throw new \components\exceptions\AppException("Invalid request.");
        }
    }

    public function actionGetDropdownData()
    {

        try {
            $postParams = Yii::$app->request->post();
            if (!isset($postParams['type']) || !in_array($postParams['type'], ['examMonth', 'examDate', 'state', 'district'])) {
                throw new \components\exceptions\AppException("Not a valid type!");
            }
            
            if (!isset($postParams['examYear']) && !isset($postParams['examMonth']) && !isset($postParams['examDate']) && !isset($postParams['state'])) {
                throw new \components\exceptions\AppException("Not a valid type id!");
            }
            if (empty($postParams['examYear']) && empty($postParams['examMonth']) && empty($postParams['examDate']) && empty($postParams['state'])) {
                throw new \components\exceptions\AppException("Type id is empty!");
            }
            $params = [
                'resultCount' => ModelCache::RETURN_ALL
            ];
            $prompt = '';
            if ($postParams['type'] == 'examMonth') {
                $params['selectCols'] = ['distinct(exam_month) as unique_val'];
                $prompt = 'Exam Month';
            } elseif ($postParams['type'] == 'examDate') {
                $params['selectCols'] = ['distinct(exam_date) as unique_val'];
                $params['examMonth'] = $postParams['examMonth'] ?? null;
                $prompt = 'Exam Date';
            } elseif ($postParams['type'] == 'state') {
                $params['selectCols'] = ['distinct(state) as unique_val'];
                $params['examMonth'] = $postParams['examMonth'] ?? null;
                $params['examDate'] = $postParams['examDate'] ?? null;
                $prompt = 'Select State';
            } elseif ($postParams['type'] == 'district') {
                $params['selectCols'] = ['distinct(district) as unique_val'];
                $params['examMonth'] = $postParams['examMonth'] ?? null;
                $params['examDate'] = $postParams['examDate'] ?? null;
                $params['state'] = $postParams['state'] ?? null;
                $prompt = 'Select District';
            } else {
                throw new \components\exceptions\AppException("Not a valid type data!");
            }

            $models = LogPlaResultApi::findByExamYear($postParams['examYear'], $params);
            // print_r($models);die;

            if ($models === NULL) {
                throw new \components\exceptions\AppException("No Data Found!");
            }

            $dropDownArr = [];
            foreach ($models as $model) {
                if ($postParams['type'] == 'examMonth') {
                    $dropDownArr[$model['unique_val']] = LogPlaResultApi::getMonthNameArr(str_pad($model['unique_val'], 2, '0', STR_PAD_LEFT));
                } elseif ($postParams['type'] == 'examDate') {
                    $dropDownArr[$model['unique_val']] = date('d-M-Y', strtotime($model['unique_val']));
                } elseif ($postParams['type'] == 'state') {
                    $dropDownArr[$model['unique_val']] = State::getNameByNilpCode($model['unique_val']);
                } elseif ($postParams['type'] == 'district') {
                    $dropDownArr[$model['unique_val']] = District::getNameByNilpCode($model['unique_val']);
                }
            }

            $template = $this->renderPartial('/common/location/_dropdown.php', ['dropdownArr' => $dropDownArr, 'prompt' => $prompt]);

            return \components\Helper::outputJsonResponse(['success' => 1, 'template' => $template]);
        } catch (\Exception $ex) {
            throw new \components\exceptions\AppException("Invalid request: " . $ex->getMessage());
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
