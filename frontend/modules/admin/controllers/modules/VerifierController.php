<?php

namespace frontend\modules\admin\controllers\modules;

use Yii;
use frontend\modules\admin\controllers\common\StudentController;

/**
 * Description of VerifierController
 *
 * @author Pawan Kumar
 */
class VerifierController extends StudentController
{
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasVerifierUser()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $this->role = \common\models\Role::ROLE_VERIFIER;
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

        $model = \common\models\Student::findByGuid($postParams['studentGuid'], ['resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT]);
        if ($model === NULL) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        try {
            $model->is_active = $postParams['status'];
            $model->save(TRUE, ['is_active']);
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }

        return \components\Helper::outputJsonResponse(['success' => 1]);
    }

}
