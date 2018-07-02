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

    public function actionIndex()
    {
        $searchModel = new StudentSearch;
        $dataProvider = $searchModel->searchForVerifier(\Yii::$app->request->queryParams);

        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
    }

}
