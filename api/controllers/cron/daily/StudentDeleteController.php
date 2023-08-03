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
        (new Student)->createStudentDeleteJob();

        return "SUCCESS";
    }
}
