<?php

namespace api\controllers\cron\daily;

/**
 * Description of CronController
 *
 * @author Ashish Rawat
 */
class StudentApiDataProcessController extends \api\controllers\cron\CronController
{
    public function actionIndex()
    {
        \common\models\LogStudentProfile::processStudentApiData();  
        return "SUCCESS";
    }
}
