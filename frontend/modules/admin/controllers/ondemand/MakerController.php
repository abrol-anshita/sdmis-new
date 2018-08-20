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
    protected $onDemand = TRUE;
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasOnDemandMakerRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $this->type = \common\models\Student::PAY_STATUS_PAID;
        return parent::beforeAction($action);
    }
    
    public function actionApproved()
    {
        $this->approvedSummary = TRUE;
        return parent::actionIndex();
    }
}
