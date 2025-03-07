<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace backend\controllers\traits;

use Yii;
use common\models\Student;
use common\models\StudentSubject;
use common\models\StudentSubjectTmaLog;
use common\models\search\StudentActivitySearch;
use common\models\caching\ModelCache;
use common\models\AuthItem;
use common\models\search\TmaReAllocationSearch;

/**
 *
 * @author Anshita
 */
trait StudentTmaTrait
{
    
    public function actionTmaList()
    {
        if (!Yii::$app->user->can(AuthItem::TMA_LIST)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
       // $this->_checkTMAEntry();
       $entryOpen = $this->_checkEntryOpen();
       //throw new \components\exceptions\AppException(Yii::t('app', 'TMA Marks Entry have been stopped'));
        $current_academic_code = \common\models\AcademicYear::getActiveAcademicYearCode(\common\models\Stream::STREAM_1CODE);
        $searchModel = new \common\models\search\TmaSearch();
        $searchModel->regional_code = $this->regionalCode;
        $searchModel->study_center_id = $this->studyCenterId;
        $searchModel->tma_received_status = TRUE;
       // $searchModel->academic_year_code = $current_academic_code - 1;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams, Student::TMA_CURRENT_SESSION);
        return $this->render('tma_list', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
                    'type' => Student::TMA_CURRENT_SESSION,
                    'entryOpen' => $entryOpen
        ]);
    }
    
    public function actionTmaArchivedList()
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_TMA_ARCHIEVED_LIST)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
       // $this->_checkTMAEntry();
        $entryOpen = $this->_checkEntryOpen();
       //throw new \components\exceptions\AppException(Yii::t('app', 'TMA Marks Entry have been stopped'));
        $searchModel = new \common\models\search\TmaSearch();
        $searchModel->regional_code = $this->regionalCode;
        $searchModel->study_center_id = $this->studyCenterId;
         $searchModel->current_year = $entryOpen['academic_year_code'];
        $searchModel->current_block = $entryOpen['block_code'];
         $searchModel->tma_received_status = TRUE;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams, Student::TMA_PREVIOUS_YEAR);
        return $this->render('tma_list', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
                    'type' => Student::TMA_PREVIOUS_YEAR,
                    'entryOpen' => $entryOpen
        ]);
    }
    
    public function actionTmaLateFeeList()
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_TMA_LATE_FEE_LIST)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
      //  $this->_checkTMAEntry();
        $entryOpen = $this->_checkEntryOpen();
       //throw new \components\exceptions\AppException(Yii::t('app', 'TMA Marks Entry have been stopped'));
        $searchModel = new \common\models\search\TmaSearch();
        $searchModel->regional_code = $this->regionalCode;
        $searchModel->study_center_id = $this->studyCenterId;
        $searchModel->tma_received_status = TRUE;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams, Student::TMA_LATE_FEE);
        return $this->render('tma_list', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
                    'type' => Student::TMA_LATE_FEE,
                    'entryOpen' => $entryOpen
        ]);
    }

    public function actionTmaReceivedList()
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_TMA_RECIEVED_LIST)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        //throw new \components\exceptions\AppException(Yii::t('app', 'TMA Receiving Entry have been stopped'));
      // $this->_checkTMAEntry();
//        $entryOpen['academic_year_code'] = 2021;
//        $entryOpen['block_code'] = 11;
        
        $receieveEntryOpen = $this->_checkTMAReceivingEntry();        
        $entryOpen = $this->_checkTMAEntry();
        $searchModel = new \common\models\search\TmaSearch();
        $searchModel->regional_code = $this->regionalCode;
        $searchModel->study_center_id = $this->studyCenterId;
        $searchModel->academic_year_code = $entryOpen['academic_year_code'];
        $searchModel->block_code = $entryOpen['block_code'];
        $searchModel->tma_received_status = false;
        //echo "<pre>"; print_r($searchModel);exit;
       // $searchModel->academic_year_code = $current_academic_code - 1;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams, Student::TMA_CURRENT_SESSION);
        return $this->render('tma_received', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
                    'type' => Student::TMA_CURRENT_SESSION,
                    'entryOpen' => $entryOpen
        ]);
    }
    
    public function actionTmaArchivedReceivedList()
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_TMA_ARCHIVED_RECIEVED_LIST)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
       // $this->_checkTMAEntry();
        //throw new \components\exceptions\AppException(Yii::t('app', 'TMA Receiving Entry have been stopped'));

        $receieveEntryOpen = $this->_checkTMAReceivingEntry(); 
        $entryOpen = $this->_checkTMAEntry();
        $searchModel = new \common\models\search\TmaSearch();
        $searchModel->regional_code = $this->regionalCode;
        $searchModel->study_center_id = $this->studyCenterId;
        $searchModel->current_year = $entryOpen['academic_year_code'];
        $searchModel->current_block = $entryOpen['block_code'];
        $searchModel->tma_received_status = FALSE;
        $searchModel->tma_received_status = FALSE;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams, Student::TMA_PREVIOUS_YEAR);
        return $this->render('tma_received', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
                    'type' => Student::TMA_PREVIOUS_YEAR,
                    'entryOpen' => $entryOpen
        ]);
    }
    
    public function actionTmaLateFeeReceivedList()
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_TMA_LATE_FEE_RECIEVED_LIST)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
      //  $this->_checkTMAEntry();
        //throw new \components\exceptions\AppException(Yii::t('app', 'TMA Receiving Entry have been stopped'));

        $receieveEntryOpen = $this->_checkTMAReceivingEntry(); 
        $entryOpen = $this->_checkTMAEntry();
        $searchModel = new \common\models\search\TmaSearch();
        $searchModel->regional_code = $this->regionalCode;
        $searchModel->study_center_id = $this->studyCenterId;
        $searchModel->tma_received_status = FALSE;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams, Student::TMA_LATE_FEE);
        return $this->render('tma_received', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
                    'type' => Student::TMA_LATE_FEE,
                    'entryOpen' => $entryOpen
        ]);
    }

    public function actionIsTmaChecked()
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_IS_TMA_CHECKED)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $this->_checkTMAEntry();
        try {
            $postParams = Yii::$app->request->post();
            $studentGuid = isset($postParams['guid']) ? $postParams['guid'] : null;
            $subjectCode = isset($postParams['subjectCode']) ? $postParams['subjectCode'] : null;

            if( empty($studentGuid) || empty($subjectCode) ){
                throw new \components\exceptions\AppException("Invalid Request.");
            }

            $student = \common\models\Student::findByGuid($studentGuid);
            if(empty($student)){
                throw new \components\exceptions\AppException("Invalid Request. Student not found.");
            }
            
            $params = [
                'resultCount' => ModelCache::RETURN_ONE,
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                'subjectCode' => $subjectCode
            ];
         
            $studentSubject = \common\models\StudentSubject::findByStudentId($student['id'], $params);
            $status = ($studentSubject->is_tma_checked == \common\models\StudentSubject::IS_TMA_CHECKED_YES) ? \common\models\StudentSubject::IS_TMA_CHECKED_NO : \common\models\StudentSubject::IS_TMA_CHECKED_YES;
            $studentSubject->is_tma_checked = $status;
            $studentSubject->save(TRUE, ['is_tma_checked']);

            // $this->setSuccessMessage('Tma Checked successfully.');
            return \components\Helper::outputJsonResponse(['success' => 1, 'status' => $status]);
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    public function actionUpdateTmaMarks()
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_UPDATE_TMA_MARKS)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        // Stopping TMA Entry for AIs for the time being
        $this->_checkTMAEntry();
        $postParams = Yii::$app->request->post();
        if (!isset($postParams['subjectCode']) || empty($postParams['subjectCode'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }
        if (!isset($postParams['studentId']) || empty($postParams['studentId'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }
        if (!isset($postParams['tmaMarks']) || empty($postParams['tmaMarks'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }
        $tmaMarks = $postParams['tmaMarks'];
        if ($tmaMarks < 0 ) {
            throw new \components\exceptions\AppException(Yii::t('app', 'Marks cannnot be negative'));
        }
        
        $studentId = $postParams['studentId'];
        $subjectCode = $postParams['subjectCode'];
        
        $params = [
            'resultCount' => ModelCache::RETURN_ONE,
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
            'subjectCode' => $subjectCode
        ];
         
        $studentSubject = \common\models\StudentSubject::findByStudentId($studentId, $params);
        if(!empty($studentSubject)){
           if(Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasRcExaminationRole()){
                $studentSubject->tma_revised_marks = $tmaMarks;
                if(!isset($studentSubject->tma_marks) || empty($studentSubject->tma_marks)){
                    $studentSubject->tma_marks = $tmaMarks;
                }
            }
            else{
                $studentSubject->tma_marks = $tmaMarks;
            }
            $studentSubject->modified_by = Yii::$app->user->id;
            $studentSubject->save();
        }
        return \components\Helper::outputJsonResponse(['success' => 1]);
    }
    
    public function actionBulkFreezeTma()
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_BULK_TMA_FREEZE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        if (!Yii::$app->user->hasAdminRole()
                && !Yii::$app->user->hasStudyCenterRole()
                && !Yii::$app->user->hasRcExaminationRole()
                && !Yii::$app->user->hasProjectManagerRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        }
        
        $this->_checkTMAEntry();
        
        $postParams = Yii::$app->request->post();
        if (!isset($postParams['students']) || empty($postParams['students'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }
        $messages = [];
        foreach($postParams['students'] as $student){
            $temp = json_decode($student);
            $params = [
                'resultCount' => ModelCache::RETURN_ONE,
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                'subjectCode' => $temp->subject_code
            ];
            
            $studentSubject = StudentSubject::findByStudentId($temp->student_id, $params);
            if ($studentSubject == NULL) {
                $messages[] = "Student Subject -$studentId doesn't exist.";
                continue;
            }
            
            $status = StudentSubject::TMA_STATUS_AI_FREEZE;
            
            if(Yii::$app->user->hasStudyCenterRole() || Yii::$app->user->hasProjectManagerRole()){
                if (empty($studentSubject->tma_marks)) {
                    $messages[] = "Student Subject -$temp->student_id , Subject Code :- $temp->subject_code can't be freezed , marks not provided";
                    continue;
                }
                
                if($studentSubject ->tma_status != StudentSubject::TMA_STATUS_PENDING){
                    $messages[] = "Student Subject -$temp->student_id , Subject Code :- $temp->subject_code can't be freezed ,already freezed";
                    continue;
                }
                
                $status = StudentSubject::TMA_STATUS_AI_FREEZE;
                $tmaMarks = $studentSubject->tma_marks;
            }
            
            if( Yii::$app->user->hasRcExaminationRole()){
                if (empty($studentSubject->tma_revised_marks)) {
                    $messages[] = "Student Id- $temp->student_id, Subject Code :- $temp->subject_code can't be freezed , marks not provided";
                    continue;
                }
                
                if($studentSubject ->tma_status == StudentSubject::TMA_STATUS_RC_FREEZE){
                    $messages[] = "Student Id -$temp->student_id , Subject Code :- $temp->subject_code can't be freezed ,already freezed";
                    continue;
                }
                
                $status = StudentSubject::TMA_STATUS_RC_FREEZE;
                $tmaMarks = $studentSubject->tma_revised_marks;
            }
            
            $transaction = \Yii::$app->db->beginTransaction();
            try {
                
                //Saving Status in Student Subject Table
                if(!empty($studentSubject)){
                    $studentSubject->tma_status = $status;
                    $studentSubject->modified_by = Yii::$app->user->id;
                    $studentSubject->save();
                }
               
                // Saving Logs
                (new StudentSubjectTmaLog)->saveLog([
                    'student_id' => $temp->student_id,
                    'subject_code' => $temp->subject_code,
                    'status' =>  StudentSubjectTmaLog::TMA_STATUS_LOCKED,
                    'tma_marks' => $tmaMarks,
                    'role_id' => Yii::$app->user->identity->role_id,
                    'created_by' => Yii::$app->user->id
                ]);
                $transaction->commit();
            }
            catch (\Exception $ex) {
                $transaction->rollBack();
                $messages[] = "Student Id:- $temp->student_id, Subject Code :- $temp->subject_code raised error:-" . $ex->getMessage();
                continue;
            } 
        }

        return \components\Helper::outputJsonResponse(['success' => 1, 'failedMessages' => $messages]);
    }
    
    public function actionBulkReceiveTma()
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_BULK_RECEIVE_TMA)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        if (!Yii::$app->user->hasAdminRole()
                && !Yii::$app->user->hasStudyCenterRole()
                && !Yii::$app->user->hasRcExaminationRole()
                && !Yii::$app->user->hasProjectManagerRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        }
        
        $entryOpen = $this->_checkTMAEntry();
        $postParams = Yii::$app->request->post();
        if (!isset($postParams['students']) || empty($postParams['students'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }
        $messages = [];
        foreach($postParams['students'] as $student){
            $temp = json_decode($student);
            $params = [
                'resultCount' => ModelCache::RETURN_ONE,
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                'subjectCode' => $temp->subject_code
            ];
            
            $studentSubject = StudentSubject::findByStudentId($temp->student_id, $params);
            if ($studentSubject == NULL) {
                $messages[] = "Student Subject -$studentId doesn't exist.";
                continue;
            }
            if($studentSubject ->tma_received != StudentSubject::TMA_NOT_RECEIVE){
                    $messages[] = "Student Subject -$temp->student_id , Subject Code :- $temp->subject_code can't be received ,already received";
                    continue;
            }
            $status = StudentSubject::TMA_RECEIVE_AI;
            
            if( Yii::$app->user->hasRcExaminationRole()){
                $status = StudentSubject::TMA_RECEIVE_RC;
                //$tmaMarks = $studentSubject->tma_revised_marks;
            }
            
            $transaction = \Yii::$app->db->beginTransaction();
            try {
                
                //Saving Status in Student Subject Table
                if(!empty($studentSubject)){
                    $studentSubject->tma_received = $status;
                    $studentSubject->modified_by = Yii::$app->user->id;
                    $studentSubject->save();
                }
             
//                // Saving Logs
                (new StudentSubjectTmaLog)->saveLog([
                    'student_id' => $temp->student_id,
                    'subject_code' => $temp->subject_code,
                    'status' =>  StudentSubjectTmaLog::TMA_STATUS_RECEIVED,
                    'role_id' => Yii::$app->user->identity->role_id,
                    'created_by' => Yii::$app->user->id
                ]);
                $transaction->commit();
            }
            catch (\Exception $ex) {
                $transaction->rollBack();
                $messages[] = "Student Id:- $temp->student_id, Subject Code :- $temp->subject_code raised error:-" . $ex->getMessage();
                continue;
            } 
        }

        return \components\Helper::outputJsonResponse(['success' => 1, 'failedMessages' => $messages]);
    }
      /**
    * Exports csv file
    */
    public function actionExportTma()
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_EXPORT_TMA)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
       $this->exportTma(Student::TMA_CURRENT_SESSION);
    }
    
    public function actionExportPreviousTma()
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_EXPORT_PREVIOUS_TMA)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
       $this->exportTma(Student::TMA_PREVIOUS_YEAR);
    }
    
    public function actionExportLateTma()
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_EXPORT_LATE_TMA)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
       $this->exportTma(Student::TMA_LATE_FEE);
    }
    
    private function exportTma($type)
    {
        if (!Yii::$app->user->hasAdminRole()
                && !Yii::$app->user->hasStudyCenterRole()
                && !Yii::$app->user->hasRcExaminationRole()
                && !Yii::$app->user->hasSubAdminRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        }
        
        ini_set('memory_limit', '-1');
        set_time_limit(-1);
        $searchModel = new \common\models\search\TmaSearch();
        $searchModel->regional_code = $this->regionalCode;
        $searchModel->study_center_id = $this->studyCenterId;
        $exportData = $searchModel->search(\Yii::$app->request->queryParams, $type,[], true);
        $headerFields = ['S.No.','Course Code','Enrollment No','Student Name', 'Subject', 'Subject Code', 'Max Marks', 'Awarded Marks',
            'Revised Marks', 'TMA Status'
            ];
       		
		$delimiter = ",";
		$filename = "tma_report_" . time() . ".csv";
		
    
		//create a file pointer
		$fileObj = fopen('php://memory', 'w');
		fputcsv($fileObj, $headerFields, $delimiter);
        
        $i = 1;
        foreach($exportData as $data) {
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
     
      /**
    * Provides TMA report
    */
    public function actionTmaReport()
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_TMA_REPORT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        $data = $this->_tmaReport(Student::TMA_CURRENT_SESSION);
        return $this->render('/student/tma_report', [
                    'data' => $data,
        ]);
    }
    
     public function actionTmaPreviousReport()
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_TMA_PREVIOUS_REPORT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        $data = $this->_tmaReport(Student::TMA_PREVIOUS_YEAR);
        return $this->render('/student/tma_report', [
                    'data' => $data,
        ]);
    }
    
     public function actionTmaLateReport()
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_TMA_LATE_FEE_REPORT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        $data = $this->_tmaReport(Student::TMA_LATE_FEE);
        return $this->render('/student/tma_report', [
                    'data' => $data,
        ]);
    }
    
    
    private function _tmaReport($type){
        if (!Yii::$app->user->hasAdminRole()
                && !Yii::$app->user->hasStudyCenterRole()
                && !Yii::$app->user->hasRcExaminationRole()
                && !Yii::$app->user->hasSubAdminRole()
                && !Yii::$app->user->hasProjectManagerRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        }
        $this->layout = false;
        ini_set('memory_limit', '-1');
        set_time_limit(-1);
        $searchModel = new \common\models\search\TmaSearch();
        $searchModel->regional_code = $this->regionalCode;
        $searchModel->study_center_id = $this->studyCenterId;
        
        $data = $searchModel->search(\Yii::$app->request->queryParams, $type,[], true);
        return $data;
        
    }
    
    private function _checkTMAEntry(){
        $entryOpen = true;
        if (Yii::$app->user->hasStudyCenterRole() || Yii::$app->user->hasProjectManagerRole())
        {       
            $entryOpen = \common\models\BlockDate::getAITmaMarkSession(\common\models\Stream::STREAM_1CODE);
        }
        
        if (Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasRcExaminationRole() || Yii::$app->user->hasAllRcExaminationRole())
        {
             $entryOpen = \common\models\BlockDate::getRCTmaMarkSession(\common\models\Stream::STREAM_1CODE);
        }
        if(!$entryOpen){
            throw new \components\exceptions\AppException(Yii::t('app', 'TMA Marks Entry have been stopped'));
        }
        return $entryOpen;
    }

    private function _checkTMAReceivingEntry(){
        $receieveEntryOpen = true;
        if (Yii::$app->user->hasStudyCenterRole() || Yii::$app->user->hasProjectManagerRole())
        {       
            $receieveEntryOpen = \common\models\BlockDate::getTmaReceivingSession(\common\models\Stream::STREAM_1CODE);
        }
        
        if (Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasRcExaminationRole() || Yii::$app->user->hasAllRcExaminationRole())
        {
             $receieveEntryOpen = \common\models\BlockDate::getRCTmaReceivingSession(\common\models\Stream::STREAM_1CODE);
        }
        if(!$receieveEntryOpen){
            throw new \components\exceptions\AppException(Yii::t('app', 'TMA Receiving Entry have been stopped'));
        }
        return $receieveEntryOpen;
    }
    
    private function _checkEntryOpen(){
        $entryOpen = '';
        if (Yii::$app->user->hasStudyCenterRole() || Yii::$app->user->hasProjectManagerRole() || Yii::$app->user->hasAdminRole())
        {       
            $entryOpen = \common\models\BlockDate::getAITmaMarkSession(\common\models\Stream::STREAM_1CODE);
        }
        
        if (Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasRcExaminationRole() || Yii::$app->user->hasAllRcExaminationRole())
        {
             $entryOpen = \common\models\BlockDate::getRCTmaMarkSession(\common\models\Stream::STREAM_1CODE);
        }
        
        if(!$entryOpen){
            throw new \components\exceptions\AppException(Yii::t('app', 'TMA Marks Entry have been stopped'));
        }
        return $entryOpen;
    }

    public function actionTmaMarks($guid, $subjectCode)
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_TRAIT_TMA_MARKS)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $studentModel = \common\models\Student::findByGuid($guid, ['resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT]);
        
        if(empty($studentModel)){
            throw new \components\exceptions\AppException("Oops! Student Doesn'\t exist.");
        }
        $studentId = $studentModel->id;

        $model = $this->findByStudentSubjectModel($studentId, $subjectCode);
        if(empty($model)){
            throw new \components\exceptions\AppException("Oops! Student TMA Doesn'\t exist.");
        }
        $mediaId = $model->tma_media_id;
        if(empty($mediaId)){
            throw new \components\exceptions\AppException("Oops! Tma Not Uploaded By Student.");
        }

        if (Yii::$app->user->hasSubjectExpertRole()) {
            $subjectExpertModel = \common\models\SubjectExpert::findByUserId(Yii::$app->user->id);
            
            if(empty($subjectExpertModel)){
                throw new \components\exceptions\AppException("Oops! Subject Expert doesn'\t exist.");
            }
            $subjectExpertId = $subjectExpertModel['id'];
            if ($subjectExpertId != $model->subject_expert_id) {
                throw new \components\exceptions\AppException("Oops! You are not assigned this Subject.");
            }
        } else {
            $this->__validateAccess($studentModel);
        }
        $result = \common\models\Tma::getTmaMarks($subjectCode);
        if(!empty($result)){
            $tmaMaxMarks = $result['tmaMaxMarks'];
        }
      
        //print_r($tmaMaxMarks);exit;
        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            $model->created_by = Yii::$app->user->id;
            $model->modified_by = Yii::$app->user->id;
            if ($model->load($postData) && $model->validate() && $model->validateMarks($model)) {
                
                //check for valid weightage marks
                $tmaWeightageMarks = \common\models\Tma::calculateWeightageMarks($model->tma_marks, $tmaMaxMarks, $result['weightageMarks']);
                if(round($tmaWeightageMarks, 1) != $model->tma_weightage_marks)
                {
                    throw new \components\exceptions\AppException('Weightage Marks Invalid..!!');
                }

                $model->tma_q1_mark =  $model->tma_q1_mark;
                $model->tma_q2_mark =  $model->tma_q2_mark;
                $model->tma_q3_mark =  $model->tma_q3_mark;
                $model->tma_q4_mark =  $model->tma_q4_mark;
                $model->tma_q5_mark =  $model->tma_q5_mark;
                $model->tma_q6_mark =  $model->tma_q6_mark;
                $model->tma_marks   =  $model->tma_marks;
                $model->tma_weightage_marks = $model->tma_weightage_marks;
                $model->tma_comments = $model->tma_comments;
                $model->tma_evaluation_date = date('Y-m-d');

                $model->tma_evaluation_status = \common\models\StudentSubject::IS_TMA_EVALUATED_YES;
                if($model->save()){
                    $loggingParams = [
                        'student_id' => $studentId,
                        'status' => \common\models\StudentSubjectTmaLog::TMA_STATUS_EVALUATED,
                        'subject_code' =>  $subjectCode,
                        'media_id' => $mediaId,
                        'academic_year_code' => \common\models\AcademicYear::getActiveAcademicYearCode(\common\models\Stream::STREAM_1CODE),
                        'subject_expert_id' => $subjectExpertId,
                        'block_code' => \common\models\Block::getActiveBlock(\common\models\Stream::STREAM_1CODE),
                        
                    ];
                    (new \common\models\StudentSubjectTmaLog())->saveLog($loggingParams);

                    $this->setSuccessMessage('Tma Marks Saved Successfully.');
                }
            }
            
        }
        
        return $this->render('tma-marks', [
            'model' => $model,
            'result' => $result,
        ]);
                    
        
    }

    private function findByStudentSubjectModel($studentId, $subjectCode)
    {
        $model = \common\models\StudentSubject::findByStudentId($studentId, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                    'subjectCode' => $subjectCode,
                    
        ]);
        if ($model === NULL) {
            throw new \components\exceptions\AppException("Oops! You are trying to access student subject doesn't exist or deleted.");
        }
        return $model;
    }
    
      /**
     * student count for tma allocation screen
     * @return type
     */
    public function actionTmaStudentSubjectList()
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_TMA_SUBJECT_LIST)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        try {
            $model = new \common\models\search\TmaAllocationSearch;
            $model->regional_code = $this->regionalCode;
            $model->study_center_id = $this->studyCenterId;
            $dataProvider = $model->search(\Yii::$app->request->queryParams);
           
            return $this->render('tma_allocation_list', [
                'searchModel' => $model,
                'dataProvider' => $dataProvider,
            ]);
        }
        catch (\Exception $ex) { 
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
    
    
    /**
     * Mapped student count for  tma allocation screen
     * @return type
     */
    public function actionTmaMappedStudentSubjectList()
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_TMA_MAPPED_SUBJECT_LIST)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
         try {
            $model = new \common\models\search\TmaAllocationSearch;
            $model->regional_code = $this->regionalCode;
            $model->study_center_id = $this->studyCenterId;
            $dataProvider = $model->search(\Yii::$app->request->queryParams, true);
            return $this->render('tma_allocation_list', [
                'searchModel' => $model,
                'dataProvider' => $dataProvider,
             
            ]);
        }
        catch (\Exception $ex) { 
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
    

    /**
     * Screen to choose Reallocation level
     * RC Wise or AI wise
     * @return type
     */
    public function actionRcAndAiWiseReAllocateTma()
    {
        if (!Yii::$app->user->can(AuthItem::RC_AND_AI_WISE_RE_ALLOCATE_TMA)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        return $this->render('tma_reallocation_level_ai_and_rc_wise');
    }

    public function actionTmaStudentReAllocationSubjectList()
    {
        if (!Yii::$app->user->can(AuthItem::TMA_STUDENT_RE_ALLOCATION_SUBJECT_LIST)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        try {
            $regionalCenterCode = null;
            $model = new \common\models\search\TmaReAllocationSearch;
            $requestParams = \Yii::$app->request->queryParams;
            if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole()) {
                $model->regional_code = Yii::$app->user->getRegionalCentres();
                 
                if (!empty($model->regional_code)) {
                    $requestParams['regional_code'] =  $model->regional_code;
                }
                $regionalCenterCode = $model->regional_code;
            }
            
            if(!empty($requestParams ['TmaReAllocationSearch']['subject_code']) || !empty($requestParams ['TmaReAllocationSearch']['tma_medium_code'])){
                $dataProvider = $model->reAllocationSearch($requestParams);
            }else{
                $model->load($requestParams);
                $dataProvider = [];
            }
            
            return $this->render('tma_re_allocation_list', [
                'searchModel' => $model,
                'dataProvider' => $dataProvider,
                'regionalCenterCode' => $regionalCenterCode
            ]);
        }
        catch (\Exception $ex) { 
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    public function actionReAllocation($subjectCode, $mediumCode,  $regionalCode= null, $studyCentre = null, $unAllocatedStudents = null)
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_REALLOCATE_TMA)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = new \common\models\search\TmaReAllocationSearch;
        $params=[
            'subjectCode' => $subjectCode,
            'mediumCode' => $mediumCode,
            'regionalCenterCode' => $regionalCode,
            'studyCentre' => $studyCentre,
        ];
        $data = $model->search($params);
            $unAllocatedStudents = isset($data['TotUnAllocatedSubjects'])?$data['TotUnAllocatedSubjects']:'';
            $unAllocatedbutUnEvaluatedStudents = isset($data['TotAllocated_UnEvaluatedSubjects'])?$data['TotAllocated_UnEvaluatedSubjects']:'';
     
        //print_r($unAllocatedStudents);die;
        $studyCenterDropdownParams = [];
        if(!empty($regionalCode)){
            $studyCenterDropdownParams = [
                'regionalCenterCode' => $regionalCode,
                'mediumCode' => $mediumCode,
                'subjectCode' => $subjectCode,
                'joinWithSubjectExpert' => 'innerJoin',
                'joinWithSubjectExpertDetail' => 'innerJoin',
                'joinWithSubject' => 'innerJoin',
                'joinWithMedium' => 'innerJoin'
            ];
        }
        $studyCenterList = \common\models\StudyCenter::getStudyCenterDropdown($studyCenterDropdownParams);
        return $this->render('re_allocation',[
            'regionalCode' => $regionalCode,
            'studyCenterList' => $studyCenterList,
            'mediumCode' => $mediumCode,
            'subjectCode' => $subjectCode,
            'studyCentre' => $studyCentre,
            'unAllocatedStudents' => $unAllocatedStudents,
            'unAllocatedbutUnEvaluatedStudents' => $unAllocatedbutUnEvaluatedStudents
        ]);
    
    }

    
   /**
    * Allocate TMA Evaluator
    * @param type $subject_code
    * @param type $medium_code
    */
    public function actionAllocateTma($subjectCode, $mediumCode, $studyCentre, $mapped)
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_ALLOCATE_TMA)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        try {
            $params['subjectCode'] = $subjectCode;
            $params['mediumCode'] = $mediumCode;
            $params['studyCentreId'] = $studyCentre;
            $params['mapped'] = $mapped;
            $subjectExperts = $this->_getStudyCenterSubjectExperts($params) ;
            $studentSubjects = $this->_getTmaUploaded($params);
            $studentsCount = count($studentSubjects);
            $n = 0;
            $allocate = [];
            while($n < $studentsCount){
                foreach($subjectExperts as $se){
                    $allocate[$n]['student_id'] = $studentSubjects[$n]['student_id'];
                    $allocate[$n]['subject_code'] = $studentSubjects[$n]['subject_code'];
                    $allocate[$n]['subject_expert_id'] = $se['subject_expert_id'];
                    $allocate[$n]['subject_expert_detail_id'] = $se['id'];
                    $n = $n + 1;
                    if($n == $studentsCount){
                        break;
                    }
                }
            }
            //print_r($allocate);exit;
            foreach ($allocate as $key => $val) {
                $studentSubject = \common\models\StudentSubject::findByKeys([
                    'studentId' => $val['student_id'],
                    'studyCentreId' => $studyCentre,
                    'subjectCode' => $val['subject_code'],
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
                ]);
               
                if(!empty($studentSubject) && $studentSubject->tma_evaluation_status == \common\models\StudentSubject::TMA_EVALUATION_STATUS_PENDING){

                    $studentSubject->subject_expert_id = $val['subject_expert_id'];
                    $studentSubject->subject_expert_detail_id = $val['subject_expert_detail_id'];
                    $studentSubject->tma_allocation_status = \common\models\StudentSubject::TMA_ALLOCATION_STATUS_ALLOCATED;
                    $studentSubject->tma_allocated_date  = date('Y-m-d');
                    $studentSubject->modified_by = Yii::$app->user->id;
                    $studentSubject->modified_on = time();
                    if($studentSubject->save(true, ['subject_expert_id', 'subject_expert_detail_id','tma_allocation_status','tma_allocated_date','modified_by','modified_on'])){
                        $loggingParams = [
                            'student_id' => $val['student_id'],
                            'status' => \common\models\StudentSubjectTmaLog::TMA_STATUS_ALLOCATED,
                            'subject_code' =>  $val['subject_code'],
                            'media_id' => $studentSubject['tma_media_id'],
                            'academic_year_code' => \common\models\AcademicYear::getActiveAcademicYearCode(\common\models\Stream::STREAM_1CODE),
                            'subject_expert_id' => $val['subject_expert_id'],
                            'block_code' => \common\models\Block::getActiveBlock(\common\models\Stream::STREAM_1CODE),
                            
                        ];
                        //print_r($loggingParams);die;
                        (new \common\models\StudentSubjectTmaLog)->saveLog($loggingParams);
                        //\common\models\StudentSubjectTmaLog::saveLog($loggingParams);
                    }
                }
            }
            return \components\Helper::outputJsonResponse(['success' => 1]);
        }
        catch (\Exception $ex) {
            throw new  \components\exceptions\AppException("Invalid request.");
        }
       
    }
    
     /**
     * Reallocate Pending and non Evaluated TMAs
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionReAllocateTma()
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_REALLOCATE_TMA)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        ini_set("memory_limit", "-1");
        set_time_limit(0);
        $subjectCode = Yii::$app->request->post('subjectCode');
        $mediumCode = Yii::$app->request->post('mediumCode');
        $studyCentreId = Yii::$app->request->post('studyCentre');
        $regionalCode = Yii::$app->request->post('regionalCode');
        $subjectExpertDetails = Yii::$app->request->post('subjectExperts');
        $allocationValue = Yii::$app->request->post('allocationValue');
        $subjectExperts = [];
        $k = 0;
        foreach($subjectExpertDetails as $val){
            $arr = explode("-", $val);
            $id  = $arr[0];
            $subject_expert_id = $arr[1];
            $subjectExperts[$k]['id'] = $id;
            $subjectExperts[$k]['subject_expert_id'] = $subject_expert_id;
            $k++;
        }
        if (empty($mediumCode || $subjectCode)) {
            throw new \components\exceptions\AppException("Missing Required Parameters");
        }
        try {
            $params['subjectCode'] = $subjectCode;
            $params['mediumCode'] = $mediumCode;
            if(!empty($studyCentreId)){
                $params['studyCentreId'] = $studyCentreId;
            }else if(!empty($regionalCode)){
                $params['regionalCode'] = $regionalCode;
            }
            $params['allocationValue'] = $allocationValue;
            $studentSubjects = $this->_getTmaPending($params);
            $studentsCount = count($studentSubjects);
                     
            $n = 0;
            while($n < $studentsCount){
                foreach($subjectExperts as $se){
                    $allocate[$n]['student_id'] = $studentSubjects[$n]['student_id'];
                    $allocate[$n]['subject_code'] = $studentSubjects[$n]['subject_code'];
                    $allocate[$n]['subject_expert_id'] = $se['subject_expert_id'];
                    $allocate[$n]['subject_expert_detail_id'] = $se['id'];
                    $n = $n + 1;
                    if($n == $studentsCount){
                        break;
                    }
                }
            }
            foreach ($allocate as $key => $val) {
                $studentSubject = \common\models\StudentSubject::findByKeys([
                    'studentId' => $val['student_id'],
                    //'studyCentreId' => $studyCentreId,
                    'subjectCode' => $val['subject_code'],
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
                ]);
               
                if(!empty($studentSubject) && $studentSubject->tma_evaluation_status == \common\models\StudentSubject::TMA_EVALUATION_STATUS_PENDING){

                    $studentSubject->subject_expert_id = $val['subject_expert_id'];
                    $studentSubject->subject_expert_detail_id = $val['subject_expert_detail_id'];
                    $studentSubject->tma_allocation_status = \common\models\StudentSubject::TMA_ALLOCATION_STATUS_ALLOCATED;
                    $studentSubject->tma_allocated_date  = date('Y-m-d');
                    $studentSubject->modified_by = Yii::$app->user->id;
                    $studentSubject->modified_on = time();
                    if($studentSubject->save(true, ['subject_expert_id', 'subject_expert_detail_id','tma_allocation_status','tma_allocated_date','modified_by','modified_on'])){
                        $loggingParams = [
                            'student_id' => $val['student_id'],
                            'status' => \common\models\StudentSubjectTmaLog::TMA_STATUS_ALLOCATED,
                            'subject_code' =>  $val['subject_code'],
                            'media_id' => $studentSubject['tma_media_id'],
                            'academic_year_code' => \common\models\AcademicYear::getActiveAcademicYearCode(\common\models\Stream::STREAM_1CODE),
                            'subject_expert_id' => $val['subject_expert_id'],
                            'block_code' => \common\models\Block::getActiveBlock(\common\models\Stream::STREAM_1CODE),
                            
                        ];
                        (new \common\models\StudentSubjectTmaLog)->saveLog($loggingParams);
                    }
                }
            }
            return \components\Helper::outputJsonResponse(['success' => 1]);
        }
        catch (\Exception $ex) {
            throw new  \components\exceptions\AppException("Invalid request.");
        }
       
    }
    
    /**
     * 
     * @param type $params
     * @return type
     * Get Subject Experts for Study Centre as per subject code and medium
     */
    private function _getStudyCenterSubjectExperts($params){
        $queryParams = [];
        $queryParams['resultFormat'] = ModelCache::RETURN_TYPE_OBJECT;
        $queryParams['resultCount'] = ModelCache::RETURN_ALL;
        $queryParams['joinWithSubjectExpert'] = 'innerJoin';
//        $queryParams['studyCentreId'] = $this->studyCenterId;
        $queryParams = \yii\helpers\ArrayHelper::merge($queryParams, $params);
        $records = \common\models\SubjectExpertDetail::findByKeys($queryParams);
        return $records;
    }
    
    /**
     * Get TMAs uploaded online by Student
     * For particular subject & medium
     * For Regional Centre or for Study Centre
     * @param type $params
     * @return type
     */
    private function _getTmaUploaded($params){
        $blockData = \common\models\BlockDate::getActiveTmaBlockForLateFee();
        $queryParams = [
           'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
           'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
           'selectCols' => ['student_id','subject_code','tma_medium_code','tma_evaluation_status','tma_allocation_status'],
           'subjectCode' => $params['subjectCode'],
           'tmaMediumCode' => $params['mediumCode'],
           'joinWithStudent' => 'innerJoin',
           //'studyCenterId' => $params['studyCentreId'],
           'inTmaReceived' => [\common\models\StudentSubject::TMA_UPLOADED_ONLINE, \common\models\StudentSubject::TMA_UPLOADED_ONLINE_WITH_LATE_FEE],
           'inTmaAllocated' => [\common\models\StudentSubject::TMA_ALLOCATION_STATUS_PENDING, NULL],
           'tmaUploadDateGreaterThanAndEqual' => $blockData['tmaStartDate'],
           
        ];
        $mapped = $params['mapped'];
        $studentSubjects = array();
        if(isset($params['studyCentreId']) && !empty($params['studyCentreId']) && !$mapped){
            $queryParams['joinStudyCenter'] = 'innerJoin';
            $queryParams['studyCenterId'] =  $params['studyCentreId'];
            $studentSubjects = \common\models\StudentSubject::findByStudyCenterId($params['studyCentreId'], $queryParams);
        }
        
        if(isset($params['studyCentreId']) && !empty($params['studyCentreId']) && $mapped){
            $queryParams['joinPcpStudyCenter'] = 'innerJoin';
            $queryParams['pcpCentreId'] =  $params['studyCentreId'];
            $studentSubjects = \common\models\StudentSubject::findByPcpCentreId($params['studyCentreId'], $queryParams);
        }
        
        if(isset($params['regionalCode']) && !empty($params['regionalCode'])){
            $queryParams['regionalCode'] =  $params['regionalCode'];
            // print_r($queryParams);exit;
            $studentSubjects = \common\models\StudentSubject::findByRegionalCode($params['regionalCode'], $queryParams);
        }
       
        return $studentSubjects;
    }
    
    private function _getTmaPending($params){
        $blockData = \common\models\BlockDate::getActiveTmaBlockForLateFee();
        $queryParams = [
           'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
           'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
           'selectCols' => ['student_subject.student_id','student_subject.subject_code','tma_medium_code','tma_evaluation_status','tma_allocation_status'],
           'subjectCode' => $params['subjectCode'],
           'tmaMediumCode' => $params['mediumCode'],
           'joinWithStudent' => 'innerJoin',
           //'joinWithStudentSubjectTmaLog' => 'innerJoin',
           //'studyCenterId' => $params['studyCentreId'],
           //'blockCodeTmaLog' => $blockData['blockCode'],
           //'academicYearCode' => $blockData['academicYearCode'],
           'tmaUploadDateGreaterThanAndEqual' => $blockData['tmaStartDate'],
           'inTmaReceived' => [StudentSubject::TMA_UPLOADED_ONLINE, StudentSubject::TMA_UPLOADED_ONLINE_WITH_LATE_FEE],
           
        ];
        if(isset($params['allocationValue']) && !empty($params['allocationValue'])){
            if($params['allocationValue'] == 'unAlloc'){
                //get data for unallocated tma
                $queryParams['inTmaEvaluated'] = [StudentSubject::IS_TMA_EVALUATED_NO, null];
                $queryParams['inTmaAllocated'] = [StudentSubject::IS_TMA_ALLOCATED_NO, null];

            }else if($params['allocationValue'] == 'AllocUnEval'){
                //get data for allocated but un-evaluated tma
                $queryParams['inTmaEvaluated'] = [StudentSubject::IS_TMA_EVALUATED_NO, null];
                $queryParams['isTmaAllocated'] = StudentSubject::IS_TMA_ALLOCATED_YES;
            }else{
                //get data for both unallocated and for allocated but un-evaluated
                $queryParams['inTmaEvaluated'] = [StudentSubject::IS_TMA_EVALUATED_NO, null];
            }
        }
        $studentSubjects = array();
        //get data for ai level
        if(isset($params['studyCentreId']) && !empty($params['studyCentreId'])){
            $queryParams['studyCenterId'] =  $params['studyCentreId'];
            $studentSubjects = \common\models\StudentSubject::findByStudyCenterId($params['studyCentreId'], $queryParams);
        }
        //get data for Rc level
        if(isset($params['regionalCode']) && !empty($params['regionalCode'])){
            $queryParams['regionalCode'] =  $params['regionalCode'];
            $studentSubjects = \common\models\StudentSubject::findByRegionalCode($params['regionalCode'], $queryParams);
        }
        //get data for for subject and medium level
        if((!isset($params['regionalCode']) && empty($params['regionalCode'])) && (!isset($params['studyCentreId']) && empty($params['studyCentreId']))){
            $studentSubjects = \common\models\StudentSubject::findBySubjectCode($params['subjectCode'], $queryParams);
        }
       
        return $studentSubjects;
    }
    
    /**
     * Get Subject Experts Data for Reallocation process
     * Both at RC Level & AI Level
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionGetSubjectExpertData()
    {
        $postParams = Yii::$app->request->post();
        if (empty($postParams['regionalCode']) && empty($postParams['studyCentreId'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        }
        
        if (empty($postParams['mediumCode']) || empty($postParams['subjectCode'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        }

        if(isset($postParams['regionalCode']) && !empty($postParams['regionalCode'])){
             $params['regionalCode'] = $postParams['regionalCode'];
        }
       
        if(isset($postParams['studyCentreId']) && !empty($postParams['studyCentreId'])){
            $params['studyCentreId'] = $postParams['studyCentreId'];
        }
        
        $params['joinWithSubjectExpert'] = 'innerJoin';
        $params['subjectCode'] = $postParams['subjectCode'];
        $params['mediumCode'] = $postParams['mediumCode'];
        $params['selectCols'] = [
            new \yii\db\Expression('DISTINCT subject_expert_detail.subject_expert_id as subject_expert_id'), 
            'subject_expert_detail.id',
            'subject_expert.name', 
            'subject_expert.application_no', 
            'subject_expert.study_center_id'
        ];

        $params['resultCount'] = 'all';
        $subjectExperts = \common\models\SubjectExpertDetail::findByKeys($params);
        if ($subjectExperts == null) {
            throw new \components\exceptions\AppException("Oops! No subject experts found.");
        }
        $records = [];
        if (!empty($subjectExperts)) {
            
            foreach ($subjectExperts as $subjectExpert) {
                $studyCentreName = !empty(\common\models\StudyCenter::getName($subjectExpert['study_center_id'])) ? \common\models\StudyCenter::getName($subjectExpert['study_center_id']) : '-';
                $studyCentreCode = !empty(\common\models\StudyCenter::getCode($subjectExpert['study_center_id'])) ? \common\models\StudyCenter::getCode($subjectExpert['study_center_id']) : '-';
                $records[$subjectExpert['id'].'-'.$subjectExpert['subject_expert_id']] = $subjectExpert['name'] . ' - ' . $subjectExpert['application_no'] . " - (" . $studyCentreCode . " - " .$studyCentreName. ")";
            }
        }
        $template = $this->renderPartial('/common/location/_dropdown', [
            'dropdownArr' => $records,
        ]);

        return \components\Helper::outputJsonResponse(['success' => 1, 'template' => $template]);
    }

    public function actionAllocatedAndUnEvaluatedTma()
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_ALLOCATED_AND_UNEVALUATED_TMA)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);

        $regionalCode = null;
        $studyCenterId = null;
        
        if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole()) {
            if ($userConnectionModel == NULL || empty($userConnectionModel['regional_code'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }

            $regionalCode = $userConnectionModel['regional_code'];
            
        }

        if (Yii::$app->user->hasStudyCenterRole()) {
            if ($userConnectionModel == NULL || empty($userConnectionModel['study_center_id'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }
    
            $centerId = $userConnectionModel['study_center_id'];
            $studyCenterModel = \common\models\StudyCenter::findById($centerId);
            //print_r($studyCenterModel);die;
            $studyCenterId = $centerId;
            $regionalCode = $studyCenterModel['regional_center_code'];
        }
        
        $searchModel = new \common\models\search\AllocatedAndUnEvaluatedSearch;
        $searchModel->RCCode = $regionalCode;
        $searchModel->AiCode = $studyCenterId;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('allocated_and_unevaluated_tma', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'regionalCenterCode' => $regionalCode
        ]);
       
    }

    public function actionExportAllocatedAndUnevaluatedTma() 
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_EXPORT_ALLOCATED_AND_UNEVALUATED_TMA)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasSubAdminRole() && !Yii::$app->user->hasRegionalCenterRole() && !Yii::$app->user->hasVerifierRole() && !Yii::$app->user->hasMakerRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        ini_set("memory_limit", "-1");
        set_time_limit(0);
        
            $model = new \common\models\search\AllocatedAndUnEvaluatedSearch;
            $searchParams = \Yii::$app->request->queryParams;
            
            $studentData = $model->export($searchParams);
            // echo "<pre>";
            // var_dump($studentData);
            // die;

            $filename = "student_allocated_and_unevaluated_tma_export" . time() . '.csv';
            header('Content-type: application/csv');
            header('Content-Disposition: attachment; filename=' . $filename);
            header("Pragma: no-cache");
            header("Expires: 0");
            $fp = fopen('php://output', 'w');
            $headerFields = [
                "S.No",
                "Regional Centre",
                "Study Centre",
                "Enrollment No",
                "Name",
                "Subject",
                "Medium",
                "Allocation Date",
                "No. of Allocated Days",
                "Subject Expert",
            ];

            fputcsv($fp, $headerFields);
            if (!empty($studentData)) {
                foreach ($studentData as $key => $data) {
                    array_unshift($data, $key + 1);
                    fputcsv($fp, $data);
                }
            }
            fclose($fp);
            exit;
    }


    public function actionBulkUnAllocateStudentTma()
    {
        if (!Yii::$app->user->can(AuthItem::BULK_UNALLOCATE_STUDENT_TMA)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $postParams = Yii::$app->request->post();
        
        if (!isset($postParams['students']) || empty($postParams['students'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }

        $messages = [];
        foreach ($postParams['students'] as $data) {
            $studentData = json_decode($data);
            // print_r($data);
            // print_r($studentData);die;
            if(empty($studentData->student_id) || empty($studentData->subject_code)){
                continue;
            }
            $studentId = $studentData->student_id;
            $subjectCode = $studentData->subject_code;

            $studentModel = \common\models\Student::findById($studentId, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
            if ($studentModel == NULL) {
                $messages[] = "Student ID -$studentId doesn't exist.";
                continue;
            }
            $studentSubjectModel = \common\models\StudentSubject::findByStudentId($studentId,[
                'subjectCode' => $subjectCode,
                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
            ]);
            if ($studentSubjectModel == NULL) {
                $messages[] = "Student Id-$studentId Subject Code-$subjectCode doesn't exist.";
                continue;
            }
            $transaction = \Yii::$app->db->beginTransaction();
            try {
                $studentSubjectModel->subject_expert_id = NULL;
                $studentSubjectModel->subject_expert_detail_id = NULL;
                $studentSubjectModel->tma_allocation_status = 0;
                $studentSubjectModel->tma_allocated_date = NULL;
                $studentSubjectModel->modified_by = Yii::$app->user->id;
                $studentSubjectModel->modified_on = time();
                if($studentSubjectModel->save(TRUE, ['subject_expert_id', 'subject_expert_detail_id','tma_allocation_status','tma_allocated_date', 'modified_by', 'modified_on'])){

                    $loggingParams = [
                        'student_id' => $studentId,
                        'status' => \common\models\StudentSubjectTmaLog::TMA_STATUS_UNALLOCATED,
                        'subject_code' =>  $subjectCode,
                        'media_id' => $studentSubjectModel['tma_media_id'],
                        'academic_year_code' => \common\models\AcademicYear::getActiveAcademicYearCode(\common\models\Stream::STREAM_1CODE),
                        //'subject_expert_id' => Yii::$app->user->id,
                        'block_code' => \common\models\Block::getActiveBlock(\common\models\Stream::STREAM_1CODE),
                        
                    ];
                    //print_r($loggingParams);die;
                    (new \common\models\StudentSubjectTmaLog)->saveLog($loggingParams);
                    //\common\models\StudentSubjectTmaLog::saveLog($loggingParams);
                }

                $transaction->commit();
            }
            catch (\Exception $ex) {
                $transaction->rollBack();
                $messages[] = "Student :- $studentModel->name raised error:-" . $ex->getMessage();
                continue;
            } 
        }
        return \components\Helper::outputJsonResponse(['success' => 1, 'failedMessages' => $messages]);
    }

    public function actionAddTmaMarks()
    {
        if (!Yii::$app->user->can(AuthItem::UPDATE_TMA_MARKS_AGNIVEER)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $postParams = Yii::$app->request->post();
        if (!isset($postParams['subjectCode']) || empty($postParams['subjectCode'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }
        if (!isset($postParams['studentGuid']) || empty($postParams['studentGuid'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }
        // if (!isset($postParams['tmaMarks']) || empty($postParams['tmaMarks'])) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        // }
        $tmaMarks = $postParams['tmaMarks'];
        if ($tmaMarks < 0 ) {
            throw new \components\exceptions\AppException(Yii::t('app', 'Tma Marks cannnot be negative'));
        }
        
        $studentGuid = $postParams['studentGuid'];
        $subjectCode = $postParams['subjectCode'];
        
        $params = [
            'resultCount' => ModelCache::RETURN_ONE,
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
            'subjectCode' => $subjectCode
        ];
        $studentModel = \common\models\Student::findByGuid($studentGuid, $params);
         
        $studentSubject = \common\models\StudentSubject::findByStudentId($studentModel->id, $params);
        if(!empty($studentSubject)){
            $studentSubject->tma_marks = !empty($tmaMarks) ? $tmaMarks : NULL;
            $studentSubject->modified_by = Yii::$app->user->id;
            $studentSubject->save();
        }
        return \components\Helper::outputJsonResponse(['success' => 1]);
    }

    public function actionAddTheoryMarks()
    {
        if (!Yii::$app->user->can(AuthItem::UPDATE_THEORY_MARKS_AGNIVEER)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $postParams = Yii::$app->request->post();
        if (!isset($postParams['subjectCode']) || empty($postParams['subjectCode'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }
        if (!isset($postParams['studentGuid']) || empty($postParams['studentGuid'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }
        // if (!isset($postParams['theoryMarks']) || empty($postParams['theoryMarks'])) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        // }
        $theoryMarks = $postParams['theoryMarks'];
        if ($theoryMarks < 0 ) {
            throw new \components\exceptions\AppException(Yii::t('app', 'Theory Marks cannnot be negative'));
        }
        
        $studentGuid = $postParams['studentGuid'];
        $subjectCode = $postParams['subjectCode'];
        
        $params = [
            'resultCount' => ModelCache::RETURN_ONE,
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
            'subjectCode' => $subjectCode
        ];
        $studentModel = \common\models\Student::findByGuid($studentGuid, $params);
         
        $studentSubject = \common\models\StudentSubject::findByStudentId($studentModel->id, $params);
        if(!empty($studentSubject)){
            $studentSubject->theory_marks = !empty($theoryMarks) ? $theoryMarks : NULL;
            $studentSubject->modified_by = Yii::$app->user->id;
            $studentSubject->save();
        }
        return \components\Helper::outputJsonResponse(['success' => 1]);
    }

    public function actionAddPracticalMarks()
    {
        if (!Yii::$app->user->can(AuthItem::UPDATE_PRACTICAL_MARKS_AGNIVEER)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $postParams = Yii::$app->request->post();
        if (!isset($postParams['subjectCode']) || empty($postParams['subjectCode'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }
        if (!isset($postParams['studentGuid']) || empty($postParams['studentGuid'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }
        // if (!isset($postParams['practicalMarks']) || empty($postParams['practicalMarks'])) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        // }
        $practicalMarks = $postParams['practicalMarks'];
        if ($practicalMarks < 0 ) {
            throw new \components\exceptions\AppException(Yii::t('app', 'Practical Marks cannnot be negative'));
        }
        
        $studentGuid = $postParams['studentGuid'];
        $subjectCode = $postParams['subjectCode'];
        
        $params = [
            'resultCount' => ModelCache::RETURN_ONE,
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
            'subjectCode' => $subjectCode
        ];
        $studentModel = \common\models\Student::findByGuid($studentGuid, $params);
         
        $studentSubject = \common\models\StudentSubject::findByStudentId($studentModel->id, $params);
        if(!empty($studentSubject)){
            $studentSubject->practical_marks = !empty($practicalMarks) ? $practicalMarks : NULL;
            $studentSubject->modified_by = Yii::$app->user->id;
            $studentSubject->save();
        }
        return \components\Helper::outputJsonResponse(['success' => 1]);
    }

    public function actionMarkAgniveerAttendance()
    {
        if (!Yii::$app->user->can(AuthItem::MARK_AGNIVEER_ATTENDANCE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $postParams = Yii::$app->request->post();
        if (!isset($postParams['subjectCode']) || empty($postParams['subjectCode'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }
        if (!isset($postParams['studentGuid']) || empty($postParams['studentGuid'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }
        // if (!isset($postParams['attendance']) || empty($postParams['attendance'])) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        // }
        
        $attendance = $postParams['attendance'];
        $studentGuid = $postParams['studentGuid'];
        $subjectCode = $postParams['subjectCode'];
        
        $params = [
            'resultCount' => ModelCache::RETURN_ONE,
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
            'subjectCode' => $subjectCode
        ];

        $studentModel = \common\models\Student::findByGuid($studentGuid, $params);
         
        $studentSubject = \common\models\StudentSubject::findByStudentId($studentModel->id, $params);
        if(!empty($studentSubject)){

            if($attendance == StudentSubject::ABSENT_IN_THEORY){
                $studentSubject->theory_marks = NULL;
            }else if($attendance == StudentSubject::ABSENT_IN_PRACTICAL){
                $studentSubject->practical_marks = NULL;
            }else if($attendance == StudentSubject::ABSENT_IN_BOTH){
                $studentSubject->practical_marks = NULL;
                $studentSubject->theory_marks = NULL;
            }
            $studentSubject->is_appear = $attendance;
            $studentSubject->modified_by = Yii::$app->user->id;
            $studentSubject->save();
        }
        return \components\Helper::outputJsonResponse(['success' => 1]);
    }
}