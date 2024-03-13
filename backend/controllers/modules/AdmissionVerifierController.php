<?php

namespace backend\controllers\modules;

use Yii;
use backend\controllers\common\StudentController;
use common\models\AuthItem;

/**
 * Description of AdmissionVerifier
 *
 * @author Nitish
 */
class AdmissionVerifierController extends StudentController
{
    public function beforeAction($action)
    {
//        if (!Yii::$app->user->hasAdmissionVerifierRole() && !Yii::$app->user->hasStudyCenterProjectRole()&& !Yii::$app->user->hasModulePermission(AuthItem::MODULE_ADMISSION_VERIFIER)) {
//            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
//        }
        $this->verifierId = Yii::$app->user->id;
        
        return parent::beforeAction($action);
    }
    
    public function actionApproved()
    {
        if (!Yii::$app->user->can(AuthItem::VIEW_ADMISSION_VERIFIER_APPROVED_STUDENT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $this->approved = TRUE;
        return parent::actionIndex();
    }
}
