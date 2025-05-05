<?php

namespace api\controllers\cron\hourly;

use Yii;
use common\models\Student;

/**
 * Description of StudentController
 *
 * @author Pawan Kumar
 */
class StudentController extends \api\controllers\cron\CronController
{

    public function actionIndex()
    {
        (new Student)->createStudentRefGeneratorJob();
        // (new \common\models\LogStudentProfile)->syncPmVikasData(); // uncomment if need to check & process hourly 

        return "SUCCESS";
    }

}
