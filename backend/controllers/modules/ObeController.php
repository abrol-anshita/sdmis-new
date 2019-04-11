<?php

namespace backend\controllers\modules;

use Yii;
use backend\controllers\common\StudentController;
use common\models\caching\ModelCache;
use common\models\OtpLogs;
use common\models\StudyCenter;

/**
 * Description of ObeController
 *
 * @author Nitish Mallick
 */
class ObeController extends StudentController
{
    
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasStudyCenterRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
        if ($userConnectionModel == NULL || empty($userConnectionModel['study_center_id'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $this->studyCenterId = $userConnectionModel['study_center_id'];
        
    
        return parent::beforeAction($action);
    }
    
    public function actionIndex()
    {
        return parent::actionIndex();
    }
    

    
    
    
    
    
    
   
    
    
    
}
