<?php

namespace backend\controllers\modules;

use Yii;
use backend\controllers\common\StudentController;
use common\models\caching\ModelCache;
use common\models\OtpLogs;
use common\models\StudyCenter;
use common\models\AuthItem;

/**
 * Description of NodalCenterController
 *
 * @author Nitish Mallick
 */
class NodalCenterController extends StudentController
{
    
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::MODULE_NODAL_CENTRE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        // if (!Yii::$app->user->hasNodalCenterRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }
       
        $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
        if ($userConnectionModel == NULL || empty($userConnectionModel['study_center_id'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $this->studyCenterId = $userConnectionModel['study_center_id'];
        return parent::beforeAction($action);
    }
    
    public function actionApproved()
    {
        if (!Yii::$app->user->can(AuthItem::VIEW_NODAL_APPROVED_STUDENTS)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $studyCenterModel = StudyCenter::findById($this->studyCenterId);
        if ((!isset($studyCenterModel['is_nodal']) || empty($studyCenterModel['is_nodal']))) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }
        
        $this->isNodal = $studyCenterModel['is_nodal'];
        $this->approved = TRUE;
        return parent::actionIndex();
    }
}
