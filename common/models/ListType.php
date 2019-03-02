<?php

namespace common\models;

use Yii;
use common\models\base\ListType as BaseListType;

/**
 * Description of ListType
 *
 * @author Pawan Kumar
 */
class ListType extends BaseListType
{
    const ANNUAL_FAMILY_INCOME = 'ANNUAL_FAMILY_INCOME';
    const CATEGORY = 'CATEGORY';
    const DISABILITY = 'DISABILITY';
    const DISADVANTAGED_GROUP = 'DISADVANTAGED_GROUP';
    const ECONOMICALLY_BACKWORDS = 'ECONOMICALLY_BACK';
    const EDUCATIONAL_QUALIFICATION = 'EDUCATIONAL_QUAL';
    const EMPLOYMENT = 'EMPLOYMENT';
    const CURRICULAR = 'CURRICULAR';
    const GEOGRAPHICAL_AREA = 'GEOGRAPHICAL_AREA';
    const MOTHER_TONUGE = 'MOTHER_TONUGE';
    const NATIONALITY = 'NATIONALITY';
    const RELIGION = 'RELIGION';
    const RESIDENCE_PLACE = 'RESIDENCE_PLACE';
    const PASSING_YEAR = 'PASSING_YEAR';
    const ORPHAN = 'ORPHAN';
    const EX_SERVICEMAN = 'EX_SERVICEMAN';
    const PART_ADMISSION = 'PART_ADMISSION';
    const PREVIOUS_QUAL = 'PREVIOUS_QUAL';
    
    const IS_DELETED_YES = 1;
    const IS_DELETED_NO = 0;
    
    const PART_ADMISSION_YES = 131;
    const PART_ADMISSION_NO = 130;
    const GENERAL_CATEGORY = 1;
    const OBC_CATEGORY = 4;
    const DISABILITY_NOT_APPLICABLE = 33;
    const DISADVANTAGE_GROUP_NOT_APPLICABLE = 26;
    const PREV_QUAL_X = 132;
    const PREV_QUAL_XII = 134;
    const PREV_QUAL_MORE_XII = 135;
    const PREV_QUAL_XI = 133;
    
    const DISABILITY_VISUAL_IMPAIRMENT = 34;
    const DISABILITY_MULTIPLE_DISABILITIES = 39;
    const DISABIITY_CEREBRAL_PALSY = 40;
    const DISABILITY_AUTISM = 42;
    const DISABILITY_MENTALLY_RETARDATION = 37;
    
    
    const RESULT_TYPE_PASS = 'PASS';
    const RESULT_TYPE_IMPROVEMENT = 'IMPROVEMENT';
    const RESULT_TYPE_FAIL = 'FAIL';
    const RESULT_TYPE_ABSENT = 'ABSENT';

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['modified_on', 'created_on'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['modified_on'],
                ],
            ],
            \components\behaviors\GuidBehavior::className(),
            \components\behaviors\ModelCacheBehavior::className()
        ];
    }
    
    private static function findByParams($params = [])
    {
        $modelAQ = self::find();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        else {
            $modelAQ->select('list_type.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere('list_type.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere('list_type.guid =:guid', [':guid' => $params['guid']]);
        }

        if (isset($params['type'])) {
            $modelAQ->andWhere('list_type.type =:type', [':type' => $params['type']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }
    
    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public static function findByGuid($guid, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }

    public static function findByListType($type, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['type' => $type], $params));
    }
    
    public static function getTypeList()
    {
        return [
            self::ANNUAL_FAMILY_INCOME => 'Annual Family Income',
            self::CATEGORY => 'Category',
            self::DISABILITY => 'Disability',
            self::DISADVANTAGED_GROUP => 'Disadvantaged Group',
            self::ECONOMICALLY_BACKWORDS => 'Economically Backwords',
            self::EDUCATIONAL_QUALIFICATION => 'Educational Qualification',
            self::CURRICULAR => 'Extra Curricular',
            self::EMPLOYMENT => 'Employment',
            self::GEOGRAPHICAL_AREA => 'Geographical Area',
            self::MOTHER_TONUGE => 'Mother Tonuge',
            self::NATIONALITY => 'Nationality',
            self::RELIGION => 'Religion',
            self::RESIDENCE_PLACE => 'Residence Place',
            self::PASSING_YEAR => 'Passing Year',
            self::ORPHAN => 'Orphan',
            self::EX_SERVICEMAN => 'Ex-Serviceman',
            self::PART_ADMISSION => 'Part Admission',
            self::PREVIOUS_QUAL => 'Previous Qualification',
        ];
    }
    
    public static function getListTypeDropdown($type = NULL, $params = [])
    {
        $queryParams = [
            'selectCols' => [
                'list_type.id', 'list_type.name'
            ],
            'status' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
            'isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO,
            'type' => $type,
            'forceCache' => TRUE,
            'resultCount' => caching\ModelCache::RETURN_ALL,
        ];
        $listModel = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        $list = \yii\helpers\ArrayHelper::map($listModel, 'id', 'name');
        if($type == \common\models\ListType::PREVIOUS_QUAL && isset($params['courseCode']) && !empty($params['courseCode'])){
            if($params['courseCode'] != \common\models\Course::SENIOR_SECONDARY){
//                unset($list[132]);
                unset($list[133]);
                unset($list[134]);
            }
            krsort($list);
        }
        return $list;
    }

    public static function getDisabilityDropdown($params = [])
    {
        $queryParams = [
            'selectCols' => [
                'list_type.id', 'list_type.name'
            ],
            'status' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
            'isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO,
            'type' => self::DISABILITY,
            'resultCount' => 'all',
        ];
        $listModel = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        $list = [];
        if ($listModel !== NULL) {
            foreach ($listModel as $value) {
                $list[$value['id']] = $value['name'];
            }
        }
       
        return $list;
    }
    
    public static function getListTypeName($id, $params = [])
    {
        if(empty($id)){
            return '';
        }
        $data = self::findById($id, $params);
        if(!empty($data)){
            return $data['name'];
        }
        
        return 'Invalid Value';
    }
    
    
    public static function getAllLists($params = [])
    {
        $queryParams = [
            'selectCols' => [
                'list_type.id', 'list_type.name'
            ],
            'status' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
            'isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO,
            'resultCount' => 'all',
        ];
        $listModel = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        $list = [];
        if ($listModel !== NULL) {
            foreach ($listModel as $value) {
                $list[$value['id']] = $value['name'];
            }
        }
       
        return $list;
    }
    
    public static function getResultType()
    {
        return [
            self::RESULT_TYPE_PASS,
            self::RESULT_TYPE_IMPROVEMENT,
            self::RESULT_TYPE_FAIL
        ];
    }
    
    public static function getResultTypeDropdown($key = null)
    {
        $list =  [
            self::RESULT_TYPE_PASS => 'Pass',
            self::RESULT_TYPE_IMPROVEMENT => 'Improvement',
            self::RESULT_TYPE_FAIL => 'Fail'
        ];
        
        return isset($list[$key]) ? $list[$key] : $list;
    }

}
