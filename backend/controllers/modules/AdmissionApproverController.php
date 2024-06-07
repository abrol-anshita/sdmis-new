<?php

namespace backend\controllers\modules;

use Yii;
use backend\controllers\common\StudentController;
use common\models\AuthItem;

/**
 * Description of AdmissionApproverController
 *
 * @author Nitish
 */
class AdmissionApproverController extends StudentController
{
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::MODULE_ADMISSION_APPROVER)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        // if (!Yii::$app->user->hasAdmissionApproverRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }
        $this->approverId = Yii::$app->user->id;
        
        return parent::beforeAction($action);
    }
    
    public function actionApproved()
    {
        if (!Yii::$app->user->can(AuthItem::VIEW_ADMISSION_APPROVER_APPROVED_STUDENT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $this->approved = TRUE;
        return parent::actionIndex();
    }
}
