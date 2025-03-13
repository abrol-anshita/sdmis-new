<?php

namespace backend\controllers;

use Yii;
use common\models\CourseGroupSubject;
use common\models\caching\ModelCache;
use common\models\AuthItem;

/**
 * Description of CourseGroupSubjectController
 *
 * @author Azam
 */
class CourseGroupSubjectController extends AdminController
{
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::COURSE_GROUP_SUBJECT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        if (!Yii::$app->user->can(AuthItem::COURSE_GROUP_SUBJECT_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $searchModel = new \common\models\search\CourseGroupSubjectSearch;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionSave($id = NULL)
    {
        if (!Yii::$app->user->can(AuthItem::COURSE_GROUP_SUBJECT_ADD)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = new CourseGroupSubject;
        if ((int) $id > 0) {
            $model = $this->findByModel($id);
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
        if (!Yii::$app->user->can(AuthItem::COURSE_GROUP_SUBJECT_DELETE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        try {
            $model = $this->findByModel($id);
            if($model->delete()){
                $this->setSuccessMessage('Course Group Subject deleted successfully.');
            } else {
                $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
            }
            return $this->redirect(\yii\helpers\Url::toRoute(['course-group-subject/index']));
        } catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    private function findByModel($id)
    {
        $model = CourseGroupSubject::findById($id, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if ($model === NULL) {
            throw new \components\exceptions\AppException("Oops! You are trying to access course group subject doesn't exist or deleted.");
        }
        return $model;
    }
}
