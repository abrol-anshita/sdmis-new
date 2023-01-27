<?php

namespace backend\controllers\modules;

use Yii;
use backend\controllers\StudentResultCorrectionController;
/**
 * Description of EserviceVerifierController
 *
 * @author Anshita 
 */
class ResultCorrectionController extends StudentResultCorrectionController
{
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasResultCorrectionVeRole() && !Yii::$app->user->hasRCellStaffRole()
                && !Yii::$app->user->hasDdEvaluationRole() && !Yii::$app->user->hasSpotEvaluationCentreRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        if(Yii::$app->user->hasResultCorrectionVeRole()){
           $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id); 
            if (isset($userConnectionModel)  && !empty($userConnectionModel)) {
                if(empty($userConnectionModel['regional_code'])){
                    throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
                }
                $this->regionalCode = $userConnectionModel['regional_code'];
            }
        }
        
        if(Yii::$app->user->hasSpotEvaluationCentreRole()){
            $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id); 
            if (isset($userConnectionModel)  && !empty($userConnectionModel)) {
                if(empty($userConnectionModel['regional_code'])){
                    throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
                }
                $this->regionalCode = $userConnectionModel['regional_code'];
                $regional = \common\models\Regional::findByCode($this->regionalCode);
                if(empty($regional['mapped_code'])){
                    throw new \components\exceptions\AppException('Mapped Centre code cannot be empty');
                }
                $this->mappedCode = $regional['mapped_centre_code'];
            }
        }
        
        return parent::beforeAction($action);
    }
    
}
