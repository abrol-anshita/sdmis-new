<?php

namespace common\models;

use Yii;
use common\models\base\CourseGroup as BaseCourseGroup;
use common\models\caching\ModelCache;

/**
 * Description of CourseGroup
 *
 * @author Azam
 */
class CourseGroup extends BaseCourseGroup
{

    public $subject_code;
    
    const SECONDARY_PARENT_GROUP = 1;
    const SR_SECONDARY_PARENT_GROUP = 10;
    const SECONDARY_LANGUAGE_GROUP1 = 2;
    const SECONDARY_LANGUAGE_GROUP2 = 3;
    const SR_SECONDARY_LANGUAGE_GROUP1 = 11;
    const SR_SECONDARY_LANGUAGE_GROUP2 = 12;

    const LEVEL_A_PRE_VOCATIONAL_ID = 16;
    const LEVEL_B_PRE_VOCATIONAL_ID = 19;
    const LEVEL_C_PRE_VOCATIONAL_ID = 22;
    
    const SEC_ODE_GROUP = 23;
    const SR_SEC_ODE_GROUP = 24;
    
    const SEC_ITI_GROUP = 25;
    const SR_SEC_ITI_GROUP = 26;

    const SEC_VOCATIONAL_GROUP = 27;
    const SR_SEC_VOCATIONAL_GROUP = 28;

    const LEVEL_A_ACADEMIC = 13;
    const LEVEL_A_LANGUAGE = 14;
    const LEVEL_A_PRE_VOCATIONAL = 16;
    const LEVEL_B_ACADEMIC = 17;
    const LEVEL_B_LANGUAGE = 18;
    const LEVEL_B_PRE_VOCATIONAL = 19;
    const LEVEL_C_ACADEMIC = 20;
    const LEVEL_C_LANGUAGE = 21;
    const LEVEL_C_PRE_VOCATIONAL = 22;

    const SR_SECONDARY_ARMY_GROUP1 = 30;
    const SR_SECONDARY_ARMY_GROUP2 = 31;

    // for CourseGroupSearch
    public $courseName;
    public $parentName;
    
    public function rules()
    {
        $baseRules = parent::rules();
        $myRules = [
            [['subject_code'], 'safe'],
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
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['modified_on', 'created_on'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['modified_on'],
                ],
            ],
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['name','course_code','parent_id','min_limit','max_limit','special_category_id','is_trade']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'name' => 'cleanEncodeUTF8',
                        'course_code' => 'cleanEncodeUTF8',
                        'parent_id' => 'cleanEncodeUTF8',
                        'min_limit' => 'cleanEncodeUTF8',
                        'max_limit' => 'cleanEncodeUTF8',
                        'special_category_id' => 'cleanEncodeUTF8',
                        'is_trade' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'name' => 'cleanEncodeUTF8',
                        'course_code' => 'cleanEncodeUTF8',
                        'parent_id' => 'cleanEncodeUTF8',
                        'min_limit' => 'cleanEncodeUTF8',
                        'max_limit' => 'cleanEncodeUTF8',
                        'special_category_id' => 'cleanEncodeUTF8',
                        'is_trade' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
            \components\behaviors\GuidBehavior::className()
        ];
    }

    public function afterSave($insert, $changedAttributes)
    {
        if (!empty($this->subject_code)) {
            $prevSubjects = \common\models\CourseGroupSubject::findByCourseGroupId($this->id, [
                        'resultCount' => 'all',
                        'resultFormat' => 'object'
            ]);
            if (!empty($prevSubjects)) {
                foreach ($prevSubjects as $key => $val) {
                    $val->delete();
                }
            }
            foreach ($this->subject_code as $value) {
                $courseGroupSubject = new \common\models\CourseGroupSubject;
                $courseGroupSubject->course_group_id = $this->id;
                $courseGroupSubject->subject_code = (int) $value;
                $courseGroupSubject->save();
            }
        }
        (new caching\ModelCache(self::className(), ['forceCache' => true]))->removeModelCache();
        parent::afterSave($insert, $changedAttributes);
    }

    private static function findByParams($params = [])
    {
        $modelAQ = self::find();
        $tableName = self::tableName();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        else {
            $modelAQ->select($tableName . '.*');
        }

        if (isset($params['id']) && !empty($params['id'])) {
            if(is_array($params['id'])){
                $modelAQ->andWhere(['IN',$tableName.'.id',$params['id']]);
            } else {
                $modelAQ->andWhere($tableName . '.id =:id', [':id' => $params['id']]);
            }
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName . '.guid =:guid', [':guid' => $params['guid']]);
        }
        
        if (isset($params['courseCode'])) {
            $modelAQ->andWhere($tableName . '.course_code =:courseCode', [':courseCode' => $params['courseCode']]);
        }

        if (isset($params['specialCategory'])) {
            $modelAQ->andWhere($tableName . '.special_category_id =:specialCategory', [':specialCategory' => $params['specialCategory']]);
        }

        if (isset($params['isActive'])) {
            $modelAQ->andWhere($tableName . '.is_active =:isActive', [':isActive' => $params['isActive']]);
        }
        
        if (isset($params['joinWithCourse'])) {
            $modelAQ->{$params['joinWithCourse']}('course', 'course.code = course_group.course_code');

            if (isset($params['courseCodeInCourseTbl'])) {
                $modelAQ->andWhere(['IN','course.code',$params['courseCodeInCourseTbl']]);
            }
        }
          //  echo $modelAQ->createCommand()->rawSql; die; 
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

    public static function getParentCourseListDropdown()
    {
        $parentList = self::find()
                ->select('course_group.*, course.name as courseName')
                ->leftJoin('course', 'course.code = course_group.course_code')
                ->where(['course_group.is_deleted' => caching\ModelCache::IS_DELETED_NO, 'course_group.is_active' => caching\ModelCache::IS_ACTIVE_YES])
                ->orderBy(['course.name' => SORT_ASC])
                ->asArray()
                ->all();
        $courseGroup = [];
        foreach ($parentList as $list) {
            $courseGroup[$list['id']] = $list["courseName"] . '-' . $list['name'];
        }

        return $courseGroup;
    }

    public static function getCourseGroupByCourse($courseCode = null)
    {
        $courseGroupModel = self::find()
                ->select('course_group.id, course_group.name as course_group, course_group.max_limit, course_group.parent_id')
                ->innerJoin('course_group_subject', 'course_group.id = course_group_subject.course_group_id')
                ->innerJoin('subject', 'subject.code = course_group_subject.subject_code')
                ->where('course_group.course_code =:courseCode', [':courseCode' => $courseCode])
                ->andWhere(['course_group.is_deleted' => caching\ModelCache::IS_DELETED_NO, 'course_group.is_active' => caching\ModelCache::IS_ACTIVE_YES,'course_group.special_category_id' => 0])
                ->groupBy('course_group.id')
                ->orderBy(['course_group.name' => SORT_ASC])
                ->asArray()
                ->all();
        //\components\Helper::debug($courseGroupModel);exit;
//        $list = [];
//        if ($courseGroupSubjectModel !== NULL) {
//            foreach ($courseGroupSubjectModel as $value) {
//                $list[$value['subject_code']] = $value['name']. '-'. $value['subject_code'];
//            }
//        }
//        if(Yii::$app->student->identity->persuing_pilot_licence == 1 && $courseGroup == \common\models\CourseGroupSubject::SENIOR_SECONDARY_CG_B){
//            unset($list[311]);
//        }
//        if(Yii::$app->student->identity->persuing_pilot_licence == 1 && $courseGroup == \common\models\CourseGroupSubject::SENIOR_SECONDARY_CG_C){
//            unset($list[312]);
//        }
        return $courseGroupModel;
    }

    public static function getCourseGroupDropDown($courseCode = NULL, $params = [])
    {
        $queryParams = [
            'resultCount' => ModelCache::RETURN_ALL,
            'orderBy' => ['course_group.name' => SORT_ASC],
            'forceCache' => true
        ];
        if(!empty($courseCode)){
            $queryParams['courseCode'] = $courseCode;
        }
        if(isset($params['specialCategory']) && !empty($params['specialCategory'])){
            $queryParams['specialCategory'] = $params['specialCategory'];
        }else{
            $queryParams['specialCategory'] = 0;
        }
        $queryParams = \yii\helpers\ArrayHelper::merge($queryParams,$params);
        $list = [];
        $courseGroupModels = self::findByParams($queryParams);
        if(empty($courseGroupModels)){
            return $list;
        }
        
        foreach ($courseGroupModels as $key => $courseGroupModel) {
            $list[$courseGroupModel['id']]['name'] = $courseGroupModel['name'];
            $list[$courseGroupModel['id']]['maxLimit'] = $courseGroupModel['max_limit'];
            $list[$courseGroupModel['id']]['minLimit'] = $courseGroupModel['min_limit'];
            $list[$courseGroupModel['id']]['is_trade'] = $courseGroupModel['is_trade'];
            if(isset($courseGroupModel['courseName'])){
                $list[$courseGroupModel['id']]['courseName'] = $courseGroupModel['courseName'];
            }
            if(isset($courseGroupModel['courseCode'])){
                $list[$courseGroupModel['id']]['courseCode'] = $courseGroupModel['courseCode'];
            }
        }
        return $list;
    }

}
