<?php

namespace backend\controllers;

use Yii;
use common\models\AuthItem;
use common\models\Student;
use common\models\StudentSubject;
use common\models\ExistingStudent;
use common\models\ExistingStudentSubject;
use common\models\ExistingStudentSubjectTmaLog;
use common\models\caching\ModelCache;
use components\Security;

/**
 * Description of ExistingStudentController
 *
 * @author Pawan Kumar
 */
class ExistingStudentController extends AdminController
{
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::EXISTING_STUDENT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        if (!Yii::$app->user->can(AuthItem::EXISTING_STUDENT_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $searchModel = new \common\models\search\ExistingStudentSearch;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
    }

    public function actionView($enrollment)
    {
        if (!Yii::$app->user->can(AuthItem::EXISTING_STUDENT_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = $this->findByModel($enrollment);
        return $this->render('view', [
                    'student' => $model,
        ]);
    }

    public function actionUpdate($enrollment)
    {
        if (!Yii::$app->user->can(AuthItem::EXISTING_STUDENT_EDIT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = $this->findByModel($enrollment, ['resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT]);
        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            if ($model->load($postData) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Existing student updated successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['existing-student/index']));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }

        return $this->render('update', ['model' => $model]);
    }
    
    private function findByModel($enrollment, $params = [])
    {
        $model = \common\models\ExistingStudent::findByEnrollmentNo($enrollment, $params);
        if ($model == NULL) {
            throw new \components\exceptions\AppException("Sorry, You are trying to access student doesn't exists or deleted.");
        }
        
        return $model;
    }
    
    public function actionUploadSecondary()
    {
        
        $model = new \backend\models\MultipleUploadForm();
        if (Yii::$app->request->isPost) {
            $model->imageFiles = \yii\web\UploadedFile::getInstances($model, 'imageFiles');
            if ($model->upload()) {
                // file is uploaded successfully
                return;
            }
        }

        return $this->render('upload', ['model' => $model]);
    }

    public function actionUploadSrSecondary()
    {
        
    }
    
    public function actionTmaList()
    {
        if (!Yii::$app->user->can(AuthItem::EXISTING_STUDENT_TMA_LIST)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $this->_checkTMAEntry();
        $searchModel = new \common\models\search\ExistingStudentTmaSearch();
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('tma_list', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
                    'type' => Student::TMA_PREVIOUS_YEAR
        ]);
    }
    
    private function _checkTMAEntry()
    {
        return $entryOpen = true;
        if (Yii::$app->user->hasStudyCenterRole())
        {       
            $entryOpen = \common\models\BlockDate::getAITMAValidity();
        }
        
        if (Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasRcExaminationRole() || Yii::$app->user->hasAllRcExaminationRole())
        {
             $entryOpen = \common\models\BlockDate::getRCTMAValidity();
        }
        if(!$entryOpen){
            throw new \components\exceptions\AppException(Yii::t('app', 'TMA Marks Entry have been stopped'));
        }
    }
    
    public function actionUpdateTmaMarks()
    {
        if (!Yii::$app->user->can(AuthItem::EXISTING_STUDENT_UPDATE_TMA_MARKS)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        if (!Yii::$app->request->isAjax) {
            throw new \components\exceptions\AppException('Invalid Request.');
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
        $tmaMarks = Security::cryptoAesDecrypt($postParams['tmaMarks'], Yii::$app->params['hashKey']);
        if ($tmaMarks < 0 ) {
            throw new \components\exceptions\AppException(Yii::t('app', 'Marks cannnot be negative'));
        }
        
        $studentId = Security::cryptoAesDecrypt($postParams['studentId'], Yii::$app->params['hashKey']);
        $subjectCode = Security::cryptoAesDecrypt($postParams['subjectCode'], Yii::$app->params['hashKey']);
        
        $params = [
            'resultCount' => ModelCache::RETURN_ONE,
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
            'subjectCode' => $subjectCode
        ];
         
        $studentSubject = ExistingStudentSubject::findByExistingStudentId($studentId, $params);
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
        if (!Yii::$app->user->can(AuthItem::EXISTING_STUDENT_BULK_FREEZE_TMA)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        if (!Yii::$app->user->hasAdminRole()
                && !Yii::$app->user->hasSubAdminRole()
                && !Yii::$app->user->hasStudyCenterRole()
                && !Yii::$app->user->hasRcExaminationRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        }
        
        $this->_checkTMAEntry();
        
        $postParams = Yii::$app->request->post();

        if (!isset($postParams['students']) || empty($postParams['students'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }
        $messages = [];
        foreach($postParams['students'] as $id){
            $params = [
                'resultCount' => ModelCache::RETURN_ONE,
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
            ];
            
            $studentSubject = ExistingStudentSubject::findById($id, $params);
            
            if ($studentSubject == NULL) {
                $messages[] = "Student Subject -$studentId doesn't exist.";
                continue;
            }
            
            $status = StudentSubject::TMA_STATUS_AI_FREEZE;
            
            if(Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasStudyCenterRole()){
                if (empty($studentSubject->tma_marks)) {
                    $messages[] = "Student Subject -$studentSubject->existing_student_id , Subject Code :- $studentSubject->subject_code can't be freezed , marks not provided";
                    continue;
                }
                
                if($studentSubject ->tma_status != StudentSubject::TMA_STATUS_PENDING){
                    $messages[] = "Student Subject -$studentSubject->existing_student_id , Subject Code :- $studentSubject->subject_code can't be freezed ,already freezed";
                    continue;
                }
                
                $status = StudentSubject::TMA_STATUS_AI_FREEZE;
                $tmaMarks = $studentSubject->tma_marks;
            }
            
            if( Yii::$app->user->hasRcExaminationRole()){
                if (empty($studentSubject->tma_revised_marks)) {
                    $messages[] = "Student Id- $studentSubject->existing_student_id, Subject Code :- $studentSubject->subject_code can't be freezed , marks not provided";
                    continue;
                }
                
                if($studentSubject ->tma_status == StudentSubject::TMA_STATUS_RC_FREEZE){
                    $messages[] = "Student Id -$studentSubject->existing_student_id , Subject Code :- $studentSubject->subject_code can't be freezed ,already freezed";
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
                (new ExistingStudentSubjectTmaLog())->saveLog([
                    'existing_student_id' => $studentSubject->existing_student_id,
                    'subject_code' => $studentSubject->subject_code,
                    'status' =>  ExistingStudentSubjectTmaLog::TMA_STATUS_LOCKED,
                    'tma_marks' => $tmaMarks,
                    'role_id' => Yii::$app->user->identity->role_id,
                    'created_by' => Yii::$app->user->id
                ]);
                $transaction->commit();
            }
            catch (\Exception $ex) {
                $transaction->rollBack();
                $messages[] = "Student Id:- $studentSubject->existing_student_id, Subject Code :- $studentSubject->subject_code raised error:-" . $ex->getMessage();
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
        if (!Yii::$app->user->can(AuthItem::EXISTING_STUDENT_EXPORT_TMA)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
       $this->exportTma(Student::TMA_CURRENT_SESSION);
    }
    
    private function exportTma($type)
    {
        if (!Yii::$app->user->hasAdminRole()
                && !Yii::$app->user->hasSubAdminRole()
                && !Yii::$app->user->hasStudyCenterRole()
                && !Yii::$app->user->hasRcExaminationRole()
                && !Yii::$app->user->hasSubAdminRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        }
        
        ini_set('memory_limit', '-1');
        set_time_limit(-1);
        $searchModel = new \common\models\search\ExistingStudentTmaSearch();
        
        $exportData = $searchModel->search(\Yii::$app->request->queryParams, true);
        $headerFields = ['S.No.','Course Code','Enrollment No','Student Name', 'Subject', 'Subject Code', 'Max Marks', 
            'Awarded Marks', 'Revised Marks', 'TMA Status'];
       		
        $delimiter = ",";
        $filename = "existing_student_tma_report_" . time() . ".csv";


        //create a file pointer
        $fileObj = fopen('php://memory', 'w');
	fputcsv($fileObj, $headerFields, $delimiter);
        $i = 0;
        foreach($exportData as $data) {
            $export = [
                'id' => ++$i,
                'course_code' => $data['course_code'] == ExistingStudent::SECONDARY ? 'Secondary' : 'Sr. Secondary',
                'enrollment_no' => $data['enrollment_no'],
                'name' => $data['name'],
                'subject' => $data['subject_name'],
                'subject_code' => $data['subject_code'],
                'tma_max_marks' => $data['tma_max_marks'],
                'tma_marks' => $data['tma_marks'],
                'tma_revised_marks' => $data['tma_revised_marks'],
                'status' => $data['status'],
            ];
            fputcsv($fileObj, $export, $delimiter);
        }
		
        fseek($fileObj, 0);
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '";');

        //output all remaining data on a file pointer
        fpassthru($fileObj);
        exit();
    }
    
    public function actionPrintTma()
    {
        if (!Yii::$app->user->can(AuthItem::EXISTING_STUDENT_PRINT_TMA)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        ini_set('memory_limit', '-1');
        set_time_limit(-1);
        $searchModel = new \common\models\search\ExistingStudentTmaSearch();
        
        $exportData = $searchModel->search(\Yii::$app->request->queryParams, true);
        
        return $this->renderPartial('@common/views/tma/_existing-student-print', [
            'records' => $exportData
        ]);
        
    }
}
