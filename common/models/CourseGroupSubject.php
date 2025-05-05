<?php

namespace common\models;

use Yii;
use common\models\base\CourseGroupSubject as BaseCourseGroupSubject;

/**
 * Description of CourseGroupSubject
 *
 * @author Azam
 */
class CourseGroupSubject extends BaseCourseGroupSubject
{
    const SECONDARY_COURSE_GROUP_AA = 2;
    const SECONDARY_COURSE_GROUP_AB = 3;
    const SECONDARY_COURSE_GROUP_B = 4;
    const SENIOR_SECONDARY_CG_AA = 11;
    const SENIOR_SECONDARY_CG_AB = 12;
    const SENIOR_SECONDARY_CG_B = 5;
    const SENIOR_SECONDARY_CG_C = 6;
    const SENIOR_SECONDARY_CG_D = 7;
    const SENIOR_SECONDARY_CG_E = 8;
    const SENIOR_SECONDARY_CG_F = 9;

    public $courseGroupName;
    public $subjectName;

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
                'attributes' => ['course_group_id','trade_id','subject_code']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'course_group_id' => 'cleanEncodeUTF8',
                        'trade_id' => 'cleanEncodeUTF8',
                        'subject_code' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'course_group_id' => 'cleanEncodeUTF8',
                        'trade_id' => 'cleanEncodeUTF8',
                        'subject_code' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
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
        } else {
            $modelAQ->select($tableName . '.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName . '.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['courseGroupId'])) {
            if (is_array($params['courseGroupId'])) {
                if (isset($params['notlanguage'])) {
                    $modelAQ->andWhere(['NOT IN', $tableName . '.course_group_id', $params['courseGroupId']]);
                } else {
                    $modelAQ->andWhere(['IN', $tableName . '.course_group_id', $params['courseGroupId']]);
                }
            } else {
                $modelAQ->andWhere($tableName . '.course_group_id =:courseGroupId', [':courseGroupId' => $params['courseGroupId']]);
            }
        }

        if (isset($params['joinWithSubject']) && in_array($params['joinWithSubject'], ['innerJoin', 'leftJoin', 'rightJoin'])) {
            $modelAQ->{$params['joinWithSubject']}('subject', 'subject.code = course_group_subject.subject_code');
            if (!empty($params['courseCode'])) {
                $modelAQ->andWhere('subject.course_code =:courseCode', [':courseCode' => $params['courseCode']]);
            }
        }

        if (isset($params['joinCourseGroup']) && in_array($params['joinCourseGroup'], ['innerJoin', 'leftJoin', 'rightJoin'])) {
            $modelAQ->{$params['joinCourseGroup']}('course_group', 'course_group.id = course_group_subject.id');

            if (isset($params['joinWithCourse'])) {
                $modelAQ->{$params['joinWithCourse']}('course', 'course.code = course_group.course_code');

                if (isset($params['courseCode'])) {
                    $modelAQ->andWhere('IN','course.code',  $params['courseCode']);
                }
            }
            
        }
       // print_r($modelAQ->createCommand()->getRawSql());exit;
        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public static function findByCourseGroupId($courseGroupId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['courseGroupId' => $courseGroupId], $params));
    }

    public static function getCourseGroupSubjectDropdown($courseGroup = NULL, $params = [])
    {
        $courseGroupSubjectModel =  self::find()
            ->select('course_group_subject.*, subject.name')
            ->leftJoin('subject', 'subject.code = course_group_subject.subject_code');
            if(!empty($courseGroup) && is_array($courseGroup)){
                $courseGroupSubjectModel->where(['IN','course_group_subject.course_group_id', $courseGroup]);
            } else {
                $courseGroupSubjectModel->where('course_group_subject.course_group_id=:courseGroupId', [':courseGroupId' => $courseGroup]);
            }

        if(!empty($params['subjectCodeNotIn'])){
            if(is_array($params['subjectCodeNotIn'])){
                $courseGroupSubjectModel->andWhere(['NOT IN','subject.code', $params['subjectCodeNotIn']]);
            } else {
                $courseGroupSubjectModel->andWhere('subject.code !=:subjectCodeNotIn', [':subjectCodeNotIn' => $params['subjectCodeNotIn']]);
            }
        }
        
         if(!empty($params['tradeId'])){
            $courseGroupSubjectModel->andWhere('course_group_subject.trade_id=:tradeId', [':tradeId' => $params['tradeId']]);
        }


        $courseGroupSubjectModel = $courseGroupSubjectModel->orderBy(['subject.name' => SORT_ASC])
            ->asArray()
            ->all();
        $list = [];
        if ($courseGroupSubjectModel !== NULL) {
            foreach ($courseGroupSubjectModel as $value) {
                $list[$value['subject_code']] = $value['subject_code'] . '-' . $value['name'];
            }
        }
        if (isset($params['isPilot']) && $params['isPilot'] == Student::IS_PILOT_YES) {
            $pilotSubjects = Subject::getSubjectDropdown($params['courseCode'], [
                'isPilot' => Student::IS_PILOT_YES
            ]);
            foreach ($pilotSubjects as $pilotSubjectCode =>  $pilotSubject) {
                unset($list[$pilotSubjectCode]);
            }
        }
        return $list;
    }

    public static function getLanguageSubjects($courseCode, $params = [])
    {
        $queryParams = [
            'selectCols' => ['course_group_subject.*', 'subject.name'],
            'joinWithSubject' => 'leftJoin',
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
            'courseCode' => $courseCode,
        ];
        if ($courseCode == Course::SECONDARY) {
            $queryParams['courseGroupId'] = [CourseGroup::SECONDARY_LANGUAGE_GROUP1, CourseGroup::SECONDARY_LANGUAGE_GROUP2];
        }

        if ($courseCode == Course::SENIOR_SECONDARY) {
            $queryParams['courseGroupId'] = [CourseGroup::SR_SECONDARY_LANGUAGE_GROUP1, CourseGroup::SR_SECONDARY_LANGUAGE_GROUP2];
        }
        $subjects = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        $list = [];
        if (empty($subjects)) {
            return $list;
        }

        if ($subjects !== NULL) {
            foreach ($subjects as $subject) {
                $list[$subject['subject_code']] = $subject['subject_code'] . '-' . $subject['name'];
            }
        }
        return $list;
    }
    
    
    public static function getArmySubjects($params = [])
    {
        $queryParams = [
            'selectCols' => ['course_group_subject.*', 'subject.name'],
            'joinWithSubject' => 'leftJoin',
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
           // 'courseCode' => Course::ARMY_SENIOR_SECONDARY,
        ];

        $queryParams['courseGroupId'] = [CourseGroup::SR_SECONDARY_ARMY_GROUP1, CourseGroup::SR_SECONDARY_ARMY_GROUP2];
        
        $subjects = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        $list = [];
        if (empty($subjects)) {
            return $list;
        }

        if ($subjects !== NULL) {
            foreach ($subjects as $subject) {
                $list[$subject['subject_code']] = $subject['subject_code'] . '-' . $subject['name'];
            }
        }
        return $list;
    }

    public static function getCode($subjectCode = NULL)
    {
        $data = self::find()->where(['subject_code' => $subjectCode])->one();
        if (!empty($data)) {
            return $data->course_group_id;
        }

        return 0;
    }

    public static function getSubjectsByCourseGroupId($courseGroupId = NULL)
    {
        $params = [
            'resultCount' => 'all',
            'selectCols' => 'subject_code',
            'courseGroupId' => $courseGroupId
        ];
        $subjects = self::findByParams($params);
        $list = [];
        foreach ($subjects as $key => $value) {
            $list[] = $value['subject_code'];
        }

        return $list;
    }
}
