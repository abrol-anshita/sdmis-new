<?php

namespace backend\controllers;

use Yii;
use common\models\BlockDate;
use common\models\caching\ModelCache;
use common\models\AuthItem;

/**
 * Description of BlockDateController
 *
 * @author Nitish
 */
class BlockDateController extends AdminController
{
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::BLOCK_DATE_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::BLOCK_DATE_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $searchModel = new \common\models\search\BlockDateSearch();
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionSave($streamCode = NULL, $blockCode = NULL, $academicYearCode = NULL)
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::BLOCK_DATE_ADD)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        if($streamCode !== NULL && $blockCode !== NULL && $academicYearCode !== NULL) {
            $model = $this->findByModel($streamCode, $blockCode, $academicYearCode);
            $model->modified_by = Yii::$app->user->id;
        }
        else {
            $model = new BlockDate;
            $model->created_by = Yii::$app->user->id;
            $model->modified_by = Yii::$app->user->id;
        }        
        
        if (Yii::$app->request->isPost) {
            $postParams = Yii::$app->request->post();
            if ($model->load($postParams) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Block Date saved successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['block-date/index']));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        
        return $this->render('save', ['model' => $model]);
    }

    public function actionDelete($streamCode = NULL, $blockCode = NULL, $academicYearCode = NULL)
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::BLOCK_DATE_DELETE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        try {
            $model = $this->findByModel($streamCode, $blockCode, $academicYearCode);
            $model->is_deleted = ModelCache::IS_DELETED_YES;
            $model->modified_by = Yii::$app->user->id;
            $model->save(TRUE, ['is_deleted', 'modified_by']);

            $this->setSuccessMessage('Block Date deleted successfully.');
            return $this->redirect(\yii\helpers\Url::toRoute(['block-date/index']));
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    public function actionStatus($streamCode = NULL, $blockCode = NULL, $academicYearCode = NULL)
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::BLOCK_DATE_EDIT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        try {
            $model = $this->findByModel($streamCode, $blockCode, $academicYearCode);
            $status = ($model->is_active == ModelCache::IS_ACTIVE_YES) ? ModelCache::IS_ACTIVE_NO : ModelCache::IS_ACTIVE_YES;
            $model->is_active = $status;
            $model->save(TRUE, ['is_active']);

            return \components\Helper::outputJsonResponse(['success' => 1, 'status' => $status]);
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    public function actionGetBlock($streamCode)
    {
        $params = [
            'resultCount' => ModelCache::RETURN_ALL
        ];
        $blocks = \common\models\Block::findByStreamCode($streamCode, $params);
        if (!empty($blocks)) {
            echo "<option value=''>Select Block</option>";
            foreach ($blocks as $block) {
                echo "<option value='" . $block['code'] . "'>" . $block['name'] . "</option>";
            }
        }
        else {
            echo "<option value=''>Select Block</option>";
        }
    }

    private function findByModel($streamCode, $blockCode = NULL, $academicYearCode = NULL)
    {
        $model = BlockDate::findByKeys([
                    'streamCode' => $streamCode,
                    'blockCode' => $blockCode,
                    'academicYearCode' => $academicYearCode,
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if ($model === NULL) {
            throw new \components\exceptions\AppException("Oops! You trying to access block date doesn't exist or deleted.");
        }
        
        return $model;
    }

}
