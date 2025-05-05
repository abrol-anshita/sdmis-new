<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace backend\controllers\traits;

use common\models\AcademicYear;
use Yii;
use common\models\Student;
use common\models\StudentSubject;
use common\models\search\StudentActivitySearch;
use common\models\caching\ModelCache;
use common\models\StudentResult;
use common\models\AuthItem;
use common\models\Stream;

/**
 *
 * @author Anshita
 */
trait StudentResultEntryTrait
{

    public function actionResultEntry($guid)
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_RESULT_ENTRY)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $activeAcademicYear = \common\models\AcademicYear::getActiveAcademicYearCode(\common\models\Stream::STREAM_1CODE);
        $this->_checkResultEntryOpen();
        $model = new \backend\models\StudentResultForm();
        $stdParams['resultFormat'] = ModelCache::RETURN_TYPE_OBJECT;
        $student = Student::findByGuid($guid, $stdParams);
//        echo "<pre>";
//        print_r($student);exit;
        // Added temporarily due to Covid 19
//        if($student->academic_year_code < $activeAcademicYear - 3 || $student->academic_year_code == $activeAcademicYear){
//            throw new \components\exceptions\AppException(Yii::t('app', 'OBE Result Entry not allowed for this year'));
//        }

        //result entry opened for 2020 to 2024 students only
        if($student->academic_year_code < $activeAcademicYear - 4 || $student->academic_year_code >= AcademicYear::ACADEMIC_YEAR_2024){
            throw new \components\exceptions\AppException(Yii::t('app', 'OBE Result Entry not allowed for this year'));
        }
        //OBE Result Entry Only Opened For Stream-5 Students
        if($student->stream_code != Stream::STREAM_5CODE){
            throw new \components\exceptions\AppException(Yii::t('app', 'OBE Result Entry Only Opened For Stream-5 Students'));
        }
        //Eligiblity Check for previous year students allowed
        if($student->academic_year_code != AcademicYear::ACADEMIC_YEAR_2024 && $student->is_exam_fee != Student::EXAM_FEE_ELIGIBLE){
            throw new \components\exceptions\AppException(Yii::t('app', 'OBE Result Entry not allowed'));
        }
        if($student->application_status != Student::APPLICATION_STATUS_APPROVED ){
              throw new \components\exceptions\AppException(Yii::t('app', 'OBE Result Entry not allowed as Student is not approved'));
        }
        if($student->is_result == Student::IS_RESULT_PASS ){
              throw new \components\exceptions\AppException(Yii::t('app', 'OBE Result Entry not allowed as Student is already pass'));
        }
        $studentId = $student->id;
        $selectedGrades = array();
        $records = StudentResult::findByStudentId($studentId, [
            'resultCount' => ModelCache::RETURN_ALL,
            'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT]);
        if(!empty($records)){
            $selectedGrades = \yii\helpers\ArrayHelper::map($records, 'subject_code', 'grade');
        }
        $result = $student->is_result;
        if (Yii::$app->request->isPost) {
            $request = Yii::$app->request->post();
            $subjects = $request['StudentResultForm']['subjects'];
           // $overallResult = $request['StudentResultForm']['result'];
            $transaction = \Yii::$app->db->beginTransaction();
             try {
                 if(!empty($records)){
                     foreach ($records as $record) {
                         $record->delete();
                     }
                 }
                 foreach ($subjects as $key => $val) {
                     $result = new StudentResult;
                     $result->student_id = $student['id'];
                     $result->subject_code = $key;
                     $result->grade = $val;
                     $result->academic_year_code = \common\models\AcademicYear::getActiveAcademicYearCode(\common\models\Stream::STREAM_1CODE);
                     if($key == StudentResult::TALENT1_CODE && $val == 9){
                       $result->other_name = $request['StudentResultForm']['other_talent1']  ;
                     }
                     if($key == StudentResult::TALENT2_CODE && $val == 9){
                       $result->other_name = $request['StudentResultForm']['other_talent2']  ;
                     }
                    
                     $result->save();
                 }
                 $student = \common\models\Student::findByGuid($guid, $stdParams);

                 //$student->is_result = $overallResult;
                 $student->modified_by = Yii::$app->user->id;
                 $student->save();
                 $transaction->commit();
                 Yii::$app->session->setFlash('success', 'Result Entered successfully.');
                 return $this->redirect(['index']);
             }
             catch (\Exception $ex) {
                 $transaction->rollBack();
                 throw new \components\exceptions\AppException($ex->getMessage());
             }
        }
        return $this->render('obe_result_entry', [
                    'model' => $model,
                    'student' => $student,
                    'result' => $result,
                    'selectedGrades' => $selectedGrades
        ]);
    }

    public function actionResultSummary(){
        if (!Yii::$app->user->can(AuthItem::STUDENT_RESULT_SUMMARY)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
          try {
            $model = new \common\models\search\StudentResultSearch;
            $model->regional_code = $this->regionalCode;
            $model->study_center_id = $this->studyCenterId;
            $requestParams = \Yii::$app->request->queryParams;
            $dataProvider = $model->search($requestParams); 
            
            return $this->render('result-summary' , [
                        'searchModel' => $model,
                        'dataProvider' => $dataProvider
            ]);
        }
        catch (\Exception $ex) { 
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
    
    public function actionResultDetails($guid)
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_RESULT_DETAILS)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        $model = $this->findByModel($guid);
        return $this->render('result-details', [
                    'model' => $model
        ]);
    }
    
    public function actionObeResultReport(){
        if (!Yii::$app->user->can(AuthItem::OBE_RESULT_REPORT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        if (!Yii::$app->user->hasAdminRole()
                && !Yii::$app->user->hasStudyCenterRole()
                && !Yii::$app->user->hasRcExaminationRole()
                && !Yii::$app->user->hasSubAdminRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        }
        $this->layout = false;
        ini_set("memory_limit", "-1");
        set_time_limit(0);
        
        $searchModel = new \common\models\search\StudentResultSearch();
        $searchModel->regional_code = $this->regionalCode;
        $searchModel->study_center_id = $this->studyCenterId;
        $data = $searchModel->search(\Yii::$app->request->queryParams,true);
        return $this->render('/student/obe_result_report', [
                    'data' => $data,
        ]);
    }
    
   public function actionObeResultExport()
    {
        $grades = StudentResult::getGradeDropDown();
        $subjects = \common\models\Subject::getSubjectDropdown();
        $talents = StudentResult::getTalentDropDown();
        $virtues = StudentResult::getVirtueDropDown();
        $results = StudentResult::getResultDropDown();
        if (!Yii::$app->user->hasAdminRole()
                && !Yii::$app->user->hasStudyCenterRole()
                && !Yii::$app->user->hasRcExaminationRole()
                && !Yii::$app->user->hasSubAdminRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        }
        
        ini_set('memory_limit', '-1');
        set_time_limit(-1);
        $searchModel = new \common\models\search\StudentResultSearch();
        $searchModel->regional_code = $this->regionalCode;
        $searchModel->study_center_id = $this->studyCenterId;
        
        $exportData = $searchModel->search(\Yii::$app->request->queryParams, true);
        $headerFields = ['S.No.','AI Code','AI Name','AI Address','Enrollment No','Student Name', 'Reference No',
            'Subject 1', 'Grade', 'Subject 2', 'Grade','Subject 3', 'Grade','Subject 4', 'Grade',
            'Subject 5', 'Grade','Subject 6', 'Grade','Subject 7', 'Grade',
             'Talent 1', 'Talent 2', 'Virtue 1', 'Virtue 2', 'Virtue 3'
            ];
       		
		$delimiter = ",";
		$filename = "obe_result_" . time() . ".csv";
		
    
		//create a file pointer
		$fileObj = fopen('php://memory', 'w');
		fputcsv($fileObj, $headerFields, $delimiter);
        
        $i = 1;
        foreach($exportData as $data) {
            $other_talent1 = '';$other_talent2 = '';
            if(!empty($data['talent1_other'])){
                $other_talent1 = " - ". $data['talent1_other'];
            }
                unset($data['talent1_other']);
            
            
             if(!empty($data['talent2_other'])){
                $other_talent2 = " - ". $data['talent2_other'];
            }
                unset($data['talent2_other']);
            
            $data['subject1'] = !empty($data['subject1'])? $subjects[$data['subject1']]: '';
            $data['subject2'] = !empty($data['subject2'])? $subjects[$data['subject2']]: '';
            $data['subject3'] = !empty($data['subject3'])? $subjects[$data['subject3']]: '';
            $data['subject4'] = !empty($data['subject4'])? $subjects[$data['subject4']]: '';
            $data['subject5'] = !empty($data['subject5'])? $subjects[$data['subject5']]: '';
            $data['subject6'] = !empty($data['subject6'])? $subjects[$data['subject6']]: '';
            $data['subject7'] = !empty($data['subject7'])? $subjects[$data['subject7']]: '';
            $data['grade1'] = !empty($data['grade1'])? $grades[$data['grade1']]: '';
            $data['grade2'] = !empty($data['grade2'])? $grades[$data['grade2']]: '';
            $data['grade3'] = !empty($data['grade3'])? $grades[$data['grade3']]: '';
            $data['grade4'] = !empty($data['grade4'])? $grades[$data['grade4']]: '';
            $data['grade5'] = !empty($data['grade5'])? $grades[$data['grade5']]: '';
            $data['grade6'] = !empty($data['grade6'])? $grades[$data['grade6']]: '';
            $data['grade7'] = !empty($data['grade7'])? $grades[$data['grade7']]: '';
            $data['talent1'] = !empty($data['talent1'])? $talents[$data['talent1']] . $other_talent1: '';
            $data['talent2'] = !empty($data['talent2'])? $talents[$data['talent2']] . $other_talent2: '';
            $data['virtue1'] = !empty($data['virtue1'])? $virtues[$data['virtue1']]: '';
            $data['virtue2'] = !empty($data['virtue2'])? $virtues[$data['virtue2']]: '';
            $data['virtue3'] = !empty($data['virtue3'])? $virtues[$data['virtue3']]: '';
            //$data['is_result'] = !empty($data['is_result'])? $results[$data['is_result']]: '';
            array_unshift($data, $i);
            fputcsv($fileObj, $data, $delimiter);
            $i++;
        }
		
		fseek($fileObj, 0);
		header('Content-Type: text/csv');
		header('Content-Disposition: attachment; filename="' . $filename . '";');
		
		//output all remaining data on a file pointer
		fpassthru($fileObj);
		exit();
    }
    
    private function _checkResultEntryOpen(){
        $entryOpen = true;
//        if (Yii::$app->user->hasStudyCenterRole())
//        {       
//            $entryOpen = \common\models\BlockDate::getAIObeValidity();
//        }
//       if(!$entryOpen){
//            throw new \components\exceptions\AppException(Yii::t('app', 'OBE Result Entry have been stopped'));
//        }
        
    }
     
}
