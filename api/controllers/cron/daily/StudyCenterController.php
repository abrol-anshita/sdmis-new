<?php

namespace api\controllers\cron\daily;

use common\models\StudyCenter;
use Yii;
/**
 * Description of CronController
 *
 * @author Pawan Kumar
 */
class StudyCenterController extends \api\controllers\cron\CronController
{

    public function actionIndex()
    {
        StudyCenter::sendMonthlyRenewalReminders();  
        // return "SUCCESS";
    }

}
