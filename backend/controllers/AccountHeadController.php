<?php

namespace backend\controllers;

use Yii;
use common\models\AuthItem;
use common\models\AccountHead;
use common\models\caching\ModelCache;
use common\models\search\AccountHeadSearch;

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of AccountHeadController
 *
 * @author HP
 */
class AccountHeadController extends \backend\controllers\AdminController
{
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::ACCOUNT_HEAD)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        if (!Yii::$app->user->can(AuthItem::ACCOUNT_HEAD_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $searchModel = new AccountHeadSearch();
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
    }

    public function actionSave($guid = NULL)
    {

        if (!Yii::$app->user->can(AuthItem::ACCOUNT_HEAD_ADD)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        if ($guid !== NULL) {
            $model = AccountHead::findByGuid($guid, [
                        'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);

            if ($model === NULL) {
                throw new \yii\web\HttpException("Invalid Head!");
            }
            $code = $model->code;
            $model->created_by = Yii::$app->user->id;
        }
        else {
            $model = new AccountHead;
            $model->created_by = Yii::$app->user->id;
        }

        if (Yii::$app->request->isPost) {
            $postParms = Yii::$app->request->post();
            if($guid !== NULL) {
                $postParms['AccountHead']['code'] = $code;
            }
            if ($model->load($postParms) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Account Head saved successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['account-head/index']));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }

        return $this->render('save', ['model' => $model]);
    }

    public function actionDelete($guid)
    {
        if (!Yii::$app->user->can(AuthItem::ACCOUNT_HEAD_DELETE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $model = AccountHead::findByGuid($guid, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if ($model === NULL) {
            throw new \yii\web\HttpException("Invalid Head!");
        }

        try {
            $model->is_delete = ModelCache::IS_DELETED_YES;
            //$model->modified_by = Yii::$app->user->id;
            $model->save(TRUE, ['is_delete']);

            $this->setSuccessMessage('Head deleted successfully.');
            return $this->redirect(\yii\helpers\Url::toRoute(['account-head/index']));
        }
        catch (\Exception $ex) {
            throw new \yii\web\HttpException($ex->getMessage());
        }
    }

    public function actionStatus($guid)
    {
        if (!Yii::$app->user->can(AuthItem::ACCOUNT_HEAD_EDIT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        try {
            $model = AccountHead::findByGuid($guid, [
                        'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);

            if ($model === NULL) {
                throw new \yii\web\HttpException("Invalid Account Head!");
            }

            $status = ($model->is_active == ModelCache::IS_ACTIVE_YES) ? ModelCache::IS_ACTIVE_NO : ModelCache::IS_ACTIVE_YES;
            $model->is_active = $status;
            $model->save(TRUE, ['is_active']);

            return \components\Helper::outputJsonResponse(['success' => 1, 'status' => $status]);
        }
        catch (\Exception $ex) {
            throw new \yii\web\HttpException("Invalid request.");
        }
    }

}
