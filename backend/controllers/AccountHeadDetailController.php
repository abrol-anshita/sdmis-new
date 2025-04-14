<?php

namespace backend\controllers;

use Yii;
use common\models\AccountHeadDetail;
use common\models\search\AccountHeadDetailSearch;
use common\models\caching\ModelCache;
use common\models\AuthItem;



/**
 * NOTE: ---------------------------------- Account Head Details table does not exist in the live database.
 */
class AccountHeadDetailController extends AdminController
{
    // public function beforeAction($action)
    // {
    //     if (!Yii::$app->user->hasModulePermission(AuthItem::ACCOUNT_HEAD)) {
    //         throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
    //     }

    //     return parent::beforeAction($action);
    // }

    // public function actionIndex($accountHeadCode)
    // {
    //     if (!Yii::$app->user->can(AuthItem::ACCOUNT_HEAD_VIEW)) {
    //         throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
    //     }

    //     $searchModel = new AccountHeadDetailSearch();
    //     $searchModel->account_head_code = $accountHeadCode;
    //     $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
    //     $accountheadcode = \common\models\AccountHead::findByCode($accountHeadCode);
    //     $model = new AccountHeadDetail;
    //     return $this->render('index', [
    //         'searchModel' => $searchModel,
    //         'dataProvider' => $dataProvider,
    //         'accountHeadCode' => $accountHeadCode,
    //         'model' => $model,
    //         'accountheadcode' => $accountheadcode
    //     ]);
    // }
    // public function actionSave($guid = NULL)
    // {
    //     if (!Yii::$app->user->can(AuthItem::ACCOUNT_HEAD_ADD)) {
    //         throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
    //     }

    //     if ($guid !== NULL) {
    //         $model = AccountHeadDetail::findByGuid($guid, [
    //             'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
    //         ]);
    //         if ($model === NULL) {
    //             throw new \yii\web\HttpException("Invalid Head!");
    //         }
    //         $model->created_by = Yii::$app->user->id;
    //     } else {
    //         $model = new AccountHeadDetail;
    //         $model->created_by = Yii::$app->user->id;
    //     }

    //     if (Yii::$app->request->isPost) {
    //         $postParms = Yii::$app->request->post();
    //         if ($model->load($postParms) && $model->validate() && $model->save()) {
    //             $this->setSuccessMessage('Account Head saved successfully.');
    //             return $this->redirect(\yii\helpers\Url::toRoute(['account-head-detail/index']));
    //         }
    //         $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
    //     }

    //     return $this->render('save', ['model' => $model]);
    // }
    // public function actionUpdate($guid = NULL)
    // {
    //     if (!Yii::$app->user->can(AuthItem::ACCOUNT_HEAD_EDIT)) {
    //         throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
    //     }
    //     if ($guid == NULL) {
    //         throw new \yii\web\HttpException("Invalid ID!");
    //     }

    //     $model = AccountHeadDetail::findByGuid($guid, [
    //         'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
    //     ]);

    //     if ($model === NULL) {
    //         throw new \yii\web\HttpException("Invalid Head Detail!");
    //     }
    //     // $model->modified_by = Yii::$app->user->id;

    //     if (Yii::$app->request->isPost) {
    //         $postParms = Yii::$app->request->post();
    //         if ($model->load($postParms) && $model->validate() && $model->save()) {
    //             $this->setSuccessMessage('Head Detail saved successfully.');
    //             return $this->redirect(\yii\helpers\Url::toRoute(['account-head-detail/index', 'accountHeadCode' => $model->account_head_code]));
    //         }
    //         $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
    //         return $this->render('save', ['model' => $model]);
    //     }

    //     return $this->render('save', ['model' => $model]);
    // }

    // public function actionDelete($guid)
    // {
    //     if (!Yii::$app->user->can(AuthItem::ACCOUNT_HEAD_DELETE)) {
    //         throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
    //     }

    //     $model = AccountHeadDetail::findByGuid($guid, [
    //         'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
    //     ]);

    //     if ($model === NULL) {
    //         throw new \yii\web\HttpException("Invalid Head!");
    //     }

    //     try {
    //         $model->is_delete = ModelCache::IS_DELETED_YES;
    //         //$model->modified_by = Yii::$app->user->id;
    //         $model->save(TRUE, ['is_delete']);

    //         $this->setSuccessMessage('Head deleted successfully.');
    //         return $this->redirect(\yii\helpers\Url::toRoute(['account-head/index']));
    //     } catch (\Exception $ex) {
    //         throw new \yii\web\HttpException($ex->getMessage());
    //     }
    // }
    // public function actionStatus($guid)
    // {
    //     if (!Yii::$app->user->can(AuthItem::ACCOUNT_HEAD_EDIT)) {
    //         throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
    //     }

    //     try {
    //         $model = AccountHeadDetail::findByGuid($guid, [
    //             'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
    //         ]);

    //         if ($model === NULL) {
    //             throw new \yii\web\HttpException("Invalid Account Head!");
    //         }

    //         $status = ($model->is_active == ModelCache::IS_ACTIVE_YES) ? ModelCache::IS_ACTIVE_NO : ModelCache::IS_ACTIVE_YES;
    //         $model->is_active = $status;
    //         $model->save(TRUE, ['is_active']);

    //         return \components\Helper::outputJsonResponse(['success' => 1, 'status' => $status]);
    //     } catch (\Exception $ex) {
    //         throw new \yii\web\HttpException("Invalid request.");
    //     }
    // }
}
