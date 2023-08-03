<?php

namespace api\controllers\cron\daily;

use Yii;
use common\models\Transaction;
use common\models\BulkTransaction;
use common\models\Student;

/**
 * Description of StudentDeleteContoller
 *
 * @author Anshita
 */
class StudentDeleteController extends \api\controllers\cron\CronController
{

    public function actionIndex()
    {
       // print_r(unserialize(base64_decode('YToyOntzOjE1OiJ0cmFuc2FjdGlvbkRhdGEiO3M6NDoiMTEyNiI7czoxMDoicGF5bWVudEFwaSI7czo0OiJIREZDIjt9')));exit;
        (new Student)->createStudentDeleteJob();

        return "SUCCESS";
    }
}
