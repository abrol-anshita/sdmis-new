<?php

namespace common\models;

use Yii;
use common\models\base\Course as BaseCourse;

/**
 * Description of Course
 *
 * @author Azam
 */
class Course extends BaseCourse
{
    const SECONDARY = 2;
    const SENIOR_SECONDARY = 3;
    const CATEGORY_OBE = 2;
    const OBE_LEVEL_A = 11;
    const OBE_LEVEL_B = 21;
    const OBE_LEVEL_C = 31;
    const CATEGORY_ACADEMIC = 0;

    const BLEAP_SECONDARY = 'Secondary';
    const BLEAP_SENIOR_SECONDARY = 'Sr.Secondary';
    const ARMY_SENIOR_SECONDARY = '6';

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
                'attributes' => ['name','code','category','maximum_subjects','part_admission_maximum_subjects']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'name' => 'cleanEncodeUTF8',
                        'code' => 'cleanEncodeUTF8',
                        'category' => 'cleanEncodeUTF8',
                        'maximum_subjects' => 'cleanEncodeUTF8',
                        'part_admission_maximum_subjects' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'name' => 'cleanEncodeUTF8',
                        'code' => 'cleanEncodeUTF8',
                        'category' => 'cleanEncodeUTF8',
                        'maximum_subjects' => 'cleanEncodeUTF8',
                        'part_admission_maximum_subjects' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
            \components\behaviors\GuidBehavior::className()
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
        $tableName = self::tableName();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        else {
            $modelAQ->select($tableName.'.*');
        }

        if (isset($params['code'])) {
            if(is_array($params['code'])){
                $modelAQ->andWhere(['IN', $tableName.'.code', $params['code']]);
            } else {
                $modelAQ->andWhere($tableName.'.code =:code', [':code' => $params['code']]);
            }
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName.'.guid =:guid', [':guid' => $params['guid']]);
        }
        
        if (isset($params['category'])) {
            $modelAQ->andWhere($tableName.'.category =:category', [':category' => $params['category']]);
        }

        if (isset($params['inCategory'])) {
            $modelAQ->andWhere(['IN', 'category', $params['inCategory']]);
        }
        
        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findByGuid($guid, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }

    public static function findByCode($code, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['code' => $code], $params));
    }

    public static function getCourseDropdown($params = [])
    {
        $courses = self::findByParams([
            'isDeleted' => caching\ModelCache::IS_DELETED_NO,
            'status' => caching\ModelCache::IS_ACTIVE_YES,
            'resultCount' => caching\ModelCache::RETURN_ALL,
            'forceCache' => true
        ]);
        
        $course = [];
        foreach($courses as $list) {
            $course[$list['code']] = $list['name'];
        }
        
        return $course;
    }
    
    public static function getAllCourseDropdown($params = [])
    {
        $courses = self::findByParams([
            'isDeleted' => caching\ModelCache::IS_DELETED_NO,
            'resultCount' => caching\ModelCache::RETURN_ALL,
            'forceCache' => true
        ]);
        
        $course = [];
        foreach($courses as $list) {
            $course[$list['code']] = $list['name'];
        }
        //print_r($course);exit;
        return $course;
    }
    
    public static function getObeCourseDropdown($params = [])
    {
        $courses = self::findByParams([
            'category' => self::CATEGORY_OBE,
            'resultCount' => caching\ModelCache::RETURN_ALL,
            'forceCache' => true
        ]);
        
        $course = [];
        foreach($courses as $list) {
            $course[$list['code']] = $list['name'];
        }
        
        return $course;
    }
    
    public static function getProjectCourseDropdown($params = [])
    {
        $courses = self::findByParams([
            'inCategory' => [self::CATEGORY_OBE,self::CATEGORY_ACADEMIC],
            'resultCount' => caching\ModelCache::RETURN_ALL,
            'forceCache' => true
        ]);
        
        $course = [];
        foreach($courses as $list) {
            $course[$list['code']] = $list['name'];
        }
        
        return $course;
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
    
    public static function getCoursesList($params = [])
    {
        return self::findByParams($params);
    }
    
    public static function getNameByCode($code)
    {
        $data = self::findByCode($code, []);
        if(!empty($data)){
            return $data['name'];
        }
        return '';
    }

    public static function getBleapCourseNameByCode($code)
    {
        if ($code == self::SECONDARY) {
            return self::BLEAP_SECONDARY;
        } elseif($code == self::SENIOR_SECONDARY) {
            return self::BLEAP_SENIOR_SECONDARY;
        }
        return '';
    }
    
    public static function getCourseCodeByName($courseName)
    {
        $data = self::find()->where('name LIKE :query')
                ->addParams([':query'=> '%'.$courseName.'%'])->one();
        if(!empty($data)){
            return $data['code'];
        }
        return '';
    }
    
    public static function getCourseMaximumSubjects($courseCode)
    {
        $data = self::find()->where('code LIKE :query')
                ->addParams([':query'=> '%'.$courseCode.'%'])->one();
        if(!empty($data)){
            return $data['maximum_subjects'];
        }
        return '';
    }
    
    public static function getCoursePartAdmissionMaxSubjects($courseCode)
    {
        $data = self::find()->where('code LIKE :query')
                ->addParams([':query'=> '%'.$courseCode.'%'])->one();
        if(!empty($data)){
            return $data['part_admission_maximum_subjects'];
        }
        return '';
    }
    
    public static function getObeChangeCourse()
    {
        return [
            self::OBE_LEVEL_A => 'Level A',
            self::OBE_LEVEL_B => 'Level B',
            self::OBE_LEVEL_C => 'Level C',
            self::SECONDARY => 'Secondary',
        ];
    }

    public static function getSubjectExpertCourseDropDown()
    {
        return [ '1' => 'Not Applicable', '2' => 'Secondary', '3' => 'Sr Secondary'];
    }
}
