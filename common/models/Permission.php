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
    const ACCOUNT_HEAD = 'ACCOUNT_HEAD';
    const ACCOUNT_HEAD_DETAIL = 'ACCOUNT_HEAD_DETAIL';
    const ADDRESS_EXPORT = 'ADDRESS_EXPORT';
    const BANNER = 'BANNER';
    const BLOCK = 'BLOCK';
    const BLOCK_DATE = 'BLOCK_DATE';
    const BOARD = 'BOARD';
    const CALENDAR = 'CALENDAR';
    const COURSE = 'COURSE';
    const COURSE_GROUP = 'COURSE_GROUP';
    const COURSE_GROUP_SUBJECT = 'COURSE_GROUP_SUBJECT';
    const COURSE_MEDIUM = 'COURSE_MEDIUM';
    const ESERVICE = 'ESERVICE';
    const ESERVICE_DETAIL = 'ESERVICE_DETAIL';
    const EVENT = 'EVENT';
    const EXPORT = 'EXPORT';
    const FEES = 'FEES';
    const FEE_DETAIL = 'FEE_DETAIL';
    const LOCATION = 'LOCATION';
    const LOG_STUDENT = 'LOG_STUDENT';
    const ROLE = 'ROLE';
    const STREAM = 'STREAM';
    const MEDIUM = 'MEDIUM';
    const SUBJECT = 'SUBJECT';
    const USER = 'USER';
    const PERMISSION = 'PERMISSION';
    const LISTTYPE = 'LISTTYPE';
    const EXISTING_STUDENT = 'EXISTING_STUDENT';
    const MEDIA = 'Media';
    
    
    const STUDENT = 'STUDENT';
    const ADD_EDIT_STUDENT = 'ADD_EDIT_STUDENT';
    const DELETE_STUDENT = 'DELETE_STUDENT';
    
    const EXAM_CENTER = 'EXAM_CENTR';
    const ADD_EDIT_EXAM_CENTER = 'ADD_EDIT_EXAM_CENTER';
    const DELETE_EXAM_CENTER = 'DELETE_EXAM_CENTER';
    
    CONST REGIONAL_CENTER = 'REGIONAL_CENTER';
    CONST ADD_EDIT_REGIONAL_CENTER = 'ADD_EDIT_REGIONAL_CENTER';
    CONST DELETE_REGIONAL_CENTER = 'DELETE_REGIONAL_CENTER';
    
    const STUDY_CENTER = 'STUDY_CENTER';
    const ADD_EDIT_STUDY_CENTER = 'ADD_EDIT_STUDY_CENTER';
    const IMPORT_STUDY_CENTER = 'IMPORT_STUDY_CENTER';
    
    
    
    
    const STUDENT_ESERVICE = 'STUDENT_ESERVICE';
    
    const AWARD_ENTRY = 'AWARD_ENTRY';
    const IMPORT_AWARD_ENTRY = 'IMPORT_AWARD_ENTRY';

    const SUBJECT_EXPERT = 'SUBJECT_EXPERT';
    const ADD_EDIT_SUBJECT_EXPERT = 'ADD_EDIT_SUBJECT_EXPERT';
    const DELETE_SUBJECT_EXPERT = 'DELETE_SUBJECT_EXPERT';

   
   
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

    public static function coreModules()
    {
        return [
            
            self::ACADEMIC_YEAR => 'Academic Year',
            self::BLOCK => 'Block',
            self::BLOCK_DATE => 'Block Dates',
            self::BOARD => 'Board',
            self::COURSE => 'Course',
            self::COURSE_GROUP => 'Course Group',
            self::COURSE_GROUP_SUBJECT => 'Course Group Subject',
            self::LOCATION => 'Location',
            self::STREAM => 'Stream',
            self::MEDIUM => 'Medium',
            self::SUBJECT => 'Subject',
            self::USER => 'User',
            self::PERMISSION => 'Permission',
            self::LISTTYPE => 'List Type',
            self::EXISTING_STUDENT => 'Existing Student',
            self::ESERVICE => 'E-service',
            self::ESERVICE_DETAIL => 'E-Service Detail'
        ];
    }
    
    public static function extendedPermission()
    {
        return [
            self::STUDENT => 'Student',
            self::EXAM_CENTER => 'Exam Center',
            self::REGIONAL_CENTER => 'Regional Center',
            self::STUDY_CENTER => 'Study Center',
            self::FEES => 'Fees',
            self::STUDENT_ESERVICE =>'Student Eservices',
            self::AWARD_ENTRY => 'Award Entry'
        ];
    }

}
