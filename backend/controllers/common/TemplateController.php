<?php

namespace backend\controllers\common;

use Yii;
use common\models\MessageTemplateSearch;
use common\models\MessageTemplate;
use common\models\caching\ModelCache;
use common\models\AuthItem;

/**
 * Description of MessageTemplateController
 *
 * @author Ravi Sikarwar
 */
class TemplateController extends \backend\controllers\AdminController
{

    protected $type;

    public function beforeAction($action)
    {
//        if (Yii::$app->controller->id !== 'template' || empty($this->type)) {
//            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
//        }
        if (!Yii::$app->user->can(AuthItem::TEMPLATE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }

    /**
     * Listing message templates
     * @return type
     */
    public function actionIndex()
    {
        if (!Yii::$app->user->can(AuthItem::TEMPLATE_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $searchModel = new MessageTemplateSearch();
        $searchModel->type = $this->type;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
    }

    public function actionCreate()
    {
        if (!Yii::$app->user->can(AuthItem::TEMPLATE_ADD)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = new MessageTemplate;
        $model->type = $this->type;
        if (\Yii::$app->request->isPost) {
            $model->created_by = \Yii::$app->user->id;
            $model->type = $this->type;
            if ($model->load(\Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Message template has been created successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['index']));
            }
            else {
                $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
            }
        }
        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate($guid)
    {
        if (!Yii::$app->user->can(AuthItem::TEMPLATE_UPDATE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = $this->findModel($guid);
        if (\Yii::$app->request->isPost) {

            $model->modified_by = \Yii::$app->user->id;
            $model->type = $this->type;
            if ($model->load(\Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Message Template has been updated successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['index']));
            }
            else {
                $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
            }
        }
        return $this->render('create', ['model' => $model]);
    }

    public function actionDelete($guid)
    {
        if (!Yii::$app->user->can(AuthItem::TEMPLATE_DELETE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = $this->findModel($guid);
        try {

            $model->is_deleted = ModelCache::IS_DELETED_YES;
            $model->modified_by = \Yii::$app->user->id;
            $model->save(TRUE, ['is_deleted', 'modified_by']);
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }

        return \components\Helper::outputJsonResponse(['success' => 1]);
    }

    public function actionStatus($guid)
    {
        if (!Yii::$app->user->can(AuthItem::TEMPLATE_STATUS)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = $this->findModel($guid);

        try {
            $status = ($model->is_active == ModelCache::IS_ACTIVE_YES) ? ModelCache::IS_ACTIVE_NO : ModelCache::IS_ACTIVE_YES;
            $model->is_active = $status;
            $model->modified_by = \Yii::$app->user->id;
            $model->save(TRUE, ['is_active', 'modified_by']);
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }

        return \components\Helper::outputJsonResponse(['success' => 1, 'status' => $status]);
    }

    protected function findModel($guid)
    {
        $model = MessageTemplate::findByGuid($guid, ['type' => $this->type, 'resultFormat' => ModelCache::RETURN_TYPE_OBJECT, 'isDeleted' => ModelCache::IS_DELETED_NO]);
        if ($model === NULL) {
            throw new \components\exceptions\AppException("Oops! Look like you trying to access template doesn't exist or deleted.");
        }
        return $model;
    }

}
