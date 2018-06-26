<?php

namespace common\models;

use Yii;
use common\models\base\Role as BaseRole;

/**
 * Description of Role
 *
 * @author Pawan Kumar 
 */
class Role extends BaseRole
{
    const ROLE_ADMIN = 'Admin';
    const ROLE_EXAMCENTER = 'ExamCenter';
    const ROLE_SUPERADMIN = 'SuperAdmin';
    const ROLE_REGIONALCENTER = 'RegionalCenter';
    const ROLE_ONDEMAND = 'OnDemand';
    const ROLE_EXAMINER = 'Examiner';
    const ROLE_ACCOUNTNAT = 'Accountant';
    const ROLE_MPDD = 'MPDD';
    
    const RESERVED_ROLE = [
        'SuperAdmin', 'Admin', 'RegionalCenter', 'OnDemand', 'ExamCenter', 'Examiner', 'Accountant', 'MPDD'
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
            ['name', 'match', 'pattern' => '/^[A-Za-z0-9_]+$/u', 'message' => 'Role can contain only alphanumeric characters',]
        ];

        return \yii\helpers\ArrayHelper::merge($baseRules, $myRules);
    }

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_on'],
                ],
            ],
            \components\behaviors\GuidBehavior::className()
        ];
    }

    private static function findByParams($params = [])
    {
        $modelAQ = self::find();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        else {
            $modelAQ->select(self::tableName() . '.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere(self::tableName() . '.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere(self::tableName() . '.guid =:guid', [':guid' => $params['guid']]);
        }

        if (isset($params['name'])) {
            $modelAQ->andWhere(self::tableName() . '.name =:name', [':name' => $params['name']]);
        }
        
        if (isset($params['inRole'])) {
            $modelAQ->andWhere(['IN', 'role.name', $params['inRole']]);
        }
        
        if (isset($params['superAdmin']) && $params['superAdmin'] == FALSE) { 
            $modelAQ->andWhere(self::tableName() . ".name !='superAdmin'");
        }

        return (new caching\ModelCache)->getOrSetByParams($modelAQ, $params);
    }
    
    public static function getRoles($params =[])
    {
       return self::findByParams(\yii\helpers\ArrayHelper::merge(['resultCount' => caching\ModelCache::RETURN_ALL], $params)); 
    }
    
    public static function getRole($name, $params =[])
    {
       return self::findByParams(\yii\helpers\ArrayHelper::merge(['name' => $name], $params)); 
    }
    
    public static function findById($id, $params =[])
    {
       return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params)); 
    }
    public static function findByGuid($guid, $params =[])
    {
       return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params)); 
    }

    public function saveRole()
    {
        try {
            $model = new Role;
            $model->isNewRecord = TRUE;
            $model->attributes = $this->attributes;
            $model->save();
        }
        catch (\Exception $ex) {
            throw $ex;
        }
        return TRUE;
    }

    public function createReservedRoles()
    {
        foreach (self::RESERVED_ROLE as $role) {
            try {
                if (empty(self::getRole($role))) {
                    self::saveRole($role);
                }
            }
            catch (\Exception $ex) {
                throw $ex;
            }
        }

        return TRUE;
    }
    
    public static function getSuperAdminRole()
    {
        return self::findByParams(['name' => self::ROLE_SUPERADMIN]);
    }
    
    public static function getExamCenterRole()
    {
        return self::findByParams(['name' => self::ROLE_EXAMCENTER]);
    }
    
    public static function getAdminRole()
    {
        return self::findByParams(['inRole' => [self::ROLE_ADMIN, self::ROLE_SUPERADMIN], 'resultCount' => caching\ModelCache::RETURN_ALL]);
    }
    
    public static function rolesArr()
    {
        return [
            self::ROLE_EXAMCENTER => self::ROLE_EXAMCENTER,
            self::ROLE_REGIONALCENTER => self::ROLE_REGIONALCENTER,
            self::ROLE_ONDEMAND => self::ROLE_ONDEMAND,
            self::ROLE_EXAMINER => self::ROLE_EXAMINER,
            self::ROLE_ACCOUNTNAT => self::ROLE_ACCOUNTNAT,
            self::ROLE_MPDD => self::ROLE_MPDD
        ];
    }

}
