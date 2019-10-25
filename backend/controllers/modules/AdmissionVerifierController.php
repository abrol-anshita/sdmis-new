<?php

namespace backend\controllers\modules;

use Yii;
use backend\controllers\common\StudentController;

/**
 * Description of AdmissionVerifier
 *
 * @author Nitish
 */
class AdmissionVerifierController extends StudentController
{
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasAdmissionVerifierRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        $this->layout = 'new-main';
        $this->verifierId = Yii::$app->user->id;
        
        return parent::beforeAction($action);
    }
    
    public function actionApproved()
    {
        $this->approved = TRUE;
        return parent::actionIndex();
    }
}
