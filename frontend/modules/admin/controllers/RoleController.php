<?php

namespace frontend\modules\admin\controllers;

use Yii;

/**
 * Description of RoleController
 *
 * @author Pawan Kumar
 */
class RoleController extends AdminController
{
    public function actionIndex()
    {
        $model = new \common\models\AuthItem;
        if (Yii::$app->request->isPost) {
            $model->type = \common\models\AuthItem::TYPE_ROLE;
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->saveRole()) {
                $this->setSuccessMessage('New role added successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['role/index']));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }

        $roleList = Yii::$app->authManager->getRoles();
        return $this->render('index', [
                    'model' => $model,
                    'roleList' => $roleList,
        ]);
    }

    public function actionDelete($name)
    {
        try {
            $authRole = Yii::$app->authManager->getRole($name);
            if (empty($authRole) || \yii\helpers\ArrayHelper::isIn($name, \common\models\AuthItem::RESERVED_ROLE)) {
                throw new \components\exceptions\AppException("Sorry, Its seems role doesn't exist or deleted.");
            }
            Yii::$app->authManager->remove($authRole);
            $this->setSuccessMessage('Role deleted successfully.');
        }
        catch (\Exception $ex) {
            $this->setErrorMessage($ex->getMessage());
        }
        return $this->redirect(\yii\helpers\Url::toRoute(['role/index']));
    }
}
