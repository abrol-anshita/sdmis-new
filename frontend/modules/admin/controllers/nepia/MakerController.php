<?php

namespace frontend\modules\admin\controllers\nepia;

use Yii;
use frontend\modules\admin\controllers\common\StudentController;

/**
 * Description of MakerController
 *
 * @author Nitish Mallick
 */
class MakerController extends StudentController
{
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasNepiaMakerRole()) {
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
