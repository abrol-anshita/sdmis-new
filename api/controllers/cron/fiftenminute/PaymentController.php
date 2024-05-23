<?php

namespace api\controllers\cron\fiftenminute;

use common\models\PgWebhook;
use Yii;

/**
 * Description of PaymentController
 *
 * @author Jasbeer Singh
 */
class PaymentController extends \api\controllers\cron\CronController
{
    public function actionIndex()
    {
        PgWebhook::processWebhook();
        return "success";
    }
}
