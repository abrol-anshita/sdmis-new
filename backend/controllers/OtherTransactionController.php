<?php

namespace backend\controllers;

use Yii;
use common\models\OtherTransaction;
use common\models\caching\ModelCache;


/**
 * Description of OtherTransactionController
 *
 * @author Anshita
 */
class OtherTransactionController extends AdminController
{
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasSubAdminRole() && !Yii::$app->user->hasAdminRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        }
        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        $searchModel = new \common\models\search\OtherTransactionSearch();
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
        ]);
    }
}
