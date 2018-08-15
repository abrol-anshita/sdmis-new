<?php

namespace frontend\modules\admin\controllers\modules;

use Yii;
use frontend\modules\admin\controllers\common\StudentController;
/**
 * Description of MakerController
 *
 * @author Pawan Kumar
 */
class MakerController extends StudentController
{
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasMakerRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $this->role = \common\models\Role::ROLE_MAKER;
        return parent::beforeAction($action);
    }
}
