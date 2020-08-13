<?php

namespace console\controllers;

use common\models\MediaProcess;
use Yii;

/**
 * Description of MediaController
 *
 * @author Pawan Kumar
 */
class MediaController extends \yii\console\Controller
{

    public $mediaId = 583201;

    public function actionIndex()
    {
        (new MediaProcess())->processImages([$this->mediaId]);

    }


}
