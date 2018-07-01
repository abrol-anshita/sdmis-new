<?php

namespace frontend\modules\admin\controllers\modules;

use Yii;

/**
 * Description of ExaminerController
 *
 * @author Pawan
 */
class ExaminerController extends \frontend\modules\admin\controllers\AdminController
{
    
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasExaminerUser()) {
            throw new \components\exceptions\AppException("Forbidden Access.");
        }
        
        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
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

        $queryParams = [$currentMonth, $nextMonth];
        sort($queryParams);

        $courseSubjects = $subjects = [];
        $examOnDemandModel = \common\models\ExamOnDemand::groupByMonthlyExamCalendar($queryParams);
        if ($examOnDemandModel !== NULL) {
            foreach ($examOnDemandModel as $exam) {
                $subjects[$exam['confirm_date']][] = $exam['name'];
                $courseSubjects[$exam['courseCode']][] = [
                    'name' => $exam['name'],
                    'code' => $exam ['subject_code'],
                    'date' => $exam['confirm_date']
                ];
            }
        }
        if (Yii::$app->request->isAjax) {
            $calendar = $this->renderPartial('partials/_calendar.php', ['dateList' => $queryParams, 'subjects' => $subjects, 'courseSubjects' => $courseSubjects]);
            return \components\Helper::outputJsonResponse(['success' => 1, 'calendar' => $calendar]);
        }

        return $this->render('index', ['subjects' => $subjects, 'dateList' => $queryParams, 'courseSubjects' => $courseSubjects]);
    }

}
