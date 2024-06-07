<?php

namespace backend\controllers\ondemand;

use Yii;
use backend\controllers\common\StudentController;
use common\models\AuthItem;

/**
 * Description of CheckerController
 *
 * @author Pawan Kumar
 */
class CheckerController extends StudentController
{
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::MODULE_ONDEMAND_CHECKER)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        // if (!Yii::$app->user->hasOnDemandMakerRole() && !Yii::$app->user->hasOnDemandCheckerRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }
        return parent::beforeAction($action);
    }
        
    public function actionApproved()
    {
        if (!Yii::$app->user->can(AuthItem::ONDEMAND_CHECKER_APPROVED_STUDENTS)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $this->approved = TRUE;
        return parent::actionIndex();
    }
}
