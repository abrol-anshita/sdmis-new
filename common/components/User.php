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
    private $superAdminRoleId = 1;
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

    private function hasSuperAdminUser()
    {
        return ($this->getIdentity()->role_id === $this->superAdminRoleId) ? TRUE : FALSE;
    }

}
