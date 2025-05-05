<?php

namespace backend\controllers;

use Yii;
use common\models\VideoGallery;
use common\models\caching\ModelCache;
use common\models\search\VideoGallerySearch;
use yii\web\UploadedFile;
use common\models\AuthItem;

/**
 * Description of VideoGalleryController
 *
 * @author Nitish
 */
class VideoGalleryController extends AdminController
{
    public function beforeAction($action)
    {

        if (!Yii::$app->user->hasModulePermission(AuthItem::VIDEO_GALLERY)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        if (!Yii::$app->user->can(AuthItem::VIDEO_GALLERY_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $searchModel = new VideoGallerySearch;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionSave($guid = NULL)
    {
        if (!Yii::$app->user->can(AuthItem::VIDEO_GALLERY_EDIT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $model = new VideoGallery;
        $model->created_by = Yii::$app->user->id;

        if ($guid !== NULL) {
            $model = $this->findVideoGallery($guid);
            $model->modified_by = Yii::$app->user->id;
        }
        $model->modified_by = Yii::$app->user->id;

        if (Yii::$app->request->isPost) {
            $postParms = Yii::$app->request->post();
            $model->load($postParms);
            $model->file = UploadedFile::getInstance($model, 'file');
            if (!empty($model->file)) {
                $model->media_id = $model->saveMedia();
            }
            if (empty($model->media_id)) {
                $this->setSuccessMessage('Media Id can not be blank');
            }
            if (!empty($model->media_id) && $model->save(false)) {
                $this->setSuccessMessage('Video gallery saved successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['video-gallery/index']));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }

        return $this->render('save', ['model' => $model]);
    }

    public function actionDelete($guid)
    {
        if (!Yii::$app->user->can(AuthItem::VIDEO_GALLERY_DELETE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = $this->findVideoGallery($guid);

        try {
            $model->delete();
            $this->setSuccessMessage('Video gallery deleted successfully.');
            return $this->redirect(\yii\helpers\Url::toRoute(['video-gallery/index']));
        } catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    public function actionStatus($guid)
    {
        if (!Yii::$app->user->can(AuthItem::VIDEO_GALLERY_EDIT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        try {
            $model = $this->findVideoGallery($guid);

            $status = ($model->is_active == ModelCache::IS_ACTIVE_YES) ? ModelCache::IS_ACTIVE_NO : ModelCache::IS_ACTIVE_YES;
            $model->is_active = $status;
            $model->save(TRUE, ['is_active']);

            return \components\Helper::outputJsonResponse(['success' => 1, 'status' => $status]);
        } catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    private function findVideoGallery($guid)
    {
        $model = VideoGallery::findByGuid($guid, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if ($model === NULL) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }
        return $model;
    }
}
