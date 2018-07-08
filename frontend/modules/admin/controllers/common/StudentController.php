<?php

namespace frontend\modules\admin\controllers\common;

use Yii;
use common\models\caching\ModelCache;
/**
 * Description of StudentController
 *
 * @author Pawan Kumar
 */
class StudentController extends \frontend\modules\admin\controllers\AdminController
{

    protected $type = NULL;
    protected $role = NULL;

    public function actionIndex()
    {
        try {
            $model = new \common\models\search\StudentSearch;
            $model->type = $this->type;
            $model->role = $this->role;
            $dataProvider = $model->search(\Yii::$app->request->queryParams);

            return $this->render('index', [
                        'searchModel' => $model,
                        'type' => $this->type,
                        'role' => $this->role,
                        'dataProvider' => $dataProvider
            ]);
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    public function actionViewDetails($guid)
    {
        $model = \common\models\Student::findByGuid($guid, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
        if ($model === NULL) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        return $this->render('view_details', [
                    'model' => $model,
                    'type' => $this->type,
                    'role' => $this->role
        ]);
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
