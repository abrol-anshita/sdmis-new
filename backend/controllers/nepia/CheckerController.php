<?php

namespace backend\controllers\nepia;

use Yii;
use backend\controllers\common\StudentController;

/**
 * Description of CheckerController
 *
 * @author Nitish Mallick
 */
class CheckerController extends StudentController
{
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasNepiaMakerRole() && !Yii::$app->user->hasNepiaCheckerRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }
        
    public function actionApproved()
    {
        $this->approved = TRUE;
        return parent::actionIndex();
    }
}
