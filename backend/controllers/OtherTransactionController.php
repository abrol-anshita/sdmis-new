<?php

namespace backend\controllers;

use Yii;
use common\models\OtherTransaction;
use common\models\caching\ModelCache;
use common\models\AuthItem;

/**
 * Description of OtherTransactionController
 *
 * @author Anshita
 */
class OtherTransactionController extends AdminController
{
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::OTHER_TRANSACTION)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        if (!Yii::$app->user->can(AuthItem::OTHER_TRANSACTION_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $searchModel = new \common\models\search\OtherTransactionSearch();
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
        ]);
    }
}
