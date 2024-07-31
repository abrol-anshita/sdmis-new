<?php

namespace backend\controllers;

use common\models\Student;
use Yii;
use common\models\caching\ModelCache;
use common\models\MessageTemplate;
use common\models\Permission;
use common\models\StudentResultCorrection;
use common\models\StudentResultCorrectionDocument;
use yii\web\UploadedFile;
use yii\helpers\ArrayHelper;
use common\models\AuthItem;
use components\Security;

/**
 * Description of StudentResultCorrectionController
 *
 * @author Gaurvi Jain
 */
class StudentResultCorrectionController extends AdminController
{
   
    protected $regionalCode = NULL;
    protected $mappedCode = NULL;

    public function beforeAction($action)
    {
        
        // if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasRegionalCenterRole() && !Yii::$app->user->hasRCellStaffRole()
        // && !Yii::$app->user->hasDdEvaluationRole() && !Yii::$app->user->hasSpotEvaluationCentreRole() && !Yii::$app->user->hasResultCorrectionVeRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }

        if (!Yii::$app->user->hasModulePermission(AuthItem::STUDENT_RESULT_CORRECTION)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        if (Yii::$app->user->hasRegionalCenterRole() ||  Yii::$app->user->hasSpotEvaluationCentreRole() || Yii::$app->user->hasResultCorrectionVeRole()) {
            $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
            if ($userConnectionModel == NULL || empty($userConnectionModel['regional_code'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }
            $this->regionalCode = $userConnectionModel['regional_code'];
            $this->mappedCode = $this->regionalCode;
        }
        

        return parent::beforeAction($action);
    }
    

    public function actionIndex()
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_RESULT_CORRECTION_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $searchModel = new \common\models\search\StudentResultCorrectionSearch();
        $searchParams = \Yii::$app->request->queryParams;
        $searchModel->regional_code = $this->regionalCode;
        $searchModel->mapped_code = $this->mappedCode;
        if (isset($searchParams['StudentResultCorrectionSearch'])) {
            if (!empty($this->regionalCode)) {
                $searchParams['StudentResultCorrectionSearch']['regional_code'] = $this->regionalCode;
            }
            if (!empty($this->mappedCode)) {
                $searchParams['StudentResultCorrectionSearch']['mapped_code'] = $this->mappedCode;
            }
        }
        $dataProvider = $searchModel->search($searchParams);
        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
                    'actionUrl' => 'student-result-correction/view',
                    'printUrl' => 'student-result-correction/print-form'
        ]);
    }

    /**
     * 
     * @param type $guid
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionStatus($guid)
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_RESULT_CORRECTION_EDIT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        try {
            $model = StudentResultCorrection::findByGuid($guid, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            if ($model === NULL) {
                throw new \components\exceptions\AppException("Invalid details!");
            }
            
            $status = ($model->is_active == ModelCache::IS_ACTIVE_YES) ? ModelCache::IS_ACTIVE_NO : ModelCache::IS_ACTIVE_YES;
            $model->is_active = $status;
            $model->save(TRUE, ['is_active']);

            return \components\Helper::outputJsonResponse(['success' => 1, 'status' => $status]);
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    /**
     * 
     * @param type $guid
     * @return type
     * @throws \components\exceptions\AppException
     */
    private function findByModel($guid)
    {
        $model = StudentResultCorrection::findByGuid($guid, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if ($model === NULL) {
            throw new \components\exceptions\AppException("Invalid Record!");
        }
        return $model;
    }

    /**
     * 
     * @return type
     * @throws \components\exceptions\AppException
     * 
     */
    public function actionSendMessage()
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_RESULT_CORRECTION_SEND_MESSAGE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $postParams = Yii::$app->request->post();
        if (empty($postParams['students']) || empty($postParams['message'])) {
            throw new \components\exceptions\AppException("Sorry student(s) or message can not be empty.");
        }

        //Logging message on database
        $messageId = (new \common\models\MessageLog)->saveMessage([
            'type' => \common\models\MessageLog::TYPE_MESSAGE,
            'message' => $postParams['message'],
            'created_by' => Yii::$app->user->id
        ]);

        $mobiles = [];
        foreach ($postParams['students'] as $student) {
            $temp = json_decode($student);
             
            $model = StudentResultCorrection::findById($temp, [
                        'resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
            if ($model === null) {
                continue;
            }

            $mobiles[] = $model->student->mobile_no;
            
            (new \common\models\StudentConnection)->saveConnection([
                'message_log_id' => $messageId,
                'student_id' => $model->student_id
            ]);
        }

        $messageTemplate = MessageTemplate::findByType(MessageTemplate::TEMPLATE_SMS, ['service' => MessageTemplate::STUDENT_SUMMARY_BULK]);
        if($messageTemplate == NULL) {
            throw new \components\exceptions\AppException("Sorry Message template not found.");
        }

        $template = $messageTemplate['template'];
        $templateId = $messageTemplate['template_id'];
        
        $message = str_replace('{{var}}', $postParams['message'], $template);
        try {
            \Yii::$app->sms->sendMessage($mobiles, $templateId ,['message' => $message]);
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException("Server Raise Error:" . $ex->getMessage());
        }

        return \components\Helper::outputJsonResponse(['success' => 1]);
    }
   
    /**
     * 
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionCallStudent()
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_RESULT_CORRECTION_CALL_STUDENT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        if (!Yii::$app->request->isAjax) {
            throw new \components\exceptions\AppException('Invalid Request.');
        }
        
        $encguid = Yii::$app->request->post('guid');
        $guid = Security::cryptoAesDecrypt($encguid, Yii::$app->params['hashKey']);
        if (empty($guid)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        }

        $model = $this->findByModel($guid);
        
        $studentModel= \common\models\Student::findById($model->student_id);
        $params['call_to'] = $studentModel['mobile_no'];
        if(empty(\Yii::$app->user->identity->mobile) || \Yii::$app->user->identity->mobile == ''){
            throw new \components\exceptions\AppException('Update Calling No');
        }
      
        $params['calling_no'] = \Yii::$app->user->identity->mobile;     
        $c2ccall = \components\C2CCall::getInstance();
        $c2ccall->callUser($params);
        
        return \components\Helper::outputJsonResponse(['success' => 1]);
     }
   
     /**
      * 
      * @return type
      * @throws \components\exceptions\AppException
      */
    public function actionSendEmail()
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_RESULT_CORRECTION_SEND_EMAIL)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $postParams = Yii::$app->request->post();
        
        if (empty($postParams['students'])) {
            throw new \components\exceptions\AppException("Sorry student(s) cannot be empty.");
        }

        if (empty($postParams['subject']) || empty($postParams['message'])) {
            throw new \components\exceptions\AppException("Sorry Email subject or message cannot be empty.");
        }

        //Logging message on database
        $messageId = (new \common\models\MessageLog)->saveMessage([
            'type' => \common\models\MessageLog::TYPE_EMAIL,
            'subject' => $postParams['subject'],
            'message' => $postParams['message'],
            'created_by' => Yii::$app->user->id
        ]);

        try {

            foreach ($postParams['students'] as $student) {
                $temp = json_decode($student);
                
                $model = StudentResultCorrection::findById($temp, [
                            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
                
                if ($model === null) {
                    continue;
                }

                (new \common\models\StudentConnection)->saveConnection([
                    'message_log_id' => $messageId,
                    'student_id' => $model->student_id
                ]);
              
                //Send Email To Students
                Yii::$app->email->sendStudentEmail($model->student_id, $messageId);
            }
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException("Server Raise Error:" . $ex->getMessage());
        }

        return \components\Helper::outputJsonResponse(['success' => 1]);
    }
   
    /**
     * 
     * @param type $guid
     * @return type
     */
    public function actionView($guid)
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_RESULT_CORRECTION_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = $this->findByModel($guid);
        $actionUrl = "student/view-details";
        $historyUrl = 'history'; 
        $verificationDocuments = StudentResultCorrectionDocument::getDocuments($model->id, ['category' => StudentResultCorrectionDocument::CATEGORY_VERIFY]);
        $finalDocuments = StudentResultCorrectionDocument::getDocuments($model->id, ['category' => StudentResultCorrectionDocument::CATEGORY_FINAL_COMMENTS]);
        return $this->render('view', [
                    'model' => $model,
                    'verificationDocuments' => $verificationDocuments,
                    'finalDocuments' => $finalDocuments,
                    'historyUrl' => $historyUrl,
                    'actionUrl' => $actionUrl,
        ]);
    }
    
    /**
     * 
     * @param type $guid
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionVerifyStudentResultCorrection($guid)
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_RESULT_CORRECTION_VERIFY)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $title = "Verify Student Result Correction Request";
        
        $model = new \backend\models\VerifyStudentResultCorrectionForm;
        $studentResultCorrection = StudentResultCorrection::findByGuid($guid, [
                            'selectCols' => ['student_result_correction.*', 'result_correction.assessment_type', 'result_correction.is_forward'],
                            'joinResultCorrection' => true,
                            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
                            ]);
        
        if(empty($studentResultCorrection)){
            throw new \components\exceptions\AppException("Invalid Request.");
        }
       //$resultCorrectionModel = \common\models\ResultCorrection::findById($studentResultCorrection->result_correction_id);
        
        if(Yii::$app->user->hasResultCorrectionVeRole() && $studentResultCorrection->is_forward == \common\models\ResultCorrection::IS_FORWARD_YES){
            throw new \components\exceptions\AppException("You are not allowed to verify the request");
        }
        
       
        
//        if(!empty($studentResultCorrection->id)){
//         $model->loadUploads($guid);
//         $data = \common\models\StudentResultCorrectionDocument::getDocuments($studentResultCorrection->id);
//         $documents = \yii\helpers\ArrayHelper::map($data, 'type', 'cdn_path');
//         $documentComments = \common\models\StudentResultCorrectionDocument::getDocumentComment($studentResultCorrection->id);
//        }
         
        
        if($studentResultCorrection->status == StudentResultCorrection::STATUS_VERIFIED){
             throw new \components\exceptions\AppException("This request is already verified");
        }
        if (Yii::$app->request->isPost && $model->load(Yii::$app->request->post()) && $model->validate()) {
         
            $postParams = Yii::$app->request->post();
            $model->load(Yii::$app->request->post());
            $model->supporting_document =   UploadedFile::getInstance($model, 'supporting_document');
            $model->supporting_document_2 = UploadedFile::getInstance($model, 'supporting_document_2');
            $model->supporting_document_3 = UploadedFile::getInstance($model, 'supporting_document_3');
            $model->supporting_document_4 = UploadedFile::getInstance($model, 'supporting_document_4');
            
            if ($model->validate()) {
                $media_id = $model->uploadFile($model->supporting_document);
                if($media_id > 0){
                  $docs[] = $media_id;    
                }
                $document2 = $model->uploadFile($model->supporting_document_2);
                if ($document2){
                   $docs[] = $document2; 
                }
                $document3 = $model->uploadFile($model->supporting_document_3);
                if ($document3){
                   $docs[] = $document3; 
                }
                $document4 = $model->uploadFile($model->supporting_document_4);
                if ($document4){
                   $docs[] = $document4; 
                }
               
                $transaction = \Yii::$app->db->beginTransaction();

                try {
                    $resultCorrectionId = $studentResultCorrection->id;
                    if(Yii::$app->user->hasSpotEvaluationCentreRole()){
                        $studentResultCorrection->status = StudentResultCorrection::STATUS_VERIFIED_BY_SE;
                    }else{
                        $studentResultCorrection->status = StudentResultCorrection::STATUS_VERIFIED;
                    }
                    $category = \common\models\StudentResultCorrectionDocument::CATEGORY_VERIFY;
                    $studentResultCorrection->comments = $postParams['VerifyStudentResultCorrectionForm']['comments'];
                    $model->saveDocuments($resultCorrectionId, $docs, $category);
                    if ($studentResultCorrection->save(TRUE, ['status','comments'])) {
                        (new \common\models\LogStudentResultCorrection)->saveLog([
                            'student_result_correction_id' => $resultCorrectionId,
                            'application_status' => $studentResultCorrection->status,
                            'comments' => $postParams['VerifyStudentResultCorrectionForm']['comments'],
                            'user_by' => Yii::$app->user->id
                        ]);
                    }
                     $transaction->commit();
                     $this->setSuccessMessage('Record Verified successfully');
                     return $this->redirect(\yii\helpers\Url::toRoute(['view', 'guid' => $guid]));
                }
                catch (\Exception $ex) {
                    $transaction->rollBack();
                    throw new \components\exceptions\AppException($ex->getMessage());
                }

            }
        }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
            return $this->render('verify-student-result-correction', [
                    'model' => $model,
                    'title' => $title,
                  //  'documents' => $documents
        ]);   
    }  
    
    /**
     * 
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionAssignToUser()
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_RESULT_CORRECTION_ASSIGN_TO_USER)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        if (!Yii::$app->request->isAjax) {
            throw new \components\exceptions\AppException('Invalid Request.');
        }
        $postParams = Yii::$app->request->post();
        if(empty($postParams['userid'])){
            throw new \components\exceptions\AppException("Invalid User or No User selected");
        }
        
        $assigned_user_id  = Security::cryptoAesDecrypt($postParams['userid'], Yii::$app->params['hashKey']);
        $requestGuid = $postParams['requestGuid'];
        $guid = Security::cryptoAesDecrypt($postParams['requestGuid'], Yii::$app->params['hashKey']);
        

        $model = $this->findByModel($guid);
        if(empty($model)){
            throw new \components\exceptions\AppException("Invalid Request.");
        }
        if($model->status == StudentResultCorrection::STATUS_ASSIGNED){
             throw new \components\exceptions\AppException("This request is already assigned to user ");
        }
        $status = StudentResultCorrection::STATUS_ASSIGNED;
        $comments = Security::cryptoAesDecrypt($postParams['comments'], Yii::$app->params['hashKey']);
       
       
        $model->status = $status;
        $model->comments = $comments;
        $model->assigned_user_id = $assigned_user_id; 
       
         if ($model->save()) {
             $resultCorrectionId = $model->id;
             (new \common\models\LogStudentResultCorrection)->saveLog([
                            'student_result_correction_id' => $resultCorrectionId,
                            'application_status' => $model->status,
                            'comments' => $model->comments,
                            'user_by' => Yii::$app->user->id
                        ]);
                return \components\Helper::outputJsonResponse(['success' => 1]);
            }
    }

    public function actionBulkAssignToUser()
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::STUDENT_RESULT_CORRECTION_BULK_ASSIGN_TO_USER)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $postParams = Yii::$app->request->post();
    
        if (!isset($postParams['students']) || empty($postParams['students'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }
        
        if(empty($postParams['userid'])){
            throw new \components\exceptions\AppException("Invalid User or No User selected");
        }
        
        $transaction = \Yii::$app->db->beginTransaction();
        $messages = [];
        foreach ($postParams['students'] as $recordID) {

            $studentResultCorrectionModel = StudentResultCorrection::findById($recordID,[
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            if ($studentResultCorrectionModel == NULL) {
                $messages[] = "REQUEST ID -$studentResultCorrectionModel->request_id doesn't exist.";
                continue;
            }

            if (!((Yii::$app->user->hasDdEvaluationRole()) || (Yii::$app->user->hasAdminRole()))
            ) {
                $messages[] = "REQUEST ID :- $studentResultCorrectionModel->request_id cannot be assigned due to invalid access.";
                continue;
            }
            
            if ($studentResultCorrectionModel->status == StudentResultCorrection::STATUS_ASSIGNED) {
                $messages[] = "REQUEST ID :- $studentResultCorrectionModel->request_id is already assigned to user.";
                continue;
            } 
            
            if ($studentResultCorrectionModel->status == StudentResultCorrection::STATUS_CLOSED) {
                $messages[] = "REQUEST ID :- $studentResultCorrectionModel->request_id is already closed";
                continue;
            } 

            if (!($studentResultCorrectionModel->status == StudentResultCorrection::STATUS_VERIFIED_BY_SE) && !($studentResultCorrectionModel->status == StudentResultCorrection::STATUS_VERIFIED))
            {
                $messages[] = "REQUEST ID :- $studentResultCorrectionModel->request_id cannot be assigned as it is not in verified state";
                continue;
            }

            
            try {
                $studentResultCorrectionModel->status = StudentResultCorrection::STATUS_ASSIGNED;
                $studentResultCorrectionModel->comments = $postParams['comments'];
                $studentResultCorrectionModel->assigned_user_id = $postParams['userid']; 
       
                if ($studentResultCorrectionModel->save()) {
                    (new \common\models\LogStudentResultCorrection)->saveLog([
                        'student_result_correction_id' =>  $studentResultCorrectionModel->id,
                        'application_status' => $studentResultCorrectionModel->status,
                        'comments' => $studentResultCorrectionModel->comments,
                        'user_by' => Yii::$app->user->id
                    ]);
                }
            }
            catch (\Exception $ex) {
                $transaction->rollBack();
                $messages[] = "REQUEST ID :- $studentResultCorrectionModel->request_id raised error:-" . $ex->getMessage();
                continue;
            } 
            
            
        }  
        $transaction->commit(); 
        return \components\Helper::outputJsonResponse(['success' => 1, 'failedMessages' => $messages]);
    }
    
    /**
     * 
     * @param type $guid
     * @return type
     */
    public function actionPrintForm($guid)
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::STUDENT_RESULT_CORRECTION_PRINT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $paymentDetails = \common\models\StudentResultCorrection::getTransactionDetails($guid);
        $studentresultcorrectionmodel = StudentResultCorrection::findByGuid($guid);
        
        $studentmodel = \common\models\Student::findById($studentresultcorrectionmodel['student_id']);
        return $this->renderPartial('print-receipt', ['paymentDetails' => $paymentDetails, 'studentModel' => $studentmodel]);
    }
    
    public function actionHistory($guid)
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::STUDENT_RESULT_CORRECTION_HISTORY)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $params['selectCols'] = array('id', 'enrollment_no', 'reference_no', 'name', 'course_code', 'block_code', 'academic_year_code', 'stream_code', 'regional_code', 'pay_status');
        $studentModel = \common\models\Student::findByGuid($guid, $params);
        $searchModel = new \common\models\search\StudentResultCorrectionSearch();
        $searchModel->student_id = $studentModel['id'];
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
        return $this->render('history', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
                    'actionUrl' => 'view',
                    'studentModel' => $studentModel
        ]);
    }
    
    /**
     * 
     * @param type $guid
     * @return type
     */
    public function actionLogStudentResultCorrection($guid)
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::LOG_STUDENT_RESULT_CORRECTION)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = $this->findByModel($guid);
        $searchModel = new \common\models\search\LogStudentResultCorrectionSearch;
        $searchModel->student_result_correction_id = $model->id;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('log-student-result-correction', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
    }
    
    /**
     * 
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionRejectRequest()
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::STUDENT_RESULT_CORRECTION_REJECT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        if (!Yii::$app->request->isAjax) {
            throw new \components\exceptions\AppException('Invalid Request.');
        }
        $postParams = Yii::$app->request->post();
        if (empty($postParams['requestGuid'])) {
            throw new \components\exceptions\AppException("Oops! You trying to update request doesn't exist.");
        }
        
        if (empty($postParams['reason'])) {
            throw new \components\exceptions\AppException("Result Correction reject request reason cannot be empty.");
        }
        $guid = Security::cryptoAesDecrypt($postParams['requestGuid'], Yii::$app->params['hashKey']);
        $model = $this->findByModel($guid);
        if ($model->status == StudentResultCorrection::STATUS_REJECTED) {
            throw new \components\exceptions\AppException('Oops! This Request has been already rejected.');
        }
        
        if ($model->status == StudentResultCorrection::STATUS_CLOSED) {
            throw new \components\exceptions\AppException('Oops! This Request has been already approved. so you can not reject this request.');
        }
        
        if(Yii::$app->user->hasDdEvaluationRole() && $model->status ==StudentResultCorrection::STATUS_ASSIGNED){
             throw new \components\exceptions\AppException('Oops! You can not reject this request.');
         } 
         
        $transaction = \Yii::$app->db->beginTransaction();
        try {
        $model->status = StudentResultCorrection::STATUS_REJECTED;           
        $model->comments = $postParams['reason'];
         
       
         if ($model->save()) {
                (new \common\models\LogStudentResultCorrection)->saveLog([
                    'student_result_correction_id' => $model->id,
                    'application_status' => StudentResultCorrection::STATUS_REJECTED,
                    'comments' => Security::cryptoAesDecrypt($postParams['reason'], Yii::$app->params['hashKey']),
                    'user_by' => Yii::$app->user->id
                ]);
                
            }
            $transaction->commit();
        }
        catch (\Exception $ex) {
            $transaction->rollBack();
            throw new \components\exceptions\AppException($ex->getMessage());
        }

        return \components\Helper::outputJsonResponse(['success' => 1]);
        
    }
    
    /**
     * 
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionForwardToSpotEvaluation()
    {        
        if (!Yii::$app->user->hasModulePermission(AuthItem::STUDENT_RESULT_CORRECTION_FORWARD_TO_SPOT_EVALUATION)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        if (!Yii::$app->request->isAjax) {
            throw new \components\exceptions\AppException('Invalid Request.');
        }
        $postParams = Yii::$app->request->post();
        //echo "<pre>";print_r($postParams);exit;
        if ((!isset($postParams['requestGuid']) || empty($postParams['requestGuid']))) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }
        $guid = Security::cryptoAesDecrypt($postParams['requestGuid'], Yii::$app->params['hashKey']);
        $model = $this->findByModel($guid);
        
        if($model->status == StudentResultCorrection::STATUS_FORWARDED){
            throw new \components\exceptions\AppException("Oops! This request is already Forward");
        }
        
        if(empty($this->mappedCode)){
            $regionalCentre = Student::findById($model->student_id,[
                    'joinRegional' =>  'innerJoin',
                    'selectCols' => ['id', 'regional_code','regional.mapped_evaluation_centre']]);
            $this->mappedCode = $regional['mapped_evaluation_centre'];
        }
        
        $transaction = \Yii::$app->db->beginTransaction();
        try { 
            $model->status = StudentResultCorrection::STATUS_FORWARDED;
            $model->mapped_centre_code = $this->mappedCode;
            if ($model->save()) {
                (new \common\models\LogStudentResultCorrection)->saveLog([
                    'student_result_correction_id' => $model->id,
                    'application_status' => StudentResultCorrection::STATUS_FORWARDED,
                    'user_by' => Yii::$app->user->id
                ]);
            }
            $transaction->commit();
        }
        catch (\Exception $ex) {
            $transaction->rollBack();
            throw new \components\exceptions\AppException($ex->getMessage());
        }
        return \components\Helper::outputJsonResponse(['success' => 1]);
    }
    
    /**
     * 
     * @return type
     * @throws \components\exceptions\AppException
     */
//    public function actionFinalComments()
//    {
//        $postParams = Yii::$app->request->post();
//        
//        if (empty($postParams['requestGuid'])) {
//            throw new \components\exceptions\AppException("Oops! You trying to update request doesn't exist.");
//        }
//        
//        if (empty($postParams['comment'])) {
//            throw new \components\exceptions\AppException("Comments cannot be empty.");
//        }
//        
//        $model = $this->findByModel($postParams['requestGuid']);
//        
//        if ($model->status == StudentResultCorrection::STATUS_CLOSED) {
//            throw new \components\exceptions\AppException('Oops! This Request has been already approved');
//        }
//        
//        $transaction = \Yii::$app->db->beginTransaction();
//        try {
//        $model->status = StudentResultCorrection::STATUS_CLOSED;           
//        $model->comments = $postParams['comment'];
//         
//       
//         if ($model->save()) {
//                (new \common\models\LogStudentResultCorrection)->saveLog([
//                    'student_result_correction_id' => $model->id,
//                    'application_status' => StudentResultCorrection::STATUS_CLOSED,
//                    'comments' => $postParams['comment'],
//                    'user_by' => Yii::$app->user->id
//                ]);
//                
//            }
//            $transaction->commit();
//        }
//        catch (\Exception $ex) {
//            $transaction->rollBack();
//            throw new \components\exceptions\AppException($ex->getMessage());
//        }
//
//        return \components\Helper::outputJsonResponse(['success' => 1]);
//    }  
    
    public function actionGiveFinalComments($guid){
        if (!Yii::$app->user->hasModulePermission(AuthItem::STUDENT_RESULT_CORRECTION_FINAL_COMMENTS)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $title = "Give Final Comments";
        $model = new \backend\models\GiveFinalCommentForm();
        
        $studentResultCorrection = StudentResultCorrection::findByGuid($guid, [
                            'selectCols' => ['student_result_correction.*', 'result_correction.assessment_type', 'result_correction.is_forward'],
                            'joinResultCorrection' => true,
                            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
                            ]);
        if ($studentResultCorrection->status == StudentResultCorrection::STATUS_CLOSED) {
            throw new \components\exceptions\AppException('Oops! This Request has been already approved.');
        }
        
//        if(!empty($studentResultCorrection->id)){
//         $model->loadUploads($guid);
//         $data = \common\models\StudentResultCorrectionDocument::getDocuments($studentResultCorrection->id);
//         $documents = \yii\helpers\ArrayHelper::map($data, 'type', 'cdn_path');
//         $documentComments = \common\models\StudentResultCorrectionDocument::getDocumentComment($studentResultCorrection->id);
//        }
        
        if (Yii::$app->request->isPost && $model->load(Yii::$app->request->post()) && $model->validate()) {
         
            $postParams = Yii::$app->request->post();
            
            $model->load(Yii::$app->request->post());
            $model->supporting_document =   UploadedFile::getInstance($model, 'supporting_document');
            $model->supporting_document_2 = UploadedFile::getInstance($model, 'supporting_document_2');
            $model->supporting_document_3 = UploadedFile::getInstance($model, 'supporting_document_3');
            $model->supporting_document_4 = UploadedFile::getInstance($model, 'supporting_document_4');
            
            if ($model->validate()) {
                $media_id = $model->uploadFile($model->supporting_document);
                if($media_id > 0){
                  $docs[] = $media_id;    
                }
                $document2 = $model->uploadFile($model->supporting_document_2);
                if ($document2){
                   $docs[] = $document2; 
                }
                $document3 = $model->uploadFile($model->supporting_document_3);
                if ($document3){
                   $docs[] = $document3; 
                }
                $document4 = $model->uploadFile($model->supporting_document_4);
                if ($document4){
                   $docs[] = $document4; 
                }
              
                $transaction = \Yii::$app->db->beginTransaction();

                try {
                    $resultCorrectionId = $studentResultCorrection->id;                   
                    $category = \common\models\StudentResultCorrectionDocument::CATEGORY_FINAL_COMMENTS;                  
                    $studentResultCorrection->status = StudentResultCorrection::STATUS_CLOSED;
                    $studentResultCorrection->comments = $postParams['GiveFinalCommentForm']['comments'];
                    $model->saveDocuments($resultCorrectionId, $docs, $category);
                    if ($studentResultCorrection->save(TRUE, ['status','comments'])) {
                        (new \common\models\LogStudentResultCorrection)->saveLog([
                            'student_result_correction_id' => $resultCorrectionId,
                            'application_status' => StudentResultCorrection::STATUS_CLOSED,
                            'comments' => $postParams['GiveFinalCommentForm']['comments'],
                            'user_by' => Yii::$app->user->id
                        ]);
                    }
                    $transaction->commit();
                    $this->setSuccessMessage('Request Updates Successfully');
                    return $this->redirect(\yii\helpers\Url::toRoute(['view', 'guid' => $guid]));
                }
                catch (\Exception $ex) {
                    $transaction->rollBack();
                    throw new \components\exceptions\AppException($ex->getMessage());
                }

            }
        }
        return $this->render('give-final-comments', [
                    'model' => $model,
                    'title' => $title
        ]);  
    }
}