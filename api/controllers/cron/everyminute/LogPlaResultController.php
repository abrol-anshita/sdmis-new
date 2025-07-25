<?php

namespace api\controllers\cron\everyminute;

use result\models\LogPlaResultApi;

/**
 * Description of PaymentContoller
 *
 * @author Jasbeer Singh
 */
class LogPlaResultController extends \api\controllers\cron\CronController
{

    public function actionIndex()
    {
        exit;
        (new LogPlaResultApi())->processLogPlaResultApi();
        return "SUCCESS";
    }
}
