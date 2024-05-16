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
class EserviceVerifierController extends StudentEserviceController
{
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::ESERVICE_VERIFIER)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        // if (!Yii::$app->user->hasVerifierRole() && !Yii::$app->user->hasStudentEserviceVerifierRole() && !Yii::$app->user->hasStudentEserviceViewerRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }

        if(Yii::$app->user->hasStudentEserviceViewerRole()){
           $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id); 
            if (isset($userConnectionModel)  && !empty($userConnectionModel)) {
                if(empty($userConnectionModel['regional_code'])){
                    throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
                }
                $this->regionalCode = $userConnectionModel['regional_code'];
            }
        }
        
        if(Yii::$app->user->hasVerifierRole()  || Yii::$app->user->hasStudentEserviceVerifierRole()){
            $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
            if ($userConnectionModel == NULL || empty($userConnectionModel['regional_code'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }
            $this->regionalCode = $userConnectionModel['regional_code'];
        }
       
        return parent::beforeAction($action);
    }
    
}
