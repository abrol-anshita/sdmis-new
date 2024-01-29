<?php

namespace backend\controllers;

use Yii;
use common\models\CourseGroup;
use common\models\caching\ModelCache;
use common\models\AuthItem;

/**
 * Description of CourseGroupController
 *
 * @author Azam
 */
class CourseGroupController extends AdminController {

    public function beforeAction($action) {
        if (!Yii::$app->user->hasModulePermission(AuthItem::COURSE_GROUP)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }

    public function actionIndex() {
        if (!Yii::$app->user->can(AuthItem::COURSE_GROUP_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $searchModel = new \common\models\search\CourseGroupSearch();
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
    }

    public function actionSave($guid = NULL) {
        if (!Yii::$app->user->can(AuthItem::COURSE_GROUP_ADD)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        if ($guid !== NULL) {
            $model = CourseGroup::findByGuid($guid, [
                        'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);

            if ($model === NULL) {
                throw new \yii\web\HttpException("Invalid course!");
            }
            $model->modified_by = Yii::$app->user->id;
        } else {
            $model = new CourseGroup;
            $model->created_by = Yii::$app->user->id;
            $model->modified_by = Yii::$app->user->id;
        }

        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Course Group saved successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['course-group/index']));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }

        return $this->render('save', ['model' => $model]);
    }

    public function actionDelete($guid) {
        if (!Yii::$app->user->can(AuthItem::COURSE_GROUP_DELETE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = CourseGroup::findByGuid($guid, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if ($model === NULL) {
            throw new \yii\web\HttpException("Invalid course!");
        }

        try {
            $model->is_deleted = ModelCache::IS_DELETED_YES;
            $model->modified_by = Yii::$app->user->id;
            $model->save(TRUE, ['is_deleted', 'modified_by']);

            $this->setSuccessMessage('Course Group deleted successfully.');
            return $this->redirect(\yii\helpers\Url::toRoute(['course-group/index']));
        } catch (\Exception $ex) {
            throw new \yii\web\HttpException($ex->getMessage());
        }
    }

    public function actionStatus($guid) {
        if (!Yii::$app->user->can(AuthItem::COURSE_GROUP_EDIT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        try {
            $model = CourseGroup::findByGuid($guid, [
                        'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);

            if ($model === NULL) {
                throw new \yii\web\HttpException("Invalid course group!");
            }

            $status = ($model->is_active == ModelCache::IS_ACTIVE_YES) ? ModelCache::IS_ACTIVE_NO : ModelCache::IS_ACTIVE_YES;
            $model->is_active = $status;
            $model->save(TRUE, ['is_active']);

            return \components\Helper::outputJsonResponse(['success' => 1, 'status' => $status]);
        } catch (\Exception $ex) {
            throw new \yii\web\HttpException("Invalid request.");
        }
    }

    public function actionGetSubject($code, $courseGroupId = NULL) {
        $selectedSubjects = [];
        $params = [
            'resultCount' => 'all'
        ];
        $subjects = \common\models\Subject::findByCourseCode($code, $params);
        if (!empty($courseGroupId)) {
            $selectedSubjects = \common\models\CourseGroupSubject::getSubjectsByCourseGroupId($courseGroupId);
        }
        if (!empty($subjects)) {
            foreach ($subjects as $subject) {
                if (in_array($subject['code'], $selectedSubjects)) {
                    echo "<option value='" . $subject['code'] . "' selected>" . $subject['name'] . "</option>";
                } else {
                    echo "<option value='" . $subject['code'] . "'>" . $subject['name'] . "</option>";
                }
            }
        }
    }

}
