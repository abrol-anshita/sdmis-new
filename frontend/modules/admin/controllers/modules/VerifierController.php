<?php

namespace frontend\modules\admin\controllers\modules;

use Yii;
use common\models\caching\ModelCache;
use common\models\search\StudentSearch;
/**
 * Description of VerifierController
 *
 * @author Pawan Kumar
 */
class VerifierController extends \frontend\modules\admin\controllers\AdminController
{

    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasVerifierUser()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        return parent::beforeAction($action);
    }
    
    public function actionIndex()
    {
        $searchModel = new StudentSearch;
        $dataProvider = $searchModel->searchForVerifier(\Yii::$app->request->queryParams);

        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
    }
    
    public function actionEdit($guid)
    {
        $model = \common\models\Student::findByGuid($guid, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
        if ($model === NULL) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $queryParams = [
            'joinMedia' => TRUE,
            'resultCount' => ModelCache::RETURN_ALL
        ];
        $documentModel = \common\models\StudentDocument::findByStudentId($model['id'], $queryParams);

        return $this->render('verify-document', ['model' => $model, 'documents' => $documentModel]);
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

}
