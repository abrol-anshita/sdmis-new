<?php

namespace backend\controllers;

use Yii;
use common\models\Student;
use common\models\StudentSubject;
use common\models\search\StudentActivitySearch;
use common\models\caching\ModelCache;

/**
 * Description of TmaController
 *
 * @author Anshita Abrol
 */
class TmaController extends AdminController
{

    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasAdminRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        $searchModel = new \common\models\search\TmaSearch();
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
    }


}
