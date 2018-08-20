<?php

namespace frontend\modules\admin\controllers\ondemand;

use Yii;
use frontend\modules\admin\controllers\common\StudentController;

/**
 * Description of CheckerController
 *
 * @author Pawan Kumar
 */
class CheckerController extends StudentController
{
    protected $onDemand = TRUE;

    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasOnDemandMakerRole() && !Yii::$app->user->hasOnDemandCheckerRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }
        
    public function actionApproved()
    {
        $this->approvedSummary = TRUE;
        return parent::actionIndex();
    }
}
