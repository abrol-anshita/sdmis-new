<?php

namespace backend\controllers;

use Yii;
use common\models\MstBanner;
use common\models\caching\ModelCache;
use common\models\search\BannerSearch;
use common\models\AuthItem;
use components\exceptions\AppException;
use yii\web\UploadedFile;

/**
 * Description of BannerController
 * 
 * @author Nitish
 */
class BannerController extends AdminController
{
    public function beforeAction($action)
    {
        // Check if the user has permission to access the Banner module
        if (!Yii::$app->user->hasModulePermission(AuthItem::BANNER)) {
            throw new AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        if (!Yii::$app->user->can(AuthItem::BANNER_VIEW)) {
            throw new AppException(Yii::t('app', 'forbidden.access'));
        }

        $searchModel = new BannerSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }


    public function actionSave($guid = NULL)
    {
        // check if the user has permission to add a banner 
        $this->checkPermission(AuthItem::BANNER_ADD);

        $model = new MstBanner();
        $model->created_by = Yii::$app->user->id;

        // If guid then get the model by guid
        if ($guid !== NULL) {
            $model = MstBanner::findByGuid($guid, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);

            if ($model === NULL) {
                throw new AppException(Yii::t('app', 'invalid.request'));
            }
        }

        $model->modified_by = Yii::$app->user->id;

        if (Yii::$app->request->isPost) {
            $postParams = Yii::$app->request->post();
            $model->load($postParams);
            $model->file = UploadedFile::getInstance($model, 'file');

            // Save media if a file is uploaded
            if (!empty($model->file)) {
                $model->media_id = $model->saveMedia();
            }

            if (empty($model->media_id)) {
                $this->setErrorMessage('Media ID cannot be blank.');
            }

            // Save the banner if media ID is valid
            if (!empty($model->media_id) && $model->save(false)) {
                $this->setSuccessMessage('Banner data saved successfully.');
                return $this->redirect(['banner/index']);
            }

            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }

        return $this->render('save', ['model' => $model]);
    }

    public function actionDelete($guid)
    {
        if (!Yii::$app->user->can(AuthItem::BANNER_DELETE)) {
            throw new AppException(Yii::t('app', 'forbidden.access'));
        }

        $model = MstBanner::findByGuid($guid, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if ($model === NULL) {
            throw new AppException("Invalid Request! Banner not found.");
        }

        try {
            $model->delete();
            $this->setSuccessMessage('Banner deleted successfully.');
            return $this->redirect(['banner/index']);
        } catch (\Exception $ex) {
            throw new AppException($ex->getMessage());
        }
    }

    public function actionStatus($guid)
    {
        // check if the user has permission to edit the banner
        if (!Yii::$app->user->can(AuthItem::BANNER_EDIT)) {
            throw new AppException(Yii::t('app', 'forbidden.access'));
        }

        try {
            $model = MstBanner::findByGuid($guid, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);

            if ($model === NULL) {
                throw new AppException("Invalid banner details!");
            }

            // Toggle the active status
            $status = ($model->is_active == ModelCache::IS_ACTIVE_YES) ? ModelCache::IS_ACTIVE_NO : ModelCache::IS_ACTIVE_YES;
            $model->is_active = $status;
            $model->save(TRUE, ['is_active']);

            return \components\Helper::outputJsonResponse(['success' => 1, 'status' => $status]);
        } catch (\Exception $ex) {
            throw new AppException($ex->getMessage());
        }
    }
}
