<?php

namespace backend\controllers\nepia;

use Yii;
use backend\controllers\common\StudentController;
use common\models\AuthItem;
/**
 * Description of CheckerController
 *
 * @author Nitish Mallick
 */
class CheckerController extends StudentController
{
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::MODULE_NEPIA_CHECKER)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        // if (!Yii::$app->user->hasNepiaMakerRole() && !Yii::$app->user->hasNepiaCheckerRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }
        return parent::beforeAction($action);
    }
        
    public function actionApproved()
    {
        if (!Yii::$app->user->can(AuthItem::NEPIA_CHECKER_APPROVED_STUDENTS)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $this->approved = TRUE;
        return parent::actionIndex();
    }
}
