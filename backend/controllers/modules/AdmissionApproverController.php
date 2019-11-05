<?php

namespace backend\controllers\modules;

use Yii;
use backend\controllers\common\StudentController;

/**
 * Description of AdmissionApproverController
 *
 * @author Nitish
 */
class AdmissionApproverController extends StudentController
{
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasAdmissionApproverRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $this->approverId = Yii::$app->user->id;
        
        return parent::beforeAction($action);
    }
    
    public function actionApproved()
    {
        $this->approved = TRUE;
        return parent::actionIndex();
    }
}
