<?php

namespace backend\controllers;

use Yii;
use common\models\CourseMedium;
use common\models\search\CourseMediumSearch;
use common\models\caching\ModelCache;
use common\models\AuthItem;

/**
 * Description of CourseMediumController
 *
 * @author Pawan Kumar
 */
class CourseMediumController extends AdminController
{
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::COURSE_MEDIUM)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }
    /**
     * Lists all CourseMedium models.
     * @return mixed
     */
    public function actionIndex()
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::COURSE_MEDIUM_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $searchModel = new CourseMediumSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }
    
    public function actionSave($courseCode = NULL, $mediumCode = NULL)
    {
        if (!Yii::$app->user->can(AuthItem::COURSE_MEDIUM_ADD)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        if($courseCode !== NULL && $mediumCode !== NULL) {
            $model = $this->findByModel($courseCode, $mediumCode);
            $model->modified_by = Yii::$app->user->id;
        }
        else {
            $model = new CourseMedium;
            $model->created_by = Yii::$app->user->id;
            $model->modified_by = Yii::$app->user->id;
        }        
        
        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Course Medium saved successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['course-medium/index']));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        
        return $this->render('save', ['model' => $model]);
    }

    public function actionDelete($courseCode, $mediumCode)
    {
        if (!Yii::$app->user->can(AuthItem::COURSE_MEDIUM_DELETE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        try {
            
            $model = $this->findByModel($courseCode, $mediumCode);
            $model->is_deleted = ModelCache::IS_DELETED_YES;
            $model->modified_by = Yii::$app->user->id;
            $model->save(TRUE, ['is_deleted', 'modified_by']);

            $this->setSuccessMessage('Course deleted successfully.');
            return $this->redirect(\yii\helpers\Url::toRoute(['course-medium/index']));
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    public function actionStatus($courseCode = NULL, $mediumCode = NULL)
    {
        if (!Yii::$app->user->can(AuthItem::COURSE_MEDIUM_EDIT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        try {
            
            $model = $this->findByModel($courseCode, $mediumCode);
            $status = ($model->is_active == ModelCache::IS_ACTIVE_YES) ? ModelCache::IS_ACTIVE_NO : ModelCache::IS_ACTIVE_YES;
            $model->is_active = $status;
            $model->save(TRUE, ['is_active']);

            return \components\Helper::outputJsonResponse(['success' => 1, 'status' => $status]);
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
    
    private function findByModel($courseCode, $mediumCode)
    {
        $model = CourseMedium::findByKeys([
                'courseCode' => $courseCode,
                'mediumCode' => $mediumCode,
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);

        if ($model === NULL) {
            throw new \components\exceptions\AppException("Oops! You are trying to access course medium doesn't exist or deleted.");
        }
        return $model;
    }
}
