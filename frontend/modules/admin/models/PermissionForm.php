<?php

namespace frontend\modules\admin\models;

use Yii;
/**
 * Description of PermissionForm
 *
 * @author Pawan Kumar
 */
class PermissionForm extends \yii\base\Model
{

    public $guid;
    public $permission;

    public function rules()
    {
        return [
            [['guid'], 'required'],
            [['permission'], 'safe'],
        ];
    }

    public function save()
    {
        try {

            $model = \common\models\User::findByGuid($this->guid, ['resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT]);
            if ($model === NULL) {
                throw new \components\exceptions\AppException("Invalid request.");
            }
            
            $authModel = \common\models\AuthAssignment::findByUserId($model->id);
            if ($authModel === NULL) {
                throw new \components\exceptions\AppException("Invalid request.");
            }

            $userPermissions = Yii::$app->authManager->getPermissionsByUser($model->id);

            // Remove All Permission of this user
            if (!empty($userPermissions)) {
                foreach ($userPermissions as $userPermission) {
                    Yii::$app->authManager->remove($userPermission);
                }
            }

            //Re assign all permission to user 
            if (!empty($this->permission)) {

                // assign permission to user
                foreach ($this->permission as $userPermission) {

                    $permission = Yii::$app->authManager->getPermission($userPermission);
                    if ($permission === NULL) {
                        $permission = Yii::$app->authManager->createPermission($userPermission);
                        Yii::$app->authManager->add($permission);
                    }

                    $getRole = Yii::$app->authManager->getRole($authModel['item_name']);
                    Yii::$app->authManager->addChild($getRole, $permission);
                }
            }

            return TRUE;
        }
        catch (\Exception $ex) {
            throw $ex;
        }
        return FALSE;
    }

}
