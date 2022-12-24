<?php

namespace backend\controllers;

use common\models\Student;
use Yii;
use common\models\caching\ModelCache;
use common\models\MessageTemplate;
use common\models\Permission;
use common\models\StudentResultCorrection;

/**
 * Description of StudentResultCorrectionController
 *
 * @author Gaurvi Jain
 */
class StudentResultCorrectionController extends AdminController
{
     
    public function actionIndex()
    {
        $searchModel = new \common\models\search\StudentResultCorrectionSearch();
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
                    'actionUrl' => 'student-result-correction/view',
                    'printUrl' => 'student-result-correction/print-form'
        ]);
    }

     public function actionStatus($guid)
    {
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

    private function findByModel($guid)
    {
        $model = StudentResultCorrection::findByGuid($guid, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if ($model === NULL) {
            throw new \components\exceptions\AppException("Invalid Stream!");
        }
        return $model;
    }

    public function actionSendMessage()
    {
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
    
     public function actionCallStudent()
    {
        $guid = Yii::$app->request->post('guid');
        if (empty($guid)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        }

        $model = $this->findByModel($guid);
        
        $studentModel= \common\models\Student::findById($model->student_id);
//        echo "<pre>";
//        print_r($studentModel);exit;
        $params['call_to'] = $studentModel['mobile_no'];
        if(empty(\Yii::$app->user->identity->mobile) || \Yii::$app->user->identity->mobile == ''){
            throw new \components\exceptions\AppException('Update Calling No');
        }
      
        $params['calling_no'] = \Yii::$app->user->identity->mobile;     
        $c2ccall = \components\C2CCall::getInstance();
        $c2ccall->callUser($params);
        
        return \components\Helper::outputJsonResponse(['success' => 1]);
     }
     public function actionSendEmail()
    {
        $postParams = Yii::$app->request->post();
        
        if (empty($postParams['students'])) {
            throw new \components\exceptions\AppException("Sorry student(s) can not be empty.");
        }

        if (empty($postParams['subject']) || empty($postParams['message'])) {
            throw new \components\exceptions\AppException("Sorry Email subject or message can not be empty.");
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
    
    public function actionBulkApprove()
    {
        $postParams = Yii::$app->request->post();
        
        if (!Yii::$app->user->hasSubAdminRole() && !Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasStudentEserviceApproverRole()
        ) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        }
        if (!isset($postParams['students']) || empty($postParams['students'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }
        $messages = [];
        foreach ($postParams['students'] as $student) {
            $temp = json_decode($student);
            $model = StudentResultCorrection::findById($temp, [
                        'resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
            

            if ($model->status == StudentResultCorrection::STATUS_VERIFIED) {
                //throw new \components\exceptions\AppException('Oops! This Request has been already approved. so you can not reject this request.');
                $messages[] = "Student Eservice -$model->id , Request Code :- $model->request_id can't be approved , It has  already been approved";
                continue;
            }
            $transaction = \Yii::$app->db->beginTransaction();
            try {

                $model->status = StudentResultCorrection::STATUS_VERIFIED;
                if ($model->save(TRUE, ['status'])) {
                    $data = [
                        //'student_id' => $model->student_id,
                        // 'message' => isset($postParams['comments']) ? $postParams['comments'] : 'Request Confirmed',
                        'message' => 'Request Confirmed',
                        'student_result_correction_id' => $model->id,
                        'type' => \common\models\Notification::TYPE_CONFIRM_RESULT_CORRECTION,
                        'user_created_by' => Yii::$app->user->id
                    ];

                    (new \common\models\Notification)->saveNotification($data);

                    (new \common\models\LogStudentResultCorrection)->saveLog([
                        //'student_id' => $model->student_id,
                        'application_status' => $model->status,
                        'student_result_correction_id' => $model->id,
                        'application_type' => \common\models\Notification::TYPE_CONFIRM_RESULT_CORRECTION,
                        'user_by' => Yii::$app->user->id
                    ]);
                    $this->_postApprovalAction($model);
                    $transaction->commit();
                }
                else {
                    $messages[] = "Request Id :- $model->request_id raised error:-" . $model->errors();
                    continue;
                }
            }
            catch (\Exception $ex) {
                $transaction->rollBack();
                $model->status = StudentResultCorrection::IS_NOT_PROCESS;
                $model->save(TRUE, ['status']);

                (new StudentActivity)->saveLog([
                    //'student_id' => $model->student_id,
                    'application_status' => $model->status,
                    'student_result_correction_id' => $model->id,
                    'application_type' => \common\models\Notification::TYPE_CONFIRM_RESULT_CORRECTION,
                    'comments' => "Request Id :- $model->request_id raised error:-" . $ex->getMessage(),
                    'user_by' => Yii::$app->user->id
                ]);
                $messages[] = "Request Id :- $model->request_id raised error:-" . $ex->getMessage();
                //throw new \components\exceptions\AppException($ex->getMessage());
            }
        }
        return \components\Helper::outputJsonResponse(['success' => 1, 'failedMessages' => $messages]);
    }   

}
