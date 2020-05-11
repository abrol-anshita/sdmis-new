<?php

namespace backend\controllers;

use Yii;
use common\models\caching\ModelCache;
use common\models\Permission;
use backend\models\TocForm;
use common\models\StudentSubject;
/**
 * Description of TocaManager
 *
 * @author HP
 */
class TocManagerController extends AdminController
{
    public function actionImport()
    {
        $model = new TocForm;
        
        if(Yii::$app->request->isPost){
            if ($model->load(Yii::$app->request->post())) {
                $tocUpdate =  $model->save();
                $message = 'success -'.$tocUpdate['success'].' and failed - '.$tocUpdate['failed'];
                $this->setSuccessMessage($message);
                return $this->refresh();
            }
        }
        return $this->render('import',[
            'model' => $model
        ]);
    }
    
    public function actionExport()
    {
        $model = new TocForm();        
        if(Yii::$app->request->isPost){
            $params = Yii::$app->request->post();
            $records = $model->getExportData($params);
            if(!empty($records)){
                $toc_status = $params['TocForm']['toc_status'];
                if($toc_status == StudentSubject::TOC_STATUS_APPROVED){
                    $status = 'TOC approved';
                }else{
                    $status = 'TOC Rejected';
                }
                $subjects = \common\models\Subject::getSubjectDropdown();
                $output = '';
                $filename = "student_toc_".time().'.csv';
                $headerFields = ['ENROL_N','NAME','FATHER NAME','MOTHER NAME','DATE OF BIRTH', 'SUBJECT', 'STATUS'];
                for ($f = 0; $f < count($headerFields); $f++):
                    $output .= '"' . $headerFields[$f] . '",';
                endfor;
                $output .="\r\n";
                
                foreach($records as $data){
                    $output .= '"'.$data['enrollment_no'].'",';
                    $output .= '"'.$data['name'].'",';
                    $output .= '"'.$data['father_name'].'",';
                    $output .= '"'.$data['mother_name'].'",';
                    $output .= '"'.$data['date_of_birth'].'",';                    
                    $output .= '"'.$subjects[$data['subject_code']].'",';
                    $output .= '"'.$status.'",';
                    $output .= "\r\n";
                }
                
                header('Content0-type: text/csv');
                header('Content-Disposition: attachment; filename='.$filename);
                echo $output;
                Yii::$app->end();
            }
        }
        
        return $this->render('export',[
            'model' => $model
        ]);
        
    }
}
