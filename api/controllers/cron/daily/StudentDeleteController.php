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
        //print_r(unserialize(base64_decode('YToxOntzOjExOiJzdHVkZW50RGF0YSI7YToyOntpOjA7czo1OiI1ODA5NSI7aToxO3M6NToiNTgxNjMiO319')));exit;
        (new Student)->createStudentDeleteJob();

        return "SUCCESS";
    }
}
