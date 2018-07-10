<?php

namespace frontend\modules\admin\controllers\modules;

use Yii;
use yii\helpers\ArrayHelper;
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
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $this->role = \common\models\Role::ROLE_ACCOUNTANT;
        if ($action->id == 'index') {
            $this->type = Yii::$app->request->get('type', NULL);
            if (!empty($this->type) && !ArrayHelper::isIn($this->type, [\common\models\Student::TYPE_PAID, \common\models\Student::TYPE_UNPAID])) {
                throw new \components\exceptions\AppException('Invalid type');
            }
             
        }
        return parent::beforeAction($action);
    }

}
