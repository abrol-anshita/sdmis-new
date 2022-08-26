<?php

namespace frontend\controllers\modules;

use Yii;
use common\models\caching\ModelCache;
use frontend\controllers\AppController;
use yii\helpers\Url;
use components\Helper;

/**
 * Description of OoscRegistrationController
 *
 * @author vikas
 */
class OoscController extends AppController
{
public function actionOosc()
    {
        return $this->render('oosc');
    }
}
