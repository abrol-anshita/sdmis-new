<?php

namespace backend\controllers\ai;

use Yii;
use common\models\caching\ModelCache;

/**
 * Description of CenterRegistrationController
 *
 * @author Amit Handa
 */
class CenterRegistrationController extends \backend\controllers\AdminController
{

    /**
     * before-action
     * @param type $action
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasAdminRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }

    /**
     * summary
     * @return type
     */
    public function actionIndex()
    {
        $model = new \common\models\search\CenterRegistrationSearch;
        $dataProvider = $model->search(Yii::$app->request->queryParams);

        return $this->render('index', [
                    'searchModel' => $model,
                    'dataProvider' => $dataProvider
        ]);
    }

    /**
     * view data
     * @param type $guid
     * @return type
     */
    public function actionView($guid)
    {
        $model = $this->__validateModel(['guid' => $guid], TRUE);
        return $this->render('view', ['model' => $model]);
    }
    
    /**
     * delete center
     * @param type $guid
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionDelete($guid)
    {
        
        $model = $this->__validateModel(['guid' => $guid], TRUE);
        if ($model->pay_status == \common\models\CenterRegistration::PAY_STATUS_UNPAID) {
            $transaction = \Yii::$app->db->beginTransaction();
            try {
                $model->getAllCenterRelatedData($model);
                $model->delete();
                $this->setSuccessMessage('Center deleted successfully.');
                $transaction->commit();
                
            } catch (Exception $ex) {
                $transaction->rollBack();
                throw new \components\exceptions\AppException($ex->getMessage());
            }
        }
        if ($model->pay_status == \common\models\Student::PAY_STATUS_PAID) {
            $transaction = \Yii::$app->db->beginTransaction();
            try {   
                $this->setErrorMessage('You have already paid! can not delete this record.');
            } catch (\Exception $ex) {
                $transaction->rollBack();
                throw new \components\exceptions\AppException($ex->getMessage());
            }
        }
        
        return $this->redirect(\yii\helpers\Url::toRoute(['index']));
    }
    
    /**
     * get model
     * @param type $params
     * @param type $isObject
     * @return type
     * @throws \components\exceptions\AppException
     */
    private function __validateModel($params = [], $isObject = FALSE)
    {
        $model = NULL;
        $queryParams = [];
        if ($isObject) {
            $queryParams['resultFormat'] = ModelCache::RETURN_TYPE_OBJECT;
        }
        if (isset($params['guid']) && $params['guid']) {
            $model = \common\models\CenterRegistration::findByGuid($params['guid'], $queryParams);
        }

        if ($model === NULL) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }
        return $model;
    }
    
    /**
     * bulk update status
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionBulkStatusUpdate()
    {
        $postParams = Yii::$app->request->post();
        if (!isset($postParams['centers']) || empty($postParams['centers'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }
        
        $status = $postParams['type'];
        if (!Yii::$app->user->hasAdminRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        }

        $messages = [];
        foreach ($postParams['centers'] as $centerId) {
            
            $centerModel = \common\models\CenterRegistration::findById($centerId, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
            if ($centerModel == NULL) {
                $messages[] = "Center ID -$centerId doesn't exist.";
                continue;
            }
            
            $transaction = \Yii::$app->db->beginTransaction();
            try {                
                $centerRegistrationActivity = new \common\models\CenterRegistrationActivity();
                $centerRegistrationActivity->saveApplicationStatus($centerModel->id, $status);
                $transaction->commit();
            }
            catch (\Exception $ex) {
                $transaction->rollBack();
                $messages[] = "Center :- $centerModel->name raised error:-" . $ex->getMessage();
                continue;
            } 
        }

        return \components\Helper::outputJsonResponse(['success' => 1, 'failedMessages' => $messages]);
    }
}
