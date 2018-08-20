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
        if (!Yii::$app->user->hasVerifierRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
        if ($userConnectionModel == NULL || empty($userConnectionModel['regional_code'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $this->role = \common\models\Role::ROLE_VERIFIER;
        $this->type = \common\models\Student::PAY_STATUS_PAID;
        $this->regionalCode = $userConnectionModel['regional_code'];
        return parent::beforeAction($action);
    }
    
    public function actionApproved()
    {
        $this->approvedSummary = TRUE;
        return parent::actionIndex();
    }
}
