<?php

namespace backend\controllers\ondemand;

use Yii;
use backend\controllers\StudentEserviceController;
/**
 * Description of EserviceCheckerController
 *
 * @author Anshita 
 */
class EserviceCheckerController extends StudentEserviceController
{
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasOnDemandCheckerRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }
    
}
