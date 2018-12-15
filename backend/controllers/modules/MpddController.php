<?php

namespace backend\controllers\modules;

use Yii;
use common\models\caching\ModelCache;
use backend\controllers\common\StudentController;

/* Description of MpddController
 *
 * @author Ravi Sikarwar
 */

class MpddController extends StudentController
{
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasMPDDRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        return parent::beforeAction($action);
    }
}
