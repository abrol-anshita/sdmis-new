<?php

namespace frontend\modules\admin\controllers\modules;

use Yii;
use frontend\modules\admin\controllers\common\StudentController;

/* Description of AccountantController
 *
 * @author Ravi Sikarwar
 */

class AccountantController extends StudentController
{

    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasAccountantUser()) {
            throw new \components\exceptions\AppException("Forbidden Access.");
        }
        return parent::beforeAction($action);
    }

}
