<?php

namespace backend\controllers\ai;

use Yii;
use common\models\caching\ModelCache;
use common\models\AuthItem;
use components\Security;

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
        if (!Yii::$app->user->hasModulePermission(AuthItem::CENTRE_REGISTRATION)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        // if (!Yii::$app->user->hasAdminRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }
        return parent::beforeAction($action);
    }

    /**
     * summary
     * @return type
     */
    public function actionIndex()
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::CENTRE_REGISTRATION)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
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
        if (!Yii::$app->user->hasModulePermission(AuthItem::CENTRE_REGISTRATION_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = $this->__validateModel(['guid' => $guid], TRUE);
        return $this->render('view', ['model' => $model]);
    }
    
    /**
     * view data
     * @param type $guid
     * @return type
     */
    public function actionPrintForm($guid)
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::CENTRE_REGISTRATION_PRINT_FORM)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = $this->__validateModel(['guid' => $guid], TRUE);
        return $this->renderAjax('@common/views/ai/receipt/_print-form', ['model' => $model]);
    }
    
    /**
     * delete center
     * @param type $guid
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionDelete($guid)
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::CENTRE_REGISTRATION_DELETE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = $this->__validateModel(['guid' => $guid], TRUE);
        if ($model->pay_status == \common\models\CenterRegistration::PAY_STATUS_UNPAID) {
            $transaction = \Yii::$app->db->beginTransaction();
            try {
                $model->getAllCenterRelatedData($model);
                $model->delete();
                $this->setSuccessMessage('Center deleted successfully.');
                $transaction->commit();
                
            } catch (\Exception $ex) {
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
        if (!Yii::$app->user->hasModulePermission(AuthItem::CENTRE_REGISTRATION_BULK_STATUS_UPDATE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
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
    
    /**
     * Change is consumed
     * @return type
     */
    public function actionChangeIsConsumed()
    {
        if (!Yii::$app->request->isAjax) {
            throw new \components\exceptions\AppException('Invalid Request.');
        }
        
        $enctransactionId = Yii::$app->request->post('transactionId');
        $encisConsumedStatus = Yii::$app->request->post('isConsumedStatus');
        
        $transactionId = Security::cryptoAesDecrypt($enctransactionId, Yii::$app->params['hashKey']);
        $isConsumedStatus = Security::cryptoAesDecrypt($encisConsumedStatus, Yii::$app->params['hashKey']);
        if(empty($transactionId) || $isConsumedStatus == NULL){
            return \components\Helper::outputJsonResponse(['success' => 0, 'message' => 'Invalid data.']);
        }
        $result = \common\models\OtherTransaction::changeISConsumed($transactionId, $isConsumedStatus);
        if($result){
            return \components\Helper::outputJsonResponse(['success' => 1]);
        }
        return \components\Helper::outputJsonResponse(['success' => 0, 'message' => 'Something went wrong while saving data']);
    }
    
    /**
     * Change Password
     * @param type $guid
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionChangePassword($guid)
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::CENTRE_REGISTRATION_CHANGE_PASSWORD)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasSubAdminRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $model = new \ai\models\form\UpdatePasswordForm($guid);
        if (Yii::$app->request->isPost) {
            $model->load(Yii::$app->request->post());
            if ($model->validate() && $model->resetPassword()) {
                Yii::$app->session->setFlash('success', 'Password has been changed successfully.');
                return $this->redirect(['view', 'guid' => $guid]);
            }
            else {
                Yii::$app->session->setFlash('error', \yii\helpers\Html::errorSummary($model, ['header' => '']));
            }
        }
        return $this->render('change_password', [
                    'model' => $model,
                    'guid' => $guid
        ]);
    }
    
    /**
     * Auto Login
     * @param type $guid
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionAutoLogin($guid)
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::CENTRE_REGISTRATION_AUTO_LOGIN)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        if (!Yii::$app->user->hasSubAdminRole() && !Yii::$app->user->hasAdminRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        $model = \common\models\CenterRegistration::findByGuid($guid, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
        if ($model === NULL) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $valid = time() + (5 * 60); //5 min
        $token = md5(Yii::$app->security->generateRandomString(32)) . '_' . $valid;

        \common\models\CenterRegistration::updateAll(['otp_token' => $token], 'id=:id', [':id' => $model->id]);

        $redirectUrl = Yii::$app->params['aiDomain'] . '/auth/login?otp=' . $token . '&email=' . $model->email;
        return $this->redirect($redirectUrl);
    }

}
