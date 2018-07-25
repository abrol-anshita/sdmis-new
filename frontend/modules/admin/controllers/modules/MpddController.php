<?php

namespace frontend\modules\admin\controllers\modules;

use Yii;
use common\models\caching\ModelCache;
use frontend\modules\admin\controllers\common\StudentController;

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

        $this->role = \common\models\Role::ROLE_MPDD;
        return parent::beforeAction($action);
    }
}
