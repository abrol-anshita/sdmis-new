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
    const AGNIVEER_BATCH_NUMBER = 'AGNIVEER_BATCH';
    const EX_SERVICEMAN = 'EX_SERVICEMAN';
    const PART_ADMISSION = 'PART_ADMISSION';
    const PREVIOUS_QUAL = 'PREVIOUS_QUAL';
    const DASH_NOTIFICATION = 'DASH_NOTIFICATION';
    const AGNIVEER_NAVY = 'AGNIVEER_NAVY';
    const AGNIVEER_AIRFORCE = 'AGNIVEER_AIRFORCE';
    const AI_STATUS_INACTIVE_REASON = 'AI_STATUS_INACTIVE_REASON';
    const AI_STATUS_ACTIVE_REASON = 'AI_STATUS_ACTIVE_REASON';
    const AI_STATUS_DISACCREDIT_REASON = 'AI_STATUS_DISACCREDIT_REASON';
    const IS_DELETED_YES = 1;
    const IS_DELETED_NO = 0;
    const IS_PART_ADMISSION_YES = 1;
    const IS_PART_ADMISSION_NO = 0;
    
    const PART_ADMISSION_YES = 131;
    const PART_ADMISSION_NO = 130;
    const GENERAL_CATEGORY = 1;
    const SC_CATEGORY = 2;
    const ST_CATEGORY = 3;
    const OBC_CATEGORY = 4;
    const DISABILITY_NOT_APPLICABLE = 33;
    const DISADVANTAGE_GROUP_NOT_APPLICABLE = 26;
    const DISADVANTAGE_GROUP_STREET_CHILDREN = 30;
    const DISADVANTAGE_GROUP_WORKING_CHILDREN = 27;
    const DISADVANTAGE_GROUP_RURAL_WOMEN = 28;
    const DISADVANTAGE_GROUP_SLUM_DWELLERS = 29;
    
    const NO_SCHOOLING = 122;
    const PREV_QUAL_I = 181;
    const PREV_QUAL_II = 182;
    const PREV_QUAL_III = 183;
    const PREV_QUAL_IV = 184;
    const PREV_QUAL_V = 123;
    const PREV_QUAL_VI = 124;
    const PREV_QUAL_VII = 125;
    const PREV_QUAL_VIII = 126;
    const PREV_QUAL_IX = 127;
    const PREV_QUAL_X = 132;
    const PREV_QUAL_XII = 134;
    const PREV_QUAL_MORE_XII = 135;
    const PREV_QUAL_XI = 133;
    
    const DISABILITY_VISUAL_IMPAIRMENT = 34;
    const DISABILITY_HEARING_IMPAIRMENT = 35; 
    const DISABILITY_MULTIPLE_DISABILITIES = 39;
    const DISABIITY_CEREBRAL_PALSY = 40;
    const DISABILITY_AUTISM = 42;
    const DISABILITY_MENTALLY_RETARDATION = 37;
    
    const RESULT_SUBJECT_PASS = 'SUB_PASS';
    const RESULT_SUBJECT_FAIL = 'SUB_FAIL';
    const RESULT_SUBJECT_ABSENT = 'SUB_ABSENT';
    
    const RESULT_PREV_PASSED = 'RES_PREV_PASSED';
    const RESULT_PENALTY_TAG = 'RES_PENALTY_TAG';
    
    const FINAL_RESULT_PASS = 'RES_PASS';
    const FINAL_RESULT_FAIL = 'RES_FAIL';
    const FINAL_RESULT_RW_RL = 'RES_RW_RL';
    const FINAL_RESULT_PASSED_APPREARED = 'RES_PASSED_APPEARED';
    const FINAL_RESULT_ADD_EXAM = 'RES_ADDITIONAL_EXAM';

    const ORPHAN_NOT_APPLICABLE = 117;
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
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['type', 'name', 'description','display_order']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'type' => 'cleanEncodeUTF8',
                        'name' => 'cleanEncodeUTF8',
                        'description' => 'cleanEncodeUTF8',
                        'display_order' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'type' => 'cleanEncodeUTF8',
                        'name' => 'cleanEncodeUTF8',
                        'description' => 'cleanEncodeUTF8',
                        'display_order' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
            \components\behaviors\GuidBehavior::className(),
            \components\behaviors\ModelCacheBehavior::className()
        ];
    }
    
    public function afterSave($insert, $changedAttributes)
    {
        (new caching\ModelCache(self::className(), ['forceCache' => true]))->removeModelCache();
        return parent::afterSave($insert, $changedAttributes);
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

        if (isset($params['name'])) {
            $modelAQ->andWhere('list_type.name =:name', [':name' => $params['name']]);
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere('list_type.guid =:guid', [':guid' => $params['guid']]);
        }

        if (isset($params['type'])) {
            $modelAQ->andWhere('list_type.type =:type', [':type' => $params['type']]);
        }
        
        if (isset($params['inType'])) {
            $modelAQ->andWhere(['IN', 'list_type.type', $params['inType']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    /***
     * Get all data from table
     */
    public static function getAll($params = [])
    {
        $queryParams = \yii\helpers\ArrayHelper::merge([
            'resultCount' => 'all',
        ],$params);
        return self::findByParams($queryParams);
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
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['type' => $type, 'resultCount' => caching\ModelCache::RETURN_ALL], $params));
    }
    
    public static function findByMultiListType($type, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['inType' => $type], $params));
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
            self::DASH_NOTIFICATION => 'Dashboard Notificaiton',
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
            'orderBy' => ['list_type.display_order' => SORT_ASC],
            'forceCache' => true
        ];
        $listModel = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        $list = \yii\helpers\ArrayHelper::map($listModel, 'id', 'name');
        if($type == \common\models\ListType::PREVIOUS_QUAL && isset($params['courseCode']) && !empty($params['courseCode'])){
            if($params['courseCode'] == \common\models\Course::SECONDARY){
//                unset($list[132]);
                unset($list[self::PREV_QUAL_XI]);
                unset($list[self::PREV_QUAL_XII]);
                unset($list[self::PREV_QUAL_MORE_XII]);
            }else if($params['courseCode'] == \common\models\Course::SENIOR_SECONDARY){
                unset($list[self::NO_SCHOOLING]);
                unset($list[self::PREV_QUAL_I]);
                unset($list[self::PREV_QUAL_II]);
                unset($list[self::PREV_QUAL_III]);
                unset($list[self::PREV_QUAL_IV]);
                unset($list[self::PREV_QUAL_V]);
                unset($list[self::PREV_QUAL_VI]);
                unset($list[self::PREV_QUAL_VII]);
                unset($list[self::PREV_QUAL_VIII]);
                unset($list[self::PREV_QUAL_IX]);
                unset($list[self::PREV_QUAL_MORE_XII]);
            }
        }
        return $list;
    }
    public static function getListTypeDropdownStream2Secondary($type = NULL, $params = [])
    {
        $queryParams = [
            'selectCols' => [
                'list_type.id', 'list_type.name'
            ],
            'status' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
            'isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO,
            'type' => $type,
            'id' => self::PREV_QUAL_X,
            'forceCache' => TRUE,
            'resultCount' => caching\ModelCache::RETURN_ALL,
            'orderBy' => ['list_type.display_order' => SORT_ASC],
            'forceCache' => true
        ];
        $listModel = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        $list = \yii\helpers\ArrayHelper::map($listModel, 'id', 'name');
        
        return $list;
    }

    public static function getListTypeDropdownStream2SrSecondary($type = NULL, $params = [])
    {
        $queryParams = [
            'selectCols' => [
                'list_type.id', 'list_type.name'
            ],
            'status' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
            'isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO,
            'type' => $type,
            'id' => self::PREV_QUAL_XII,
            'forceCache' => TRUE,
            'resultCount' => caching\ModelCache::RETURN_ALL,
            'orderBy' => ['list_type.display_order' => SORT_ASC],
            'forceCache' => true
        ];
        $listModel = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        $list = \yii\helpers\ArrayHelper::map($listModel, 'id', 'name');
        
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
            'forceCache' => true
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
            'forceCache' => true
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
            self::RESULT_SUBJECT_PASS,
            self::RESULT_SUBJECT_FAIL,
            self::RESULT_SUBJECT_ABSENT,
            self::RESULT_PREV_PASSED,
            self::RESULT_PENALTY_TAG,
            self::FINAL_RESULT_PASS,
            self::FINAL_RESULT_FAIL,
            self::FINAL_RESULT_RW_RL,
            self::FINAL_RESULT_PASSED_APPREARED,
            self::FINAL_RESULT_ADD_EXAM,
        ];
    }
    
    public static function getResultTypeDropdown($key = null)
    {
        $list =  [
            self::RESULT_SUBJECT_PASS => 'Subject Pass',
            self::RESULT_SUBJECT_FAIL => 'Subject Fail',
            self::RESULT_SUBJECT_ABSENT => 'Subject Absent',
            self::RESULT_PREV_PASSED => 'Prev Passed Subject',
            self::RESULT_PENALTY_TAG => 'Penalty Tag',
            self::FINAL_RESULT_PASS => 'Final Result Passed',
            self::FINAL_RESULT_FAIL => 'Final Result Failed',
            self::FINAL_RESULT_RW_RL => 'Final Result RW/RL',
            self::FINAL_RESULT_PASSED_APPREARED => 'Final Result Passed But Appreared',
            self::FINAL_RESULT_ADD_EXAM => 'Final Result Additional Exam',
        ];
        
        return isset($list[$key]) ? $list[$key] : $list;
    }
    
    public static function getDisadvantageGroupForSAIED()
    {
        return [
            self::DISADVANTAGE_GROUP_WORKING_CHILDREN,
            self::DISADVANTAGE_GROUP_RURAL_WOMEN,
            self::DISADVANTAGE_GROUP_SLUM_DWELLERS,
            self::DISADVANTAGE_GROUP_STREET_CHILDREN,
        ];
    }
        public static function getReligionDropdown($params = [])
    {
        $queryParams = [
            'selectCols' => [
                'list_type.id', 'list_type.name'
            ],
            'status' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
            'isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO,
            'type' => self::RELIGION,
            'resultCount' => 'all',
            'forceCache' => true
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
    public static function getAiStatusReasonDropdown($params = [])
    {
        $queryParams = [
            'selectCols' => [
                'list_type.id', 'list_type.name'
            ],
            'status' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
            'isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO,
            // 'type' => self::AI_STATUS_INACTIVE_REASON,
            'resultCount' => 'all',
            'forceCache' => true
        ];
        if (isset($params['type'])) {
            $queryParams['type'] = $params['type'];
        } elseif (isset($params['inType'])) {
            $queryParams['inType'] = $params['inType'];
        } else {
            $queryParams['inType'] = [self::AI_STATUS_ACTIVE_REASON, self::AI_STATUS_INACTIVE_REASON, self::AI_STATUS_DISACCREDIT_REASON];
        }
        $listModel = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        $list = [];
        if ($listModel !== NULL) {
            foreach ($listModel as $value) {
                $list[$value['id']] = $value['name'];
            }
        }
       
        return $list;
    }

    public static function getListTypeIdByName($name, $params = [])
    {
        if(empty($name)){
            return '';
        }
        $params['name'] = $name;
        $data = self::findByParams($params);
        if(!empty($data)){
            return $data['id'];
        }
        
        return null;
    }
}

