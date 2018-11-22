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

        $mobiles = [];
        foreach ($postParams['students'] as $studentId) {
            $model = \common\models\Student::findById($studentId);
            if ($model === null) {
                continue;
            }
            $mobiles[] = $model['mobile_no'];
        }
        
        $mobiles = ['9868902084'];

        $smsObj = new \components\Sms();
        $smsObj->type = \components\Sms::API_SMSBUSINESS;
        $smsObj->send($mobiles, $postParams['message']);
        
        print_r($smsObj);die;
    }

    public function actionSendEmail()
    {
        
    }

}
