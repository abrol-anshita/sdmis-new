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
        //print_r(unserialize(base64_decode('YToxOntzOjExOiJzdHVkZW50RGF0YSI7YTo1OntpOjA7czo1OiI1NTg3NyI7aToxO3M6NToiNTU4OTQiO2k6MjtzOjU6IjU1OTMwIjtpOjM7czo1OiI1NTk0NyI7aTo0O3M6NToiNTU5NTkiO319')));exit;
        (new Student)->createStudentDeleteJob();

        return "SUCCESS";
    }
}
