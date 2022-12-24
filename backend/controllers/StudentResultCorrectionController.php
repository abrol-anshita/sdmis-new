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
                    'actionUrl' => 'student-result-correction/view'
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
    public function actionView($guid)
    {
        $model = $this->findByModel($guid);
        $data = \common\models\StudentDocument::getDocuments($model->student_id);
        $studentDocuments = \yii\helpers\ArrayHelper::map($data, 'type', 'cdn_path');
        $actionUrl = "/student/view-details";
        return $this->render('view', [
                    'model' => $model,
                    'studentDocuments' => $studentDocuments,
                    'actionUrl' => $actionUrl
        ]);
    }
    public function actionVerifyResultCorrection()
    {
        $postParams = Yii::$app->request->post();        

        if (!isset($postParams['requestGuid']) || empty($postParams['requestGuid'])) {
            throw new \components\exceptions\AppException("Oops! You trying to update result correction request doesn't exist.");
        }
        $requestGuid = $postParams['requestGuid'];

        $status = StudentResultCorrection::STATUS_VERIFIED;
        if (!Yii::$app->user->hasMakerRole() && !Yii::$app->user->hasOnDemandMakerRole() && !Yii::$app->user->hasSubAdminRole() && !Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasVerifierRole() && !Yii::$app->user->hasOnDemandCheckerRole() && !Yii::$app->user->hasStudentEserviceMakerRole() && !Yii::$app->user->hasStudentEserviceVerifierRole() && !Yii::$app->user->hasStudentEserviceApproverRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        }

        $model = $this->findByModel($postParams['requestGuid']);
        $studentModal= \common\models\Student::findById($model->student_id);
        if($studentModal['is_deleted'] == 1){
            throw new \components\exceptions\AppException('Oops! This student doesn\'t exist.');
        }
        if ($model->status == StudentResultCorrection::STATUS_VERIFIED) {
            throw new \components\exceptions\AppException('Oops! This Request has been already verified. so you can not verify this request.');
        }

        $comments = $postParams['comments'];
        $this->_changeStatus($model, $status, $comments);

        return \components\Helper::outputJsonResponse(['success' => 1]);
    }
    private function _changeStatus($model, $status, $comments)
    {
        $transaction = \Yii::$app->db->beginTransaction();
        try {

            $studentId = $model->student_id;
            $studentModel = \common\models\Student::findById($studentId, [
                        'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            $resultcorrectionModel = \common\models\ResultCorrection::findById($model->result_correction_id);
            $model->status = $status;
            if ($model->save(TRUE, ['status'])) {
                $data = [
                    'student_id' => $model->student_id,
                    'student_result_correction_id' => $model->id,
                    'comments' => $comments,
                    'type' => $type,
                    'user_created_by' => Yii::$app->user->id
                ];
                (new \common\models\Notification)->saveNotification($data);

                (new StudentActivity)->saveLog([
                    'student_id' => $model->student_id,
                    'application_status' => $model->status,
                    'student_eservice_id' => $model->id,
                    'application_type' => StudentActivity::APPLICATION_TYPE_ESERVICE,
                    'user_by' => Yii::$app->user->id
                ]);
            }

            $transaction->commit();
        }
        catch (\Exception $ex) {
            $transaction->rollBack();
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
}