<?php

namespace frontend\modules\admin\controllers\common;

use Yii;
use common\models\caching\ModelCache;
/**
 * Description of StudentController
 *
 * @author Pawan Kumar
 */
class StudentController extends \frontend\modules\admin\controllers\AdminController
{

    protected $type = NULL;
    protected $role = NULL;
    protected $regionalCode = NULL;
    protected $studyCenterId = NULL;
    protected $onDemand = FALSE;

    public function actionIndex()
    {
        try {
            $model = new \common\models\search\StudentSearch;
            $model->type = $this->type;
            $model->role = $this->role;
            $model->regional_code = $this->regionalCode;
            $model->study_center_id = $this->studyCenterId;
            $model->onDemand = $this->onDemand;
            $dataProvider = $model->search(\Yii::$app->request->queryParams);

            return $this->render('index', [
                        'searchModel' => $model,
                        'type' => $this->type,
                        'role' => $this->role,
                        'dataProvider' => $dataProvider
            ]);
        }
        catch (\Exception $ex) { 
            print_r($ex->getTraceAsString()); die;
            //throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    public function actionExport()
    {
        try {
            $model = new \common\models\search\StudentSearch;
            $model->type = $this->type;
            $model->role = $this->role;
            $model->regional_code = $this->regionalCode;
            $model->study_center_id = $this->studyCenterId;
            $model->onDemand = $this->onDemand;
            $records = $model->search(\Yii::$app->request->queryParams, TRUE);
            
            $output = "";
            $filename = "student_".time().'.csv';
            if($this->role == \common\models\Role::ROLE_MPDD) {
                $headerFields = ['REGION','ENROL','ENROL_N','NAME','FNAME','MNAME','GNAME','ADD1','ADD2','ADD3','STATE','DISTT','PIN','COURSE','MEDIUM','AINO1','Subject1','Subject2','Subject3','Subject4','Subject5','AddSubject1','AddSubject2','DownDate'];
                
                for ($f = 0; $f < count($headerFields); $f++):
                    $output .= '"' . $headerFields[$f] . '",';
                endfor;
                $output .="\r\n";
                
                $i = 1;
                $ids = '';
                foreach($records as $data) {

                    $subjects = \common\models\StudentSubject::getStudentSubject($data->id);
                    $studyCenter = (isset($data->studyCenter->name)) ? $data->studyCenter->name : '';

                    if (empty($data->publisher_download_date)) {
                        $ids .=  "'". $data->id. "', ";
                    }
                    
                    $output .= '"'.$data->regional_code.'",';
                    $output .= '"'.$data->reference_no.'",';
                    $output .= '"'.$data->enrollment_no.'",';
                    $output .= '"'.$data->name.'",';
                    $output .= '"'.$data->father_name.'",';
                    $output .= '"'.$data->mother_name.'",';
                    $output .= '"",';
                    $output .= '"'.$data->house_number.'",';
                    $output .= '"'.$data->street.'",';
                    $output .= '"'.$data->village.'",';
                    $output .= '"'.$data->stateCode->name.'",';
                    $output .= '"'.$data->districtCode->name.'",';
                    $output .= '"'.$data->pincode.'",';
                    $output .= '"'.$data->courseCode->name.'",';
                    $output .= '"'.$data->mediumCode->name.'",';
                    $output .= '"'.$studyCenter.'",';

                    foreach ($subjects as $key => $subject) {
                        $output .= '"'.$subject.'",';
                    }

                    for ($i=count($subjects); $i < 7; $i++) { 
                        $output .= '"",';
                    }
                    
                    $output .= '"'.date('d-m-Y').'",';
                    $output .= "\r\n";
                    $i++;
                }
                
                $ids = rtrim($ids, ", ");
                if(!empty($ids)) {
                    \common\models\Student::updateAll(['publisher_download_date' => date('Y-m-d')], "id IN ({$ids})");
                }

                $filename = 'publisher_' . time() . '.csv';
            }

            header('Content0-type: text/csv');
            header('Content-Disposition: attachment; filename='.$filename);
            echo $output;
            Yii::$app->end();
        }
        catch (\Exception $ex) { 
            print_r($ex->getTraceAsString()); die;
            //throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    public function actionViewDetails($guid)
    {
        $model = \common\models\Student::findByGuid($guid, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
        if ($model === NULL) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        return $this->render('view_details', [
                    'model' => $model,
                    'type' => $this->type,
                    'role' => $this->role
        ]);
    }
    
    public function actionAddShortFee($guid)
    {
        $student = \common\models\Student::findByGuid($guid);
        if(empty($student)){
            throw new \components\exceptions\AppException("Sorry, You trying to access student doesn't exist or deleted.");
        }
        $model = new \frontend\modules\admin\models\ShortFee;
        $model->student_id = $student['id'];
        $model->stream_code = $student['stream_code'];
        
        $studentFeeModel = \common\models\StudentFee::findByStudentId($student['id'], [
            'module' => \common\models\StudentFee::MODULE_SHORT_FEE,
            'payStatus' => 0
        ]);
        
        if(!empty($studentFeeModel)){
            $model->amount = $studentFeeModel['total_fee'];
        }
        
        if (Yii::$app->request->isPost) {
            $postParms = Yii::$app->request->post();
            if ($model->load($postParms) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Short fee Added successfully.');
                return $this->redirect(['student/view-detils', 'guid' => $guid]);
            }
        }
        return $this->render('short_fee', [
            'model' => $model,
            'saved' => 0,
        ]);
    }
    
   

}
