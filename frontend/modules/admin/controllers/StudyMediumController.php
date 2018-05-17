<?php

namespace frontend\modules\admin\controllers;

use Yii;
use common\models\StudyMedium;
use common\models\caching\ModelCache;

/**
 * Description of StudyMediumController
 *
 * @author Azam
 */
class StudyMediumController extends AdminController
{

    public function actionIndex()
    {
        $searchModel = new \common\models\search\StudyMediumSearch();
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionSave($guid = NULL)
    {
        if($guid !== NULL) {
            $model = StudyMedium::findByGuid($guid, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            if ($model === NULL) {
                throw new \yii\web\HttpException("Invalid Study Medium!");
            }
            $model->modified_by = Yii::$app->user->id;
            $code = $model->code;
        }
        else {
            $model = new StudyMedium;
            $model->created_by = Yii::$app->user->id;
            $model->modified_by = Yii::$app->user->id;
        }        
        
        if (Yii::$app->request->isPost) {
            $postParms = Yii::$app->request->post();
            if($guid !== NULL) {
                $postParms['StudyMedium']['code'] = $code;
            }
            if ($model->load($postParms) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Study Medium saved successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['study-medium/index']));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        
        return $this->render('save', ['model' => $model]);
    }

    public function actionDelete($guid)
    {
        $model = StudyMedium::findByGuid($guid, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if ($model === NULL) {
            throw new \yii\web\HttpException("Invalid Study Medium!");
        }
            
        try {
            $model->is_deleted = ModelCache::IS_DELETED_YES;
            $model->modified_by = Yii::$app->user->id;
            $model->save(TRUE, ['is_deleted', 'modified_by']);

            $this->setSuccessMessage('Study Medium deleted successfully.');
            return $this->redirect(\yii\helpers\Url::toRoute(['study-medium/index']));
        }
        catch (\Exception $ex) {
            throw new \yii\web\HttpException($ex->getMessage());
        }
    }

    public function actionStatus($guid)
    {
        try {
            $model = StudyMedium::findByGuid($guid, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            if ($model === NULL) {
                throw new \yii\web\HttpException("Invalid Study Medium!");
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
