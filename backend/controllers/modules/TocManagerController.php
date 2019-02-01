<?php

namespace backend\controllers\modules;

use Yii;
use backend\controllers\common\StudentController;
/**
 * Description of MakerController
 *
 * @author Pawan Kumar
 */
class TocManagerController extends StudentController
{
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasTocManagerRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        return parent::beforeAction($action);
    }
    
    public function actionApproved()
    {
        $this->approved = TRUE;
        return parent::actionIndex();
    }
}
