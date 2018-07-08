<?php

namespace frontend\modules\admin\controllers\modules;

/**
 * Description of MakerController
 *
 * @author Pawan Kumar
 */
class MakerController extends \frontend\modules\admin\controllers\common\StudentController
{

    protected $role;

    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasMakerUser()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $this->role = \common\models\Role::ROLE_MAKER;
        return parent::beforeAction($action);
    }

}
