<?php

namespace frontend\modules\admin\controllers;

use Yii;
use common\models\CourseGroupSubject;
use common\models\caching\ModelCache;
use common\models\Permission;

/**
 * Description of CourseGroupSubjectController
 *
 * @author Azam
 */
class CourseGroupSubjectController extends AdminController
{
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasModulePermission(Permission::COURSE_GROUP_SUBJECT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }
    
    public function actionIndex()
    {
        $searchModel = new \common\models\search\CourseGroupSubjectSearch;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionSave($id = NULL)
    {
        if (!Yii::$app->user->hasModulePermission(Permission::ADD_COURSE_GROUP_SUBJECT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        if($id !== NULL) {
            $model = CourseGroupSubject::findById($id, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            if ($model === NULL) {
                throw new \yii\web\HttpException("Invalid Course Group Subject!");
            }
        }
        else {
            $model = new CourseGroupSubject;
        }        
        
        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Course Group Subject saved successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['course-group-subject/index']));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        
        return $this->render('save', ['model' => $model]);
    }

    public function actionDelete($id)
    {
        if (!Yii::$app->user->hasModulePermission(Permission::DELETE_COURSE_GROUP_SUBJECT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = CourseGroupSubject::findById($id, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if ($model === NULL) {
            throw new \yii\web\HttpException("Invalid Course Group Subject!");
        }
            
        try {
            $model->delete();

            $this->setSuccessMessage('Course Group Subject deleted successfully.');
            return $this->redirect(\yii\helpers\Url::toRoute(['course-group-subject/index']));
        }
        catch (\Exception $ex) {
            throw new \yii\web\HttpException($ex->getMessage());
        }
    }

}
