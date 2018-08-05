<?php

namespace frontend\modules\admin\controllers\ondemand;

use Yii;
use frontend\modules\admin\controllers\common\StudentController;
/**
 * Description of CheckerController
 *
 * @author Pawan Kumar
 */
class CheckerController extends StudentController
{
    protected $onDemand = TRUE;
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasOnDemandMakerRole() && !Yii::$app->user->hasOnDemandCheckerRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }
    
    public function actionDocument()
    {
        $postParams = Yii::$app->request->post();
        if ((!isset($postParams['studentGuid']) || empty($postParams['studentGuid'])) || (!isset($postParams['mediaId']) || empty($postParams['mediaId']))) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }

        if (isset($postParams['approved']) && !$postParams['approved'] && empty($postParams['reason'])) {
            throw new \components\exceptions\AppException('Invalid Request.');
        }

        $model = \common\models\Student::findByGuid($postParams['studentGuid']);
        if ($model === NULL) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $mediaModel = \common\models\Media::findById($postParams['mediaId']);
        if ($mediaModel === NULL) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $queryParams = [
            'mediaId' => $mediaModel['id'],
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ];

        $documentModel = \common\models\StudentDocument::findByStudentId($model['id'], $queryParams);
        if ($documentModel === NULL) {
            throw new \components\exceptions\AppException("Oops! You are trying to access student document doesn't exist or deleted.");
        }

        $documentModel->is_approved = (isset($postParams['approved']) && $postParams['approved']) ? \common\models\StudentDocument::IS_APPROVED_YES : \common\models\StudentDocument::IS_REJECTED_YES;
        $documentModel->modified_by = Yii::$app->user->id;
        $documentModel->modified_date = time();
        if ($documentModel->save(TRUE, ['is_approved', 'modified_by', 'modified_date'])) {
            // Save Notification Regrading student
            if (isset($postParams['approved']) && !$postParams['approved']) {
                $data = [
                    'student_id' => $model['id'],
                    'student_document_id' => $documentModel['id'],
                    'message' => $postParams['reason'],
                    'user_created_by' => Yii::$app->user->id
                ];

                (new \common\models\Notification)->saveNotification($data);
            }
        }
        return \components\Helper::outputJsonResponse(['success' => 1]);
    }
    
    public function actionVerifyAdmission()
    {
        $postParams = Yii::$app->request->post();
        if (!isset($postParams['studentGuid']) || empty($postParams['studentGuid'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }

        $model = $this->findByModel($postParams['studentGuid']);
        
        //check student all document is approved or not
        if(\common\models\StudentDocument::checkPendingOrRejectedDoc($model->id, ['existOnly' => TRUE])) {
          throw new \components\exceptions\AppException('Sorry, All Document is not verified.');  
        }
        
        if (Yii::$app->user->identity->role_id === \common\models\Role::ROLE_VERIFIER) {
            if ($model->application_status == \common\models\Student::APPLICATION_STATUS_VERIFIED) {
                throw new \components\exceptions\AppException('Oops! Admission is already verified.');
            }
            $model->application_status = \common\models\Student::APPLICATION_STATUS_VERIFIED;
        }
        
        if (Yii::$app->user->identity->role_id === \common\models\Role::ROLE_MAKER) {
            if ($model->application_status == \common\models\Student::APPLICATION_STATUS_APPROVED) {
                throw new \components\exceptions\AppException('Oops! Admission is already approved.');
            }
            $model->application_status = \common\models\Student::APPLICATION_STATUS_APPROVED;
        }

        $transaction = \Yii::$app->db->beginTransaction();

        try {
            if ($model->save(TRUE, ['application_status']) && $model->application_status == \common\models\Student::APPLICATION_STATUS_APPROVED) {
                (new \common\models\Student)->generateOtherStreamEnrollment($model->id);
            }
            $transaction->commit();
        }
        catch (\Exception $ex) {
            $transaction->rollBack();
            throw new \components\exceptions\AppException($ex->getMessage());
        }

        return \components\Helper::outputJsonResponse(['success' => 1]);
    }
    
    public function actionRejectAdmission()
    {
        $postParams = Yii::$app->request->post();
        if (!isset($postParams['studentGuid']) || empty($postParams['studentGuid'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }

        if (!isset($postParams['type']) || empty($postParams['type'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }

        $model = $this->findByModel($postParams['studentGuid']);
        if ($model->application_status == $postParams['type']) {
            throw new \components\exceptions\AppException('Oops! Admission is already rejected.');
        }

        try {
            $model->application_status = $postParams['type'];
            $result = $model->save(TRUE, ['application_status']);

            if ($result && $model->application_status == \common\models\Student::APPLICATION_STATUS_REJECTED) {
                \common\models\Student::sendRejectEmail($model->id);
            }

            if ($result && $model->application_status == \common\models\Student::APPLICATION_STATUS_DOC_REQUIRED) {
                \common\models\Student::sendDocumentRejectEmail($model->id);
            }
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }

        return \components\Helper::outputJsonResponse(['success' => 1]);
    }
    
    public function findByModel($guid)
    {
        $stdParams = [
            'inStreamCode' => [
                \common\models\Stream::STREAM_3CODE,
                \common\models\Stream::STREAM_4CODE
            ],
            'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
        ];
        $model = \common\models\Student::findByGuid($guid, $stdParams);
        if ($model === NULL) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return $model;
    }

}
