<?php

namespace backend\controllers\ondemand;

use Yii;
use backend\controllers\StudentEserviceController;
/**
 * Description of EserviceMakerController
 *
 * @author Anshita 
 */
class EserviceMakerController extends StudentEserviceController
{
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasOnDemandMakerRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }
    
}
