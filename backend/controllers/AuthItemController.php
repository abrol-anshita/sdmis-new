<?php

namespace backend\controllers;

use backend\models\AuthItemForm;
use common\models\AuthItem;
use common\models\caching\ModelCache;
use common\models\search\AuthItemSearch;
use components\exceptions\AppException;
use Yii;
use common\models\search\RoleSearch;


class AuthItemController extends AdminController
{
    public function beforeAction($action)
    {
        if(!Yii::$app->user->can(AuthItem::ROLE_VIEW)) {
            throw new AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        if(!Yii::$app->user->can(AuthItem::ROLE_VIEW)) {
            throw new AppException(Yii::t('app', 'forbidden.access'));
        }
        $searchModel = new AuthItemSearch;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionCreate()
    {
        if(!Yii::$app->user->can(AuthItem::ROLE_ADD)) {
            throw new AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = new AuthItemForm;
        $model->type = AuthItem::TYPE_ROLE;
        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Auth Item has been added successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['auth-item/index']));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    public function actionUpdate($guid= null)
    {
        if(!Yii::$app->user->can(AuthItem::ROLE_EDIT)) {
            throw new AppException(Yii::t('app', 'forbidden.access'));
        } 
        
        $queryParams = Yii::$app->request->queryParams;       
        $params = [];
        if (isset($queryParams['username']) && !empty($queryParams['username'])) {
            $params['username'] = $queryParams['username'];
        }
        
        if (isset($queryParams['email']) && !empty($queryParams['email'])) {
            $params['email'] = $queryParams['email'];
        }
        $records = [];
        $model = $this->findByModel($guid);  
        $recordCountParams = $params;
        $recordCountParams['countOnly'] = true;
        $recordCountAll = \common\models\AuthItem::getUsers($recordCountParams,$model);
        
         $pages = new \yii\data\Pagination(['totalCount' => $recordCountAll, 'pageSize' => \Yii::$app->params['paginationLimit']]);
         //echo "<pre>";print_r($pages);exit;
        $params['offset'] = $pages->offset;
        $params['limit'] = $pages->limit;

        $params['forceCache'] = true;
        $params['cacheTime'] = \common\components\caching\base\Cache::CACHE_FOR_1HR;
        
        $records = \common\models\AuthItem::getUsers($params,$model);
        
        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Auth Item has been updated successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['auth-item/index']));
            } else {
                $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
            }
        }
        return $this->render('create', [
            'model' => $model,
            'records' => $records,
            'pages' => $pages
        ]);
    }
            
    public function actionPermission($guid)
    {
        $model = $this->findByModel($guid);

        return $this->render('permission', [
            'model' => $model
        ]);
    }


    public function actionDelete($guid)
    {
        if(!Yii::$app->user->can(AuthItem::ROLE_DELETE)) {
            throw new AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = $this->findByModel($guid);

        try {
            $model->delete();
            $this->setSuccessMessage(Yii::t('app', 'success.delete', ['title' => 'Role']));
            return $this->redirect(\yii\helpers\Url::toRoute(['auth-item/index']));
        } catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    public function findByModel($guid, $params = [])
    {
        $params =  ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT, 'isSystem' => AuthItem::IS_SYSTEM_NO];
        $model = AuthItem::findByGuid($guid, $params);
        if ($model === NULL) {
            throw new \components\exceptions\AppException("Sorry, You are trying to access user doesn't exists or deleted.");
        }
        return $model;
    }
}
