<?php

namespace frontend\modules\admin\controllers\modules;

use Yii;
use frontend\modules\admin\controllers\common\StudentController;

/* Description of MpddController
 *
 * @author Ravi Sikarwar
 */

class MpddController extends StudentController
{

    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasMPDDUser()) {
            throw new \components\exceptions\AppException("Forbidden Access.");
        }

        return parent::beforeAction($action);
    }

}
