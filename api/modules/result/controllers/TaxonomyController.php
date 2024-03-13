<?php

namespace api\modules\result\controllers;

use Yii;
use common\models\caching\ModelCache;
use common\models\Student;
use common\models\StudentSubject;
use Exception;

class TaxonomyController extends BaseApiController
{
    public function beforeAction($action)
    {
        $noAuthenticationActions = [
            'add-iti-student'
        ];
        if (in_array($action->id, $noAuthenticationActions)) {
            $this->roleDetails = FALSE;
            $this->basicAuthorization = false;            
        }
        if (\Yii::$app->params['applicationEnv'] != 'PROD') {
            $this->encryption = false;
        }
        return parent::beforeAction($action);
    }

    public function actionList() {
        die('tlls');
    }
}
