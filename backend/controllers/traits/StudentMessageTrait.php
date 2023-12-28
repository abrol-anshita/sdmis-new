<?php

namespace backend\controllers\traits;

use common\models\MessageTemplate;
use Yii;
use common\models\AuthItem;
/**
 * Description of StudentMessageTrait
 *
 * @author Pawan Kumar
 */
trait StudentMessageTrait
{

    public function actionSendMessage()
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_SEND_MESSAGE_TRAIT)) {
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
        foreach ($postParams['students'] as $studentId) {
            $model = \common\models\Student::findById($studentId);
            if ($model === null) {
                continue;
            }

            $mobiles[] = $model['mobile_no'];

            (new \common\models\StudentConnection)->saveConnection([
                'message_log_id' => $messageId,
                'student_id' => $studentId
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

    public function actionSendEmail()
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_SEND_EMAIL_TRAIT)) {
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
        $messageId = (new \common\models\MessageLog)->saveMessage([
            'type' => \common\models\MessageLog::TYPE_EMAIL,
            'subject' => $postParams['subject'],
            'message' => $postParams['message'],
            'created_by' => Yii::$app->user->id
        ]);

        try {

            foreach ($postParams['students'] as $studentId) {
                $model = \common\models\Student::findById($studentId);
                if ($model === null) {
                    continue;
                }

                (new \common\models\StudentConnection)->saveConnection([
                    'message_log_id' => $messageId,
                    'student_id' => $studentId
                ]);

                //Send Email To Students
                Yii::$app->email->sendStudentEmail($studentId, $messageId);
            }
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException("Server Raise Error:" . $ex->getMessage());
        }

        return \components\Helper::outputJsonResponse(['success' => 1]);
    }

}
