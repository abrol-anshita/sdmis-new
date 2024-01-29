<?php

namespace api\controllers\cron\daily;

use Yii;

/**
 * Description of ClearLogController
 *
 * @author Amit Handa <insphere.amit@gmail.com>
 */
class ClearLogController extends CronController
{
    public function actionIndex()
    {
        $timeMonthAgo = time() - (60*60*24*30);
        Yii::$app->db->createCommand('Delete from log where log_time < '. $timeMonthAgo)->execute();
        return "SUCCESS";
    }
    
    public function actionOtp()
    {
        $timeMonthAgo = time() - (60*60*24*30);
        Yii::$app->db->createCommand('Delete from otp_logs where created_on < '. $timeMonthAgo)->execute();
        return "SUCCESS";
    }
}
