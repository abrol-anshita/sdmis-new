<?php

/* 
 * @link http://www.ideoris.com.au
 * @copyright Copyright (c) 2016 Ideoris Pty Ltd.
 * @license http://www.yiiframework.com/license/
 * @version Role.php $27-04-2016  17:11:16$
 * 
 * @author Pawan Kumar
 */

namespace common\models;

use Yii;
use common\models\base\AuthItem as BaseAuthItem;

/**
 * Description of Role Cache Model its inherit  the property and behavoiur of base Role Model
 */
class AuthItem extends BaseAuthItem
{

    CONST TYPE_ROLE = 1;
    const RESERVED_ROLE = [
        'SuperAdmin', 'Admin','RegionalCenter', 'OnDemand', 'ExamCenter','Examiner', 'Accountant', 'MPDD'
    ];

    /**
     * @inheritdoc
     */
    public function rules()
    {
        $baseRules = parent::rules();

        $myRules = [
            ['name', 'required'],
            [['name'], 'unique'],
            ['type', 'default', 'value' => self::TYPE_ROLE],
            ['name', 'match', 'pattern' => '/^[A-Za-z0-9_]+$/u', 'message' => 'Role can contain only alphanumeric characters',]
        ];

        return \yii\helpers\ArrayHelper::merge($baseRules, $myRules);
    }

    public function saveRole()
    {
        try {
            $addedRole = Yii::$app->authManager->createRole($this->name);
            \Yii::$app->authManager->add($addedRole);
        }
        catch (\Exception $ex) {
            throw $ex;
        }
        return TRUE;
    }
    
    public static function getRoles()
    {
        $roleList = [];
        $roles = Yii::$app->authManager->getRoles();
        if (!empty($roles)) {
            foreach ($roles as $role) {
                $roleList[$role->name] = $role->name;
            }
        }
        return $roleList;
    }
    
    public function createReservedRoles()
    {
        foreach (self::RESERVED_ROLE as $role) {
            try {
                $authRole = Yii::$app->authManager->getRole($role);
                if (empty($authRole)) {
                    $addedRole = Yii::$app->authManager->createRole($this->name);
                    \Yii::$app->authManager->add($addedRole);
                }
            }
            catch (\Exception $ex) {
                throw $ex;
            }
        }

        return TRUE;
    }

}
