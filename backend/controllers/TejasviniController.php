<?php

namespace backend\controllers;

use Yii;
use common\models\Permission;
use common\models\LogStudentProfile;
use common\models\caching\ModelCache;
use Exception;

/**
 * Description of TejasviniController
 *
 * @author Jasbeer
 */
class TejasviniController extends AdminController
{
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasSuperAdminRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        $searchModel = new \common\models\search\LogStudentProfileSearch();
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionSyncData()
    {
        try {
            $resp = LogStudentProfile::syncData();
            if (!$resp) {
                throw new \components\exceptions\AppException(Yii::t('app', 'Some error in data sync'));
            }
            return $this->redirect(\yii\helpers\Url::toRoute(['tejasvini/index']));
        } catch (Exception $e) {
            throw new \components\exceptions\AppException(Yii::t('app', 'Error: ' . $e->getMessage()));
        }
    }

    public function actionGetData()
    {
        try {
            $resp = LogStudentProfile::getDataTejasvini();
            if (!$resp) {
                throw new \components\exceptions\AppException(Yii::t('app', 'Some error in geting data'));
            }
            return $this->redirect(\yii\helpers\Url::toRoute(['tejasvini/index']));
        } catch (Exception $e) {
            throw new \components\exceptions\AppException(Yii::t('app', 'Error: ' . $e->getMessage()));
        }
    }
}
