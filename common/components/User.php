<?php

namespace common\components;

use Yii;
use yii\helpers\ArrayHelper;

/**
 * Description of User
 *
 * @author Pawan Kumar
 */
class User extends \yii\web\User
{

    private $_userModules;

    public function hasModulePermission($module)
    {
        if ($this->hasSuperAdminUser()) {
            return TRUE;
        }

        if ($this->_userModules === NULL) {
            $params = [
                'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
            ];
            $userPermission = \common\models\UserPermission::findByUserId($this->getId(), $params);
            if ($userPermission !== NULL) {
                $this->_userModules = ArrayHelper::getColumn($userPermission, 'permission_name');
            }
        }

        return ArrayHelper::isIn($module, $this->_userModules);
    }

    public function hasAdminUser()
    {
        $roleModel = \common\models\Role::getAdminRole();
        if ($roleModel == NULL) {
            return FALSE;
        }
        $roleIds = ArrayHelper::getColumn($roleModel, 'id');
        
        return ArrayHelper::isIn($this->getIdentity()->role_id, $roleIds) ? TRUE : FALSE;
    }

    public function hasExamCenterUser()
    {
        $roleModel = \common\models\Role::getExamCenterRole();
        if ($roleModel == NULL) {
            return FALSE;
        }
        return ($this->getIdentity()->role_id == $roleModel['id']) ? TRUE : FALSE;
    }

    public function hasSuperAdminUser()
    {
        $roleModel = \common\models\Role::getSuperAdminRole();
        if ($roleModel == NULL) {
            return FALSE;
        }
        return ($this->getIdentity()->role_id == $roleModel['id']) ? TRUE : FALSE;
    }

}
