<?php

namespace frontend\modules\admin\controllers;

use Yii;
use common\models\ExamCenter;
use common\models\search\ExamCenterSearch;
use common\models\caching\ModelCache;
use frontend\modules\admin\models\ExamCenterForm;

/**
 * Description of ExamCenterController
 *
 * @author Pawan Kumar
 */
class ExamCenterController extends AdminController
{

    public function actionIndex()
    {
        if (!Yii::$app->user->hasAdminRole() ) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        $searchModel = new ExamCenterSearch();
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
    }

    public function actionCreate()
    {
        if (!Yii::$app->user->hasAdminRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        $model = new ExamCenterForm;
        if (Yii::$app->request->isPost) {
            $model->created_by = Yii::$app->user->id;
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Exam Center added successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['exam-center/index']));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }

        return $this->render('create', ['model' => $model]);
    }
    
    public function actionEdit($guid)
    {
        $examCenterModel = $this->__validateExamCenterModel(['guid' => $guid], TRUE);
        $model = new ExamCenterForm;
        $model->attributes = $examCenterModel->attributes;
        if (Yii::$app->request->isPost) {
            $examCenterModel->setAttributes($examCenterModel->attributes);
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Exam Center updated successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['exam-center/index']));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }

        return $this->render('create', ['model' => $model]);
    }
    
    public function actionView($guid) 
    {
        $examCenterModel = $this->__validateExamCenterModel(['guid' => $guid], TRUE);
        return $this->render('view', ['model' => $examCenterModel]);
    }
    
    public function actionDelete($guid)
    {
        if (!Yii::$app->user->hasAdminRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        try {
            $examCenterModel = $this->__validateExamCenterModel(['guid' => $guid], TRUE);
            $examCenterModel->delete();
            $this->setSuccessMessage('Exam Center deleted successfully.');
            return $this->redirect(\yii\helpers\Url::toRoute(['exam-center/index']));
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
    
    public function actionCalendar($guid)
    {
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
        $calendarExamDates = \common\models\ExamCenterCalendar::findByExamCenterCode($examCenterModel['code'], $params);


        $queryParams = [$currentMonth, $nextMonth];
        sort($queryParams);
        if (Yii::$app->request->isAjax) {
            $calendar = $this->renderPartial('partials/_calendar.php', ['dates' => $queryParams, 'calendarDates' => $calendarExamDates, 'code' => $examCenterModel['code']]);
            return \components\Helper::outputJsonResponse(['success' => 1, 'calendar' => $calendar]);
        }
        
        $examCenterParams = [
            'selectCols' => ['subject.name', 'exam_on_demand.*', 'count(exam_on_demand.id) as count', 'course.name AS courseName'],
            'confirmDate' => date('Y-m-d'),
            'joinSubject' => TRUE,
            'joinCourse' => TRUE,
            'joinStudent' => TRUE,
            'resultCount' => ModelCache::RETURN_ALL,
            'payStatus' => \common\models\Student::PAY_STATUS_PAID,
            'applicationStatus' => \common\models\Student::APPLICATION_STATUS_APPROVED,
            'enrollmentIsNotNull' => true,
            'groupBy' => 'exam_on_demand.subject_code'
        ];

        $todayExamList = \common\models\ExamOnDemand::findByExamCenterCode($examCenterModel['code'], $examCenterParams);

        return $this->render('dashboard', [
            'calendarDates' => $calendarExamDates,
            'dates' => $queryParams,
            'code' => $examCenterModel['code'],
            'todayExams' => $todayExamList,
            'examCenterModel' => $examCenterModel
        ]);
    }

    public function actionCreateCalendar($guid)
    {
        $examCenterModel = $this->__validateExamCenterModel(['guid' => $guid]);
        $model = new \frontend\modules\admin\models\CalenderForm;
        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Exam Center calendar date created successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['exam-center/index']));
            }
        }
        return $this->render('calendar', ['model' => $model, 'examCenterModel' => $examCenterModel]);
    }

    private function __validateExamCenterModel($params = [], $isObject = FALSE)
    {
        $model = NULL;
        $queryParams = [];
        if ($isObject) {
            $queryParams['resultFormat'] = ModelCache::RETURN_TYPE_OBJECT;
        }
        if (isset($params['guid']) && $params['guid']) {
            $model = ExamCenter::findByGuid($params['guid'], $queryParams);
        }

        if ($model === NULL) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }
        return $model;
    }
    
    /**
     * date wise exam center
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionTodayExam()
    {
        if (!Yii::$app->user->hasAdminRole()) {
            throw new \components\exceptions\AppException("Forbidden Access.");
        }

        $postParams = Yii::$app->request->post();
        if (!isset($postParams['date']) || $postParams['date'] <= 0 || !isset($postParams['code'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        $examCenterModel = ExamCenter::findByCode($postParams['code']);
        if ($examCenterModel === NULL) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }        

        $examCenterParams = [
            'selectCols' => ['subject.name', 'exam_on_demand.*', 'count(exam_on_demand.id) as count', 'course.name AS courseName'],
            'confirmDate' => date('Y-m-d', strtotime($postParams['date'])),
            'joinSubject' => TRUE,
            'joinCourse' => TRUE,
            'joinStudent' => TRUE,
            'resultCount' => ModelCache::RETURN_ALL,
            'payStatus' => \common\models\Student::PAY_STATUS_PAID,
            'applicationStatus' => \common\models\Student::APPLICATION_STATUS_APPROVED,
            'enrollmentIsNotNull' => true,
            'groupBy' => 'exam_on_demand.subject_code'
        ];

        $todayExamList = \common\models\ExamOnDemand::findByExamCenterCode($examCenterModel['code'], $examCenterParams);
        $template = $this->renderPartial('partials/_subject-list.php', ['exams' => $todayExamList, 'examCenterModel' => $examCenterModel]);

        return \components\Helper::outputJsonResponse(['success' => 1, 'template' => $template]);
    }
    
    
    /**
     * Exam seats summary
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionExamSeats() {
        
        if (!Yii::$app->user->hasAdminRole()) {
            throw new \components\exceptions\AppException("Forbidden Access.");
        }
        
        $searchModel = new \common\models\search\ExamCenterCalendarSearch;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
        return $this->render('exam-seats', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
    }
}
