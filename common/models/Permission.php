<?php

namespace common\models;

use Yii;
use common\models\base\Permission as BasePermission;

/**
 * Description of Permission
 *
 * @author Pawan Kumar
 */
class Permission extends BasePermission
{
    const ACADEMIC_YEAR = 'ACADEMIC_YEAR';
    const BLOCK = 'BLOCK';
    const BLOCK_DATE = 'BLOCK_DATE';
    const BOARD = 'BOARD';
    const COURSE = 'COURSE';
    const COURSE_GROUP = 'COURSE_GROUP';
    const COURSE_GROUP_SUBJECT = 'COURSE_GROUP_SUBJECT';
    const LOCATION = 'LOCATION';
    const ROLE = 'ROLE';
    const STREAM = 'STREAM';
    const STUDY_CENTER = 'STUDY_CENTER';
    const MEDIUM = 'MEDIUM';
    const FEES = 'FEES';
    const FEE_DETAIL = 'FEE_DETAIL';
    const SUBJECT = 'SUBJECT';
    const USER = 'USER';
    const PERMISSION = 'PERMISSION';
    const LISTTYPE = 'LISTTYPE';

    const ADD_ACADEMIC_YEAR = 'ADD_ACADEMIC_YEAR';
    const EDIT_ACADEMIC_YEAR = 'EDIT_ACADEMIC_YEAR';
    const DELETE_ACADEMIC_YEAR = 'DELETE_ACADEMIC_YEAR';
    
    const ADD_BOARD = 'ADD_BOARD';
    const EDIT_BOARD = 'EDIT_BOARD';
    const DELETE_BOARD = 'DELETE_BOARD';
    
    const ADD_COURSE = 'ADD_COURSE';
    const EDIT_COURSE = 'EDIT_COURSE';
    const DELETE_COURSE = 'DELETE_COURSE';
    
    const ADD_COURSE_GROUP = 'ADD_COURSE_GROUP';
    const EDIT_COURSE_GROUP = 'EDIT_COURSE_GROUP';
    const DELETE_COURSE_GROUP = 'DELETE_COURSE_GROUP';
    
    const ADD_COURSE_GROUP_SUBJECT = 'ADD_COURSE_GROUP_SUBJECT';
    const EDIT_COURSE_GROUP_SUBJECT = 'EDIT_COURSE_GROUP_SUBJECT';
    const DELETE_COURSE_GROUP_SUBJECT = 'DELETE_COURSE_GROUP_SUBJECT';

    const ADD_COURSE_SUBJECT = 'ADD_COURSE_SUBJECT';
    const EDIT_COURSE_SUBJECT = 'EDIT_COURSE_SUBJECT';
    const DELETE_COURSE_SUBJECT = 'DELETE_COURSE_SUBJECT';

    const ADD_STREAM = 'ADD_STREAM';
    const EDIT_STREAM = 'EDIT_STREAM';
    const DELETE_STREAM = 'DELETE_STREAM';

    const ADD_MEDIUM = 'ADD_MEDIUM';
    const EDIT_MEDIUM = 'EDIT_MEDIUM';
    const DELETE_MEDIUM = 'DELETE_MEDIUM';
    
    const ADD_FEES = 'ADD_FEES';
    const EDIT_FEES = 'EDIT_FEES';
    const DELETE_FEES = 'DELETE_FEES';
    
    const ADD_FEE_DETAIL = 'ADD_FEE_DETAIL';
    const EDIT_FEE_DETAIL = 'EDIT_FEE_DETAIL';
    const DELETE_FEE_DETAIL = 'DELETE_FEE_DETAIL';

    const ADD_SUBJECT = 'ADD_SUBJECT';
    const EDIT_SUBJECT = 'EDIT_SUBJECT';
    const DELETE_SUBJECT = 'DELETE_SUBJECT';

    const ADD_PERMISSION = 'ADD_PERMISSION';
    const EDIT_PERMISSION = 'EDIT_PERMISSION';
    const DELETE_PERMISSION = 'DELETE_PERMISSION';

    const ADD_BLOCK = 'ADD_BLOCK';
    const EDIT_BLOCK = 'EDIT_BLOCK';
    const DELETE_BLOCK = 'DELETE_BLOCK';
    
    const ADD_BLOCK_DATE = 'ADD_BLOCK_DATE';
    const EDIT_BLOCK_DATE = 'EDIT_BLOCK_DATE';
    const DELETE_BLOCK_DATE = 'DELETE_BLOCK_DATE';

    const ADD_USER = 'ADD_USER';
    const EDIT_USER = 'EDIT_USER';
    const DELETE_USER = 'DELETE_USER';
    const DELETE_STUDENT = 'DELETE_STUDENT';
    
    private static function findByParams($params = [])
    {
        $modelAQ = self::find();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        else {
            $modelAQ->select(self::tableName() . '.*');
        }

        if (isset($params['name'])) {
            $modelAQ->andWhere(self::tableName() . '.permission_name =:name', [':name' => $params['name']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }
    
    public static function getPermissionName($name)
    {
        return self::findByParams(['name' => $name]);
    }
    
    public static function reservedConstants()
    {
        return [
            'afterDelete','afterFind','afterInsert','afterRefresh','afterUpdate','afterValidate','beforeDelete','beforeInsert','beforeUpdate','beforeValidate','EVENT', 'OP', 'init','default'
        ];
    }
    
    public static function savePermissions()
    {
        try {
            $class = new \ReflectionClass('common\models\Permission');
            $constantList = $class->getConstants();
            foreach ($constantList as $constant) {
                $words = explode('_', $constant);
                if (isset($words[0]) && \yii\helpers\ArrayHelper::isIn($words[0], self::reservedConstants())) {
                    continue;
                }
                
                $permissionModel = self::getPermissionName($constant);
                if($permissionModel == NULL) {
                    $permissionModel = new Permission;
                    $permissionModel->isNewRecord = TRUE;
                    $permissionModel->permission_name = $constant;
                    $permissionModel->save();
                }  
            }
        }
        catch (\Exception $ex) {
            throw $ex;
        }
        return TRUE;
    }

}
