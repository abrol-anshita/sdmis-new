<?php

namespace api\controllers\cron\fiftenminute;

use Yii;

/**
 * Description of ResultController
 *
 * @author Pawan Kumar
 */
class ResultController extends \api\controllers\cron\CronController
{
    public function actionIndex()
    {
        $mediaModel = \common\models\Media::findResultFile();
    }
}
