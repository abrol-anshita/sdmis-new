<?php

namespace backend\controllers\modules;

use Yii;
use backend\controllers\common\StudentController;
use common\models\caching\ModelCache;
use common\models\OtpLogs;
use common\models\StudyCenter;
use common\models\AuthItem;

/**
 * Description of ObeController
 *
 * @author Nitish Mallick
 */
class ObeController extends \backend\controllers\AdminController
{
    public $studyCenterId;
    public $approved;

    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::MODULE_OBE)) {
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

    public function actionIndex()
    {
        if (!Yii::$app->user->can(AuthItem::VIEW_OBE_STUDENTS)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = new \common\models\search\ObeStudentSearch();
        if (!empty($this->studyCenterId)) {
            $model->study_center_id = $this->studyCenterId;
        }
        $requestParams = \Yii::$app->request->queryParams;
        $dataProvider = $model->search($requestParams);
        return $this->render('index', [
                    'searchModel' => $model,
                    'dataProvider' => $dataProvider,
                    'actionUrl' => '/modules/obe/view-details'
        ]);
    }

    public function actionBasicDetails()
    {
        if (!Yii::$app->user->can(AuthItem::VIEW_OBE_BASIC_DETAILS)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = new \backend\models\ObeBasicDetail;
        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            $model->load($postData);
            if ($model->validate()) {
                if ($model->save()) {
                    return $this->redirect(['subject-details']);
                }
            }
            $this->setErrorMessage(\components\Helper::convertModelErrorsToString($model->getErrors()));
        }

        return $this->render('partials/_basic-detail-form', [
                    'model' => $model
        ]);
    }

}
