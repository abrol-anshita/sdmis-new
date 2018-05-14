<?php

namespace frontend\modules\admin\controllers;

use Yii;
use common\models\Role;
use common\models\caching\ModelCache;

/**
 * Description of RoleController
 *
 * @author Pawan Kumar
 */
class RoleController extends AdminController
{

    public function actionIndex($guid = NULL)
    {
        $isNewRecord = TRUE;
        $model = new \common\models\Role;
        if(isset($guid) && !empty($guid)) {
            $isNewRecord = FALSE;
            $model = $this->findModel($guid);
        }
        if (Yii::$app->request->isPost) {
             if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage(($isNewRecord) ? 'New role added successfully.' : 'Role updated successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['role/index']));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        $searchModel = new \common\models\search\RoleSearch;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
        
        return $this->render('index', [
                    'model' => $model,
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
    }

    public function actionDelete($guid)
    {
        try {
            $model = $this->findModel($guid);
            if (\common\models\User::findByRoleId($model->id, ['existOnly' => TRUE])) {
                throw new \yii\web\HttpException("Sorry, You are trying to delete this role already assigned to user.");
            }
            $model->delete();
            $this->setSuccessMessage('Role deleted successfully.');
            return $this->redirect(\yii\helpers\Url::toRoute(['role/index']));
        }
        catch (\Exception $ex) {
            throw new \yii\web\HttpException($ex->getMessage());
        }
    }

    public function findModel($guid)
    {
        $roleModel = Role::findByGuid($guid, ['prefixRole' => TRUE, 'resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
        if ($roleModel === NULL) {
            throw new \yii\web\HttpException("Sorry, You are trying to access invalid role model.");
        }
        return $roleModel;
    }

}
