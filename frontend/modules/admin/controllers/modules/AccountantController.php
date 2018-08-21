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
        if (!Yii::$app->user->hasAccountantRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $this->role = \common\models\Role::ROLE_ACCOUNTANT;
        $this->type = \common\models\Student::PAY_STATUS_PAID;
        return parent::beforeAction($action);
    }

    public function actionUnpaid()
    {
        $this->type = \common\models\Student::PAY_STATUS_UNPAID;
        return parent::actionIndex();
    }
}
