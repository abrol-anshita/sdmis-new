<?php

namespace backend\controllers;

use Yii;
use common\models\caching\ModelCache;
use common\models\search\ExamCenterPracticalSearch;
use backend\models\ExamCenterPracticalForm;
use common\models\ExamCentrePractical;
use common\models\AuthItem;

class ExamCenterPracticalController extends AdminController
{
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::EXAM_CENTER_PRACTICAL)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        if (!Yii::$app->user->hasAdminRole() ) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        if (!Yii::$app->user->can(AuthItem::EXAM_CENTER_PRACTICAL_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $searchModel = new ExamCenterPracticalSearch();
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
    }
    
    public function actionCreate()
    {
        // if (!Yii::$app->user->hasAdminRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }
        if (!Yii::$app->user->can(AuthItem::EXAM_CENTER_PRACTICAL_CREATE_EDIT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        $model = new ExamCenterPracticalForm;
        if (Yii::$app->request->isPost) {
            $model->created_by = Yii::$app->user->id;
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Exam Center added successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['exam-center-practical/index']));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }

        return $this->render('create', ['model' => $model]);
    }

    public function actionEdit($guid)
    {
        // if (!Yii::$app->user->hasAdminRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }
        if (!Yii::$app->user->can(AuthItem::EXAM_CENTER_PRACTICAL_CREATE_EDIT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $examCenterModel = $this->__validateExamCenterModel(['guid' => $guid], TRUE);
        $model = new ExamCenterPracticalForm;
        $model->attributes = $examCenterModel->attributes;
        if (Yii::$app->request->isPost) {
            $examCenterModel->setAttributes($examCenterModel->attributes);
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Exam Center updated successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['exam-center-practical/index']));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }

        return $this->render('create', ['model' => $model]);
    }

    public function actionView($guid) 
    {
        if (!Yii::$app->user->can(AuthItem::EXAM_CENTER_PRACTICAL_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $examCenterModel = $this->__validateExamCenterModel(['guid' => $guid], TRUE);
        return $this->render('view', ['model' => $examCenterModel]);
    }

    public function actionDelete($guid)
    {
        // if (!Yii::$app->user->hasAdminRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }
        if (!Yii::$app->user->can(AuthItem::EXAM_CENTER_PRACTICAL_DELETE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        try {
            $examCenterModel = $this->__validateExamCenterModel(['guid' => $guid], TRUE);
            $examCenterModel->delete();
            $this->setSuccessMessage('Practical Exam Center deleted successfully.');
            return $this->redirect(\yii\helpers\Url::toRoute(['exam-center-practical/index']));
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    public function actionExamSeats() {
        
        // if (!Yii::$app->user->hasAdminRole()) {
        //     throw new \components\exceptions\AppException("Forbidden Access.");
        // }
        if (!Yii::$app->user->can(AuthItem::EXAM_CENTER_PRACTICAL_EXAM_SEATS)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        $searchModel = new \common\models\search\ExamCenterCalendarSearch;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
        return $this->render('exam-seats', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
    }

    public function actionCreateCalendar($guid)
    {
        if (!Yii::$app->user->can(AuthItem::EXAM_CENTER_PRACTICAL_CREATE_CALENDER)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $examCenterModel = $this->__validateExamCenterModel(['guid' => $guid]);
        $model = new \backend\models\PracticalCalenderForm;
        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Exam Center calendar date created successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['exam-center-practical/index']));
            }
        }
        return $this->render('calendar', ['model' => $model, 'examCenterModel' => $examCenterModel]);
    }

    public function actionCalendar($guid)
    {
        if (!Yii::$app->user->can(AuthItem::EXAM_CENTER_PRACTICAL_VIEW_CALENDER)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $examCenterModel = $this->__validateExamCenterModel(['guid' => $guid]);
        $currentMonth = date('m-Y');
        $nextMonth = date('m-Y', strtotime('+1 month', time()));
        if (Yii::$app->request->isAjax) {
            $postDate = Yii::$app->request->post('date');
            $action = Yii::$app->request->post('action');
            if (empty($postDate) || empty($action)) {
                throw new \components\exceptions\AppException("Invalid Request.");
            }

            $currentMonth = date('m-Y', strtotime($postDate));
            $nextMonth = ($action == 'next') ? date('m-Y', strtotime('+1 month', strtotime($postDate))) : date('m-Y', strtotime('-1 month', strtotime($postDate)));
        }

        $params = [
            'resultCount' => ModelCache::RETURN_ALL
        ];
        $calendarExamDates = \common\models\ExamCentrePracticalCalendar::findByExamCenterCode($examCenterModel['code'], $params);

        $queryParams = [$currentMonth, $nextMonth];
        sort($queryParams);
        if (Yii::$app->request->isAjax) {
            $calendar = $this->renderPartial('partials/_calendar.php', ['dates' => $queryParams, 'calendarDates' => $calendarExamDates, 'code' => $examCenterModel['code']]);
            return \components\Helper::outputJsonResponse(['success' => 1, 'calendar' => $calendar]);
        }
        
    }

    private function __validateExamCenterModel($params = [], $isObject = FALSE)
    {
        $model = NULL;
        $queryParams = [];
        if ($isObject) {
            $queryParams['resultFormat'] = ModelCache::RETURN_TYPE_OBJECT;
        }
        if (isset($params['guid']) && $params['guid']) {
            $model = ExamCentrePractical::findByGuid($params['guid'], $queryParams);
        }

        if ($model === NULL) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }
        return $model;
    }

}