<?php

namespace backend\controllers\modules;

use Yii;
use common\models\caching\ModelCache;
use \backend\controllers\StudentResultController as BaseStudentResultController;
use common\models\AuthItem;
/**
 * Description of StudentResultController
 *
 * @author Jaspreet Kaur
 */
class StudentResultController extends BaseStudentResultController
{
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::STUDENT_RESULT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        // if (!Yii::$app->user->hasStudyCenterRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }

        $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
        if ($userConnectionModel == NULL || empty($userConnectionModel['study_center_id'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $this->studyCenterId = $userConnectionModel['study_center_id'];
        
    
        return parent::beforeAction($action);
    }

    public function actionStudentResult()
    {
        
        return parent::actionStudentResult();
    }

    public function actionExport()
    {
        
        return parent::actionExport();
    }
    
    public function actionPdfExport()
    {
        return parent::actionPdfExport();
    }
}
