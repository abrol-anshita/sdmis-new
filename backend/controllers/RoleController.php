<?php

namespace backend\controllers;

use Yii;
use common\models\Role;
use common\models\Permission;

/**
 * Description of RoleController
 *
 * @author Pawan Kumar
 */
class RoleController extends AdminController
{
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasModulePermission(Permission::ROLE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
//        $model = new Role;
//        if (Yii::$app->request->isPost) {
//            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->saveRole()) {
//                $this->setSuccessMessage('New role added successfully.');
//                return $this->redirect(\yii\helpers\Url::toRoute(['role/index']));
//            }
//            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
//        }

        return $this->render('index', [
                    'roleList' => Role::getRoles(),
        ]);
    }

//    public function actionDelete($guid)
//    {
//        try {
//
//            $roleModel = Role::findByGuid($guid, ['resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT]);
//            if (empty($roleModel) || \yii\helpers\ArrayHelper::isIn($roleModel->name, \common\models\AuthItem::RESERVED_ROLE)) {
//                throw new \components\exceptions\AppException("Sorry, Its seems role doesn't exist or deleted.");
//            }
//
//            $roleModel->delete();
//
//            $this->setSuccessMessage('Role deleted successfully.');
//        }
//        catch (\Exception $ex) {
//            $this->setErrorMessage($ex->getMessage());
//        }
//        return $this->redirect(\yii\helpers\Url::toRoute(['role/index']));
//    }

}
