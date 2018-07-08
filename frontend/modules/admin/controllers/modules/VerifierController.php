<?php

namespace frontend\modules\admin\controllers\modules;

use Yii;
use frontend\modules\admin\controllers\common\StudentController;

/**
 * Description of VerifierController
 *
 * @author Pawan Kumar
 */
class VerifierController extends StudentController
{

    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasVerifierUser()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $this->role = \common\models\Role::ROLE_VERIFIER;
        return parent::beforeAction($action);
    }

}
