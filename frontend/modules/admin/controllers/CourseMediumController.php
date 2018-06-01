<?php

namespace frontend\modules\admin\controllers;

use Yii;
use common\models\CourseMedium;
use common\models\search\CourseMediumSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use common\models\caching\ModelCache;

/**
 * CourseMediumController implements the CRUD actions for CourseMedium model.
 */
class CourseMediumController extends AdminController
{
    /**
     * Lists all CourseMedium models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new CourseMediumSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }
    
    public function actionSave($courseCode = NULL, $mediumCode = NULL)
    {
        if($courseCode !== NULL && $mediumCode !== NULL) {
            $model = CourseMedium::findByKeys([
                'courseCode' => $courseCode,
                'mediumCode' => $mediumCode,
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            if ($model === NULL) {
                throw new \yii\web\HttpException("Invalid Course or Medium!");
            }
            $model->modified_by = Yii::$app->user->id;
        }
        else {
            $model = new CourseMedium;
            $model->created_by = Yii::$app->user->id;
            $model->modified_by = Yii::$app->user->id;
        }        
        
        if (Yii::$app->request->isPost) {
            $postParms = Yii::$app->request->post();
            if ($model->load($postParms) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Course Medium saved successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['course-medium/index']));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        
        return $this->render('save', ['model' => $model]);
    }

    public function actionDelete($courseCode = NULL, $mediumCode = NULL)
    {
        
        $model = CourseMedium::findByKeys([
                'courseCode' => $courseCode,
                'mediumCode' => $mediumCode,
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);

        if ($model === NULL) {
            throw new \yii\web\HttpException("Invalid course or Medium!");
        }
            
        try {
            $model->is_deleted = ModelCache::IS_DELETED_YES;
            $model->modified_by = Yii::$app->user->id;
            $model->save(TRUE, ['is_deleted', 'modified_by']);

            $this->setSuccessMessage('Course deleted successfully.');
            return $this->redirect(\yii\helpers\Url::toRoute(['course-medium/index']));
        }
        catch (\Exception $ex) {
            throw new \yii\web\HttpException($ex->getMessage());
        }
    }

    public function actionStatus($courseCode = NULL, $mediumCode = NULL)
    {
        try {
            $model = CourseMedium::findByKeys([
                'courseCode' => $courseCode,
                'mediumCode' => $mediumCode,
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            if ($model === NULL) {
                throw new \yii\web\HttpException("Invalid course or Medium!");
            }
            
            $status = ($model->is_active == ModelCache::IS_ACTIVE_YES) ? ModelCache::IS_ACTIVE_NO : ModelCache::IS_ACTIVE_YES;
            $model->is_active = $status;
            $model->save(TRUE, ['is_active']);

            return \components\Helper::outputJsonResponse(['success' => 1, 'status' => $status]);
        }
        catch (\Exception $ex) {
            throw new \yii\web\HttpException("Invalid request.");
        }
    }
}
