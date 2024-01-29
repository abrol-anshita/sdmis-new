<?php

namespace backend\controllers;

use Yii;
use common\models\MessageTemplate;
use common\models\caching\ModelCache;
use common\models\AuthItem;

/**
 * Description of MessageTemplateController
 *
 * @author Ravi Sikarwar
 */
class TemplateController extends AdminController
{
    public function beforeAction($action)
    {
        // if (!Yii::$app->user->hasAdminRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }
        if (!Yii::$app->user->hasModulePermission(AuthItem::TEMPLATE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        return parent::beforeAction($action);
    }

    // public function beforeAction($action)
    // {
    //     if (!Yii::$app->user->hasAdminRole()) {
    //         throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
    //     }

    //     return parent::beforeAction($action);
    // }

    /**
     * Listing message templates
     * @return type
     */
    public function actionIndex()
    {
        if (!Yii::$app->user->can(AuthItem::TEMPLATE_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $searchModel = new \common\models\MessageTemplateSearch();
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Create Message Template
     * @return type
     */
    public function actionAdd()
    {
        if (!Yii::$app->user->can(AuthItem::TEMPLATE_ADD)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = new MessageTemplate;
        if (\Yii::$app->request->isPost) {
            $model->created_by = \Yii::$app->user->id;
            if ($model->load(\Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Message template has been created successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['message-template/index']));
            }
            else {
                $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
            }
        }
        return $this->render('create', ['model' => $model]);
    }
    
    /**
     * Create Message Template
     * @return type
     */
    public function actionUpdate($guid)
    {
        if (!Yii::$app->user->can(AuthItem::TEMPLATE_UPDATE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $params['isDeleted'] = \common\models\caching\ModelCache::IS_DELETED_NO;
        $params['resultFormat'] = \common\models\caching\ModelCache::RETURN_TYPE_OBJECT;
        $model = $this->findModel($guid, $params);
        if (\Yii::$app->request->isPost) {
            $model->modified_by = \Yii::$app->user->id;
            if ($model->load(\Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Message Template has been updated successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['message-template/index']));
            }
            else {
                $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
            }
        }
        return $this->render('create', ['model' => $model]);
    }

    /**
     * Delete Message Template
     * @param type $guid
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionDelete($guid)
    {
        if (!Yii::$app->user->can(AuthItem::TEMPLATE_DELETE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        try {
            $params['resultFormat'] = \common\models\caching\ModelCache::RETURN_TYPE_OBJECT;
            $model = $this->findModel($guid,$params);
            $model->is_deleted = \common\models\caching\ModelCache::IS_DELETED_YES;
            $model->modified_by = \Yii::$app->user->id;
            $model->save(TRUE, ['is_deleted', 'modified_by']);
            return \components\Helper::outputJsonResponse(['success' => 1]);
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    /**
     * Update Status based on guid
     * @param type $guid
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionStatus($guid)
    {
        if (!Yii::$app->user->can(AuthItem::TEMPLATE_STATUS)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        try {
            $params['resultFormat'] = \common\models\caching\ModelCache::RETURN_TYPE_OBJECT;
            $model = $this->findModel($guid,$params);
            $status = ($model->is_active == \common\models\caching\ModelCache::IS_ACTIVE_YES) ? \common\models\caching\ModelCache::IS_ACTIVE_NO : \common\models\caching\ModelCache::IS_ACTIVE_YES;
            $model->is_active = $status;
            $model->modified_by = \Yii::$app->user->id;
            $model->save(TRUE, ['is_active', 'modified_by']);
            return \components\Helper::outputJsonResponse(['success' => 1, 'status' => $status]);
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    /**
     * finds message template model based on guid
     * @param type $guid
     * @return type
     * @throws \components\exceptions\AppException
     */
    protected function findModel($guid , $params =[])
    {
        if (($model = MessageTemplate::findByGuid($guid, $params)) !== NULL) {
            return $model;
        }
        else {
            throw new \components\exceptions\AppException('Oops! Look like you trying to access model doesn\'t exist.');
        }
    }

}
