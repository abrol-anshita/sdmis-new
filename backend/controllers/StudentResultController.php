<?php

namespace backend\controllers;

use Yii;
use common\models\StudentResul;
use common\models\caching\ModelCache;
use common\models\AuthItem;

/**
 * Description of StudentResultController
 *
 * @author Jaspreet Kaur
 */
class StudentResultController extends AdminController
{
    protected $studyCenterId = NULL;

    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::STUDENT_RESULT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }

    public function actionStudentResult()
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_RESULT_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        //print_r($this->studyCenterId);die;
        $model = new \common\models\search\StudentResultGradesSearch;
        $model->study_center_id = $this->studyCenterId;
        $dataProvider = $model->search(\Yii::$app->request->queryParams);
        
        return $this->render('student-result', [
                    'searchModel' => $model,
                    'dataProvider' => $dataProvider
        ]);
    }

    public function actionExport()
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_RESULT_EXPORT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        try {
            $model = new \common\models\search\StudentResultGradesSearch;
            $model->study_center_id = $this->studyCenterId;
            $searchParams = \Yii::$app->request->queryParams;
            $records = $model->search($searchParams, TRUE);
            if (empty($records)) {
                throw new \components\exceptions\AppException(Yii::t('app', 'No Records found for export'));
            }
            
            $filename = "Student_Result_".time().'.csv';
            
            $headerFields = [
                0 => 'Regional Code',
                1 => 'Ai Code',
                2 => 'Enrollment No',
                3 => 'Student Name',
                4 => 'Course Code/Name',
                5 => 'Subject Grades',
            ];

            $output = "";

            for ($f = 0; $f < count($headerFields); $f++) {
                $output .= '"' . $headerFields[$f] . '",';
            }

            $output .= "\r\n";

            if (!empty($records)) {
                foreach ($records as $data) {
                    $output .= ('"' . $data['regional_code'] . ' - ' . $data['rcName']. '",');
                    $output .= '"' . $data['ai_code'] . '",';
                    $output .= '"' . $data['enrollment_no'] . '",';
                    $output .= '"' . $data['stuName'] . '",';
                    $output .= ('"' . $data['course_code'] . ' - ' . $data['course']. '",');
                    
                    if (isset($data['subjects_grade']) && !empty($data['subjects_grade'])) {
                        $subjectGrades = explode(',',$data['subjects_grade']);
                        foreach ($subjectGrades as $grades) {
                            
                           $output .= '"' . $grades . '",';
                        }
                    }
                    $output .= "\r\n";
                }
            }

            header('Content-Type: text/csv');
            header('Content-Disposition: attachment; filename='.$filename);
            echo $output; exit;
        
        }
        catch (\Exception $ex) { 
           throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
    
    public function actionPdfExport()
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_RESULT_EXPORT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $this->layout = false;
        $model = new \common\models\search\StudentResultGradesSearch;
            $model->study_center_id = $this->studyCenterId;
            $searchParams = \Yii::$app->request->queryParams;
            $records = $model->search($searchParams, TRUE);
            if (empty($records)) {
                throw new \components\exceptions\AppException(Yii::t('app', 'No Records found for export'));
            }
 
        return $this->render('pdf-export', [
                    'searchModel' => $model,
                    'dataProvider' => $records
        ]);    
    }
}
