<?php

namespace backend\controllers\modules;

use Yii;
use backend\controllers\common\StudentController;
use common\models\caching\ModelCache;
/**
 * Description of TocManagerController
 *
 * @author Anshita
 */
class ProjectManagerController extends StudentController
{
    public function beforeAction($action)
    {
         if (!Yii::$app->user->hasProjectManagerJEURole() && !Yii::$app->user->hasProjectManagerRole() && !Yii::$app->user->hasAdminRole() 
            && !Yii::$app->user->hasSubAdminRole() && !Yii::$app->user->hasMakerRole() 
            && !Yii::$app->user->hasVerifierRole() && !Yii::$app->user->hasOnDemandMakerRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        if(Yii::$app->user->hasProjectManagerJEURole() || Yii::$app->user->hasProjectManagerRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasVerifierRole() ){
            $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id); 
            if (isset($userConnectionModel)  && !empty($userConnectionModel)) {
                if(empty($userConnectionModel['regional_code'])){
                    throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
                }
                $this->regionalCode = $userConnectionModel['regional_code'];
            }
        }

        return parent::beforeAction($action);
    }

    public function actionUnpaid() {
        $this->unpaid = true;
        return parent::actionIndex();
    }

    public function actionPaid() {
        $this->paid = true;
        return parent::actionIndex();
    }

    public function actionApproved() {
        $this->approved = true;
        return parent::actionIndex();
    }
}
