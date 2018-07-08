<?php

namespace frontend\modules\admin\controllers\modules;

use Yii;

/* Description of MpddController
 *
 * @author Ravi Sikarwar
 */

class MpddController extends \frontend\modules\admin\controllers\AdminController
{

    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasMPDDUser()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $this->role = \common\models\Role::ROLE_MPDD;
        return parent::beforeAction($action);
    }

}
