<?php

namespace backend\controllers\nepia;

use Yii;
use backend\controllers\common\StudentController;
use common\models\AuthItem;

/**
 * Description of MakerController
 *
 * @author Nitish Mallick
 */
class MakerController extends StudentController
{
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::MODULE_NEPIA_MAKER)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        // if (!Yii::$app->user->hasNepiaMakerRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }
        return parent::beforeAction($action);
    }
    
    public function actionApproved()
    {
        if (!Yii::$app->user->can(AuthItem::NEPIA_MAKER_APPROVED_STUDENTS)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $this->approved = TRUE;
        return parent::actionIndex();
    }
}
