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
use common\models\base\Role as BaseRole;

/**
 * Description of Role Cache Model its inherit  the property and behavoiur of base Role Model
 */
class Role extends BaseRole
{
    CONST ROLE_ADMIN = 1;
    
    const STATUS_ACTIVE = 1;
    const STATUS_INACTIVE = 0;
    
    const PREFIX_ROLES = [1];
    
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            \components\behaviors\GuidBehavior::className()
        ];
    }
    
    public static function getRoles()
    {
        $rolesArr = [];
        $rolesModel = self::findByParams(['resultCount' => caching\ModelCache::RETURN_ALL]);
        if ($rolesModel !== NULL) {
            foreach ($rolesModel as $role) {
                $rolesArr[$role['id']] = $role['name'];
            }
        }
        return $rolesArr;
    }

    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public static function findByGuid($guid, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }

    private static function findByParams($params = [])
    {
        $modelAQ = self::find();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        else {
            $modelAQ->select('role.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere('role.id =:id', [':id' => $params['id']]);
        }
        if (isset($params['guid'])) {
            $modelAQ->andWhere('role.guid =:guid', [':guid' => $params['guid']]);
        }

        if (isset($params['name'])) {
            $modelAQ->andWhere('role.name =:name', [':name' => $params['name']]);
        }
        
        if(isset($params['prefixRole'])) {
            $modelAQ->andFilterWhere(['NOT IN', 'role.id', self::PREFIX_ROLES]);
        }
        

        return (new caching\ModelCache)->getOrSetByParams($modelAQ, $params);
    }

}
