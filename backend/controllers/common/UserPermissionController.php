<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace backend\controllers\common;

use Yii;
use common\models\Group;
use backend\controllers\AdminController;
use common\models\AuthItem;

/**
 * Description of UserGroupController
 *
 * @author Pawan Kumar
 */
class UserPermissionController extends AdminController
{
    /** Code not usable as UserRole table/model does not exist */
    public function actionAddUser()
    {
        $postParams = Yii::$app->request->post();
        if (empty($postParams['userIds']) || empty($postParams['guid'])) {
            throw new \components\exceptions\AppException("Invalid request.");
        }

        $model = $this->findByModel($postParams['guid']);
        

        try {
            $alreadyAttached = [];
            foreach ($postParams['userIds'] as $userId) {

                $userModel = \common\models\User::findById($userId);
                if ($userModel === NULL) {
                    throw new \components\exceptions\AppException("Sorry, You are trying to selected user doesn't exists or deleted.");
                }

                $params = [
                    'groupId' => $model->id, 
                    'networkId' => $this->networkId,
                    'notNullGroupId' => true
                ];
                $userConnection = \common\models\UserRole::findByUserId($userModel['id'], $params);
                if (!empty($userConnection)) {
                    $alreadyAttached[] = ucwords($userModel['firstname']." ".$userModel['lastname'])." has been already added on this group.";
                    continue;
                }
                $connection = new \common\models\UserRole();
                $connection->saveRecord(['user_id' => $userModel['id'], 'group_id' => $model->id]);
            }
          
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }

        return \components\Helper::outputJsonResponse(['success' => 1, 'errors' => $alreadyAttached]);
    }
    
    /** Code not usable as UserRole table/model does not exist */
    public function actionRemoveUser()
    {
        $postParams = Yii::$app->request->post();
        if (empty($postParams['userId']) || empty($postParams['groupGuid'])) {
            throw new \components\exceptions\AppException("Invalid request.");
        }

        $model = $this->findByModel($postParams['groupGuid']);

        $userModel = \common\models\User::findById($postParams['userId']);
        if ($userModel === NULL) {
            throw new \components\exceptions\AppException("Sorry, You are trying to selected user doesn't exists or deleted.");
        }

        try {
            $params = [
                'groupId' => $model->id, 
                'networkId' => $this->networkId,
                'notNullGroupId' => true,
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ];
            $userConnection = \common\models\UserRole::findByUserId($userModel['id'], $params);
            if (!empty($userConnection)) {
                $userConnection->delete();
            }
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }

        return \components\Helper::outputJsonResponse(['success' => 1]);
    }

    /** /add-permision is being used in /auth-item/update */ 
    public function actionAddPermission()
    {
        $postParams = Yii::$app->request->post();
        if (empty($postParams['permission']) || empty($postParams['guid'])) {
            throw new \components\exceptions\AppException("Invalid request.");
        }

        $model = AuthItem::findByGuid($postParams['guid'], ['type' => AuthItem::TYPE_ROLE]);
        if (empty($model)) {
            throw new \components\exceptions\AppException("Sorry, You are trying to role doesn't exists or deleted.");
        }

        $auth = Yii::$app->authManager;
        $permission = $auth->getPermission($postParams['permission']);
        if(empty($permission)) {
            $permission = $auth->createPermission($postParams['permission']);
            $auth->add($permission);
        }

        $role = $auth->getRole($model['name']);
        if ($auth->hasChild($role, $permission)) {
            // Revoke Permission
            $auth->removeChild($role, $permission);
        } else {
            // Add Permission
            $auth->addChild($role, $permission);
        }

        return \components\Helper::outputJsonResponse(['success' => 1]);
    }

    /** Code not usable as Group table/model does not exist */
    protected function findByModel($guid)
    {
        $model = Group::findByGuid($guid, ['networkId' => $this->networkId, 'resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
        if ($model === NULL) {
            throw new \components\exceptions\AppException("Sorry, You are trying to access group doesn't exists or deleted.");
        }
        return $model;
    }

}
