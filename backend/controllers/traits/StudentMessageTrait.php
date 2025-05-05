<?php

namespace backend\controllers\traits;

use common\models\MessageTemplate;
use Yii;
use common\models\AuthItem;
use \common\models\caching\ModelCache;

/**
 * Description of StudentMessageTrait
 *
 * @author Pawan Kumar
 */
trait StudentMessageTrait
{

    public function actionSendMessage()
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_SEND_MESSAGE)) {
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
        $studentsData = \common\models\Student::findById($postParams['students'], [
            'selectCols' => ['id','mobile_no'],
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
        ]);

        foreach ($studentsData as $student) {
            $mobiles[] = $student['mobile_no'];
            $studentId = $student['id'];

            (new \common\models\StudentConnection)->saveConnection([
                'message_log_id' => $messageId,
                'student_id' => $studentId
            ]);
        }

        $messageTemplate = MessageTemplate::findByType(MessageTemplate::TEMPLATE_SMS, ['service' => MessageTemplate::STUDENT_SUMMARY_BULK]);
        if ($messageTemplate == NULL) {
            throw new \components\exceptions\AppException("Sorry Message template not found.");
        }

        $template = $messageTemplate['template'];
        $templateId = $messageTemplate['template_id'];

        $message = str_replace('{{var}}', $postParams['message'], $template);

        try {
            \Yii::$app->sms->sendMessage($mobiles, $templateId, ['message' => $message]);
        } catch (\Exception $ex) {
            throw new \components\exceptions\AppException("Server Raise Error:" . $ex->getMessage());
        }

        return \components\Helper::outputJsonResponse(['success' => 1]);
    }

    public function actionSendEmail()
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_SEND_EMAIL)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $postParams = Yii::$app->request->post();
        if (empty($postParams['students'])) {
            throw new \components\exceptions\AppException("Sorry student(s) can not be empty.");
        }

        if (empty($postParams['subject']) || empty($postParams['message'])) {
            throw new \components\exceptions\AppException("Sorry Email subject or message can not be empty.");
        }

        //Logging message on database
        $messageLogModel = (new \common\models\MessageLog)->saveMessage([
            'type' => \common\models\MessageLog::TYPE_EMAIL,
            'subject' => $postParams['subject'],
            'message' => $postParams['message'],
            'created_by' => Yii::$app->user->id
        ]);
        $messageId = $messageLogModel->id;
        $messageLogModel = yii\helpers\ArrayHelper::toArray($messageLogModel);
        
        $studentsData = \common\models\Student::findById($postParams['students'], [
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        try {
            foreach ($studentsData as $studentModel) {
                $studentId = $studentModel->id;
                (new \common\models\StudentConnection)->saveConnection([
                    'message_log_id' => $messageId,
                    'student_id' => $studentId
                ]);

                //Send Email To Students
                Yii::$app->email->setStudentModel($studentModel); // sending student model object as already fetched 
                Yii::$app->email->setMessageLogModel($messageLogModel); // sending Message Log Model as already fetched 
                Yii::$app->email->sendStudentEmail($studentId, $messageId);
            }
        } catch (\Exception $ex) {
            throw new \components\exceptions\AppException("Server Raise Error:" . $ex->getMessage());
        }

        return \components\Helper::outputJsonResponse(['success' => 1]);
    }
}
