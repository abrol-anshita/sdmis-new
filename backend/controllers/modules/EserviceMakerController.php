<?php

namespace backend\controllers\modules;

use Yii;
use backend\controllers\StudentEserviceController;
use common\models\AuthItem;
/**
 * Description of EserviceVerifierController
 *
 * @author Anshita 
 */
class EserviceMakerController extends StudentEserviceController
{
    public function beforeAction($action)
    {
        if(!Yii::$app->user->hasModulePermission(AuthItem::MODULE_ESERVICE_MAKER)){
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access')); 
        }
        // if (!Yii::$app->user->hasMakerRole() 
        //         && !Yii::$app->user->hasStudentEserviceMakerRole()
        //         && !Yii::$app->user->hasStudentEserviceApproverRole()
        //         && !Yii::$app->user->hasAsstSSSRole()
        //         && !Yii::$app->user->hasSOSSSRole()
        //         && !Yii::$app->user->hasJDSSSRole()
        //         && !Yii::$app->user->hasEvalVerifierRole()
        //         && !Yii::$app->user->hasEvalApproverRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }

        if(Yii::$app->user->hasStudentEserviceApproverRole()|| Yii::$app->user->hasSOSSSRole()
                || Yii::$app->user->hasAsstSSSRole() || Yii::$app->user->hasJDSSSRole()
                || Yii::$app->user->hasEvalVerifierRole() || Yii::$app->user->hasEvalApproverRole()){
           $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id); 
            if (isset($userConnectionModel)  && !empty($userConnectionModel)) {
                if(empty($userConnectionModel['regional_code'])){
                    throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
                }
                $this->regionalCode = $userConnectionModel['regional_code'];
            }
        }
        
        if(Yii::$app->user->hasMakerRole() || Yii::$app->user->hasStudentEserviceMakerRole()){
            $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
            if ($userConnectionModel == NULL || empty($userConnectionModel['regional_code'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }

            $this->regionalCode = $userConnectionModel['regional_code']; 
        }
        return parent::beforeAction($action);
    }
    
}
