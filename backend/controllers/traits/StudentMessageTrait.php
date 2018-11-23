<?php

namespace backend\controllers\traits;

use Yii;
/**
 * Description of StudentMessageTrait
 *
 * @author Pawan Kumar
 */
trait StudentMessageTrait
{

    public function actionSendMessage()
    {
        $postParams = Yii::$app->request->post();
        if (empty($postParams['students']) || empty($postParams['message'])) {
            throw new \components\exceptions\AppException("Sorry student(s) or message can not be empty.");
        }

        //Logging message on database
        $messageId = (new \common\models\MessageLog)->saveMessage([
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
        
        $mobiles = ['9868902084'];

        try {
//            $smsObj = new \components\Sms();
//            $smsObj->type = \components\Sms::API_SMSBUSINESS;
//            $smsObj->send($mobiles, $postParams['message']);
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException("Server Raise Error:" . $ex->getMessage());
        }
        
        return \components\Helper::outputJsonResponse(['success' => 1]);
    }

    public function actionSendEmail()
    {
        
    }

}
