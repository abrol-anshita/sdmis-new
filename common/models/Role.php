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

        if (isset($params['name'])) {
            $modelAQ->andWhere('role.name =:name', [':name' => $params['name']]);
        }

        return (new caching\ModelCache)->getOrSetByParams($modelAQ, $params);
    }

}
