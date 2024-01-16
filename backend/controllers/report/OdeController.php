<?php

namespace backend\controllers\report;

use Yii;
use common\models\report\OdeReport;
use common\models\ExamOnDemand;
use common\models\AuthItem;

class OdeController extends \backend\controllers\AdminController
{
    public function actionAttendance()
    {
        if (!Yii::$app->user->can(AuthItem::ODE_ATTENDANCE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $searchModel = new OdeReport;

        $queryParams = Yii::$app->request->queryParams;
        $dataProvider = $searchModel->searchOdeAttendance($queryParams);
        // echo "<pre>";  print_r($dataProvider); die;
        return $this->render('attendance-report',[
            'model' => $searchModel,
            'reports' => $dataProvider,
        ]);
    }

    public function actionGetSubjectCode()
    {
        $postData = Yii::$app->request->post();
        if(empty($postData['courseCode']) || empty($postData['exam_date']) || empty($postData['exam_center_code'])){
            return \components\Helper::outputJsonResponse(['success' => 0]);
        }

        if(!empty($postData['exam_date']) && !empty($postData['exam_center_code'])){
            $subjectList = ExamOnDemand::getSubjectDropdown([
                'courseCode' => $postData['courseCode'],
                'examCenterCode' => $postData['exam_center_code'],  
                'confirmDate' => date("Y-m-d", strtotime($postData['exam_date']))
            ]);
        }
        if(empty($subjectList)){
            return \components\Helper::outputJsonResponse(['success' => 0]);
        }
        
        $template = $this->renderAjax('partials/_drop-down.php', ['records' => $subjectList, 'selectOption' => 'Subject']);
        
        return \components\Helper::outputJsonResponse(['success' => 1, 'template' => $template]);
    }
}