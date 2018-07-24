<?php

namespace frontend\modules\admin\controllers\modules;

use Yii;
/**
 * Description of OnDemandController
 *
 * @author Pawan Kumar
 */
class OnDemandController extends \frontend\modules\admin\controllers\common\StudentController
{
    protected $onDemand = TRUE;
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasOnDemandRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }
}
