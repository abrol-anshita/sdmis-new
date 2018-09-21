<?php

namespace frontend\modules\admin\controllers\ondemand;

use Yii;
use frontend\modules\admin\controllers\common\StudentController;

/**
 * Description of MakerController
 *
 * @author Pawan Kumar
 */
class MakerController extends StudentController
{
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasOnDemandMakerRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }
    
    public function actionApproved()
    {
        $this->approved = TRUE;
        return parent::actionIndex();
    }
    
    public function actionTOC()
    {
        return parent::actionTOC();
    }
}
