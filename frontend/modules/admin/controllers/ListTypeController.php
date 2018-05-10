<?php

namespace frontend\modules\admin\controllers;

use Yii;

/**
 * Description of ListTypeController
 *
 * @author Pawan Kumar
 */
class ListTypeController extends AdminController
{

    public function actionIndex()
    {
        $searchModel = new \common\models\ListTypeSearch;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);


        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
    }

    public function actionCreate()
    {
        $model = new \frontend\modules\admin\models\ListTypeForm;
        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('List type has been added successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['list-type/index']));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        return $this->render('create', ['model' => $model]);
    }

    public function actionEdit($guid)
    {
        $listTypeModel = \common\models\ListType::findByGuid($guid);
        if ($listTypeModel === NULL) {
            throw new \yii\web\HttpException("Sorry, Invalid list type.");
        }

        $model = new \frontend\modules\admin\models\ListTypeForm;
        $model->setAttributes($listTypeModel);
        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {
                 $this->setSuccessMessage('List type has been added successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['list-type/index']));
            }
        }
        return $this->render('create', ['model' => $model]);
    }

    public function actionDelete($guid)
    {
        $model = \common\models\ListType::findByGuid($guid, ['resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT]);
        if ($model === NULL) {
            throw new \yii\web\HttpException("Sorry, Invalid list type.");
        }
        try {
            $model->is_deleted = \common\models\ListType::IS_DELETED_YES;
            $model->modified_by = Yii::$app->user->id;
            $model->save(TRUE, ['is_deleted', 'modified_by']);

             $this->setSuccessMessage('List type has been deleted successfully.');
            return $this->redirect(\yii\helpers\Url::toRoute(['list-type/index']));
        }
        catch (\Exception $ex) {
            throw new \yii\web\HttpException($ex->getMessage());
        }
    }

}
