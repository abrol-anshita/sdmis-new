<?php

namespace backend\controllers\modules;

use Yii;
use backend\controllers\common\StudentController;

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

        $this->regionalCode = $userConnectionModel['regional_code'];
        return parent::beforeAction($action);
    }
    
    public function actionApproved()
    {
        $this->approved = TRUE;
        return parent::actionIndex();
    }
    
    public function actionUnpaid()
    {
        $this->unpaid = TRUE;
        return parent::actionIndex();
    }
}
