<?php

namespace frontend\modules\admin\controllers\modules;

use Yii;
use frontend\modules\admin\controllers\common\StudentController;

/* Description of AccountantController
 *
 * @author Ravi Sikarwar
 */

class AccountantController extends StudentController
{

    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasAccountantRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }

    public function actionTransaction()
    {
        $searchModel = new \common\models\search\TransactionSearch();
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
        return $this->render('transaction', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
                    'actionUrl' => '',
                    'deleteUrl' => ''
        ]);
    }

}
