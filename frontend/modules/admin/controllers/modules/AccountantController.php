<?php

namespace frontend\modules\admin\controllers\modules;

use Yii;


/* Description of AccountantController
 *
 * @author Ravi Sikarwar
 */

class AccountantController extends \frontend\modules\admin\controllers\AdminController
{

    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasAccountantUser()) {
            throw new \components\exceptions\AppException("Forbidden Access.");
        }
        return parent::beforeAction($action);
    }

    public function actionIndex($type=NULL)
    {
        if (isset($type) && !empty($type) && !in_array($type, [\common\models\Student::TYPE_PAID, \common\models\Student::TYPE_UNPAID])) {
            throw new \components\exceptions\AppException('Invalid type');
        }

        $searchModel = new \common\models\search\StudentSearch;
        $searchModel->type = $type;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('index', [
                    'type' => $type,
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
    }

}
