<?php

namespace common\components;

use Yii;
use common\models\Role;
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
        if ($this->hasSuperAdminUser()) {
            return TRUE;
        }
        return ($this->getIdentity()->role_id === Role::ROLE_ADMIN) ? TRUE : FALSE;
    }

    public function hasExamCenterUser()
    {
        if ($this->hasSuperAdminUser()) {
            return TRUE;
        }
        return ($this->getIdentity()->role_id == Role::ROLE_EXAMCENTER) ? TRUE : FALSE;
    }

    public function hasSuperAdminUser()
    {
        return ($this->getIdentity()->role_id == Role::ROLE_SUPERADMIN) ? TRUE : FALSE;
    }

    public function hasExaminerUser()
    {
        if ($this->hasSuperAdminUser()) {
            return TRUE;
        }
        return ($this->getIdentity()->role_id == Role::ROLE_EXAMINER) ? TRUE : FALSE;
    }

    public function hasRegionalCenterUser()
    {
        if ($this->hasSuperAdminUser()) {
            return TRUE;
        }
        return ($this->getIdentity()->role_id == Role::ROLE_REGIONALCENTER) ? TRUE : FALSE;
    }

    public function hasMPDDUser()
    {
        if ($this->hasSuperAdminUser()) {
            return TRUE;
        }
        return ($this->getIdentity()->role_id == Role::ROLE_MPDD) ? TRUE : FALSE;
    }

    public function hasAccountantUser()
    {
        if ($this->hasSuperAdminUser()) {
            return TRUE;
        }
        return ($this->getIdentity()->role_id == Role::ROLE_ACCOUNTANT) ? TRUE : FALSE;
    }

    public function hasOnDemandUser()
    {
        if ($this->hasSuperAdminUser()) {
            return TRUE;
        }
        return ($this->getIdentity()->role_id == Role::ROLE_ONDEMAND) ? TRUE : FALSE;
    }
    
    public function hasVerifierUser()
    {
        if ($this->hasSuperAdminUser()) {
            return TRUE;
        }
        return ($this->getIdentity()->role_id == Role::ROLE_VERIFIER) ? TRUE : FALSE;
    }
    
    public function hasMakerUser()
    {
        if ($this->hasSuperAdminUser()) {
            return TRUE;
        }
        return ($this->getIdentity()->role_id == Role::ROLE_MAKER) ? TRUE : FALSE;
    }

}
