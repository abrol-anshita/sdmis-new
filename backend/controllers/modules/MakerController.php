<?php

namespace backend\controllers\modules;

use Yii;
use backend\controllers\common\StudentController;
use common\models\AuthItem;
/**
 * Description of MakerController
 *
 * @author Pawan Kumar
 */
class MakerController extends StudentController
{
    public function beforeAction($action)
    {  
        if (!Yii::$app->user->hasModulePermission(AuthItem::MODULE_MAKER)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        // if (!Yii::$app->user->hasMakerRole() && !Yii::$app->user->hasRcExaminationRole() && !Yii::$app->user->hasAllRcExaminationRole() && !Yii::$app->user->hasProjectManagerRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }
                
        if(!Yii::$app->user->hasAllRcExaminationRole() && !Yii::$app->user->hasProjectManagerRole()) {
            $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
            if ($userConnectionModel == NULL || empty($userConnectionModel['regional_code'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }

            $this->regionalCode = $userConnectionModel['regional_code'];
        }
        return parent::beforeAction($action);
    }
    
    public function actionApproved()
    {
        if (!Yii::$app->user->can(AuthItem::APPROVED_STUDENTS)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $this->approved = TRUE;
        return parent::actionIndex();
    }
    
    public function actionUnpaid()
    {
        if (!Yii::$app->user->can(AuthItem::UNPAID_STUDENTS)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $this->unpaid = TRUE;
        return parent::actionIndex();
    }
}
