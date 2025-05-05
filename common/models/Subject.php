<?php

namespace common\models;

use common\models\base\Subject as BaseSubject;
use Yii;
use yii\helpers\ArrayHelper;
use common\models\Course;

/**
 * Description of Subject
 *
 * @author Azam
 */
class Subject extends BaseSubject
{

    const IS_PRACTICAL_NO = 0;
    const IS_PRACTICAL_YES = 1;
    const IS_ON_DEMAND_NO = 0;
    const IS_ON_DEMAND_YES = 1;
    const IS_PILOT_YES = 1;
    const IS_PILOT_NO = 0;
    const IS_TOC_YES = 1;
    const IS_TOC_NO = 0;
    const IS_VOCATIONAL_NO = 0;
    CONST IS_VOCATIONAL_YES = 1;
    const ITI_TOC_LIMIT = 4;
    const IS_ITI_TOC = 1;
    const IS_AGNIVEER_SUBJECT = 1;
    const IS_AGNIVEER_SUBJECT_NO = 0;

    const SUBJECT_INDIAN_SIGN_LANGUAGE = 230;
    const SUBJECT_FABRICATION_MODULING_AND_WELDING = 900;

    // for SubjectSearch
    public $courseName;

    public function rules()
    {
        $baseRules = parent::rules();
        $myRules = [
            ['tma_min_marks', 'validateTMA'],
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
                'attributes' => ['name','course_code','code','trade_id','is_practical','on_demand','is_language','medium_code','is_science','is_pilot','tma_max_marks','tma_min_marks','theory_max_marks','practical_max_marks','is_iti_toc','is_toc','is_vocational','is_agneevir'],
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'name' => 'cleanEncodeUTF8',
                        'course_code' => 'cleanEncodeUTF8',
                        'code' => 'cleanEncodeUTF8',
                        'trade_id' => 'cleanEncodeUTF8',
                        'is_practical' => 'cleanEncodeUTF8',
                        'on_demand' => 'cleanEncodeUTF8',
                        'is_language' => 'cleanEncodeUTF8',
                        'medium_code' => 'cleanEncodeUTF8',
                        'is_science' => 'cleanEncodeUTF8',
                        'is_pilot' => 'cleanEncodeUTF8',
                        'tma_max_marks' => 'cleanEncodeUTF8',
                        'tma_min_marks' => 'cleanEncodeUTF8',
                        'theory_max_marks' => 'cleanEncodeUTF8',
                        'practical_max_marks' => 'cleanEncodeUTF8',
                        'is_iti_toc' => 'cleanEncodeUTF8',
                        'is_toc' => 'cleanEncodeUTF8',
                        'is_vocational' => 'cleanEncodeUTF8',
                        'is_agneevir' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'name' => 'cleanEncodeUTF8',
                        'course_code' => 'cleanEncodeUTF8',
                        'code' => 'cleanEncodeUTF8',
                        'trade_id' => 'cleanEncodeUTF8',
                        'is_practical' => 'cleanEncodeUTF8',
                        'on_demand' => 'cleanEncodeUTF8',
                        'is_language' => 'cleanEncodeUTF8',
                        'medium_code' => 'cleanEncodeUTF8',
                        'is_science' => 'cleanEncodeUTF8',
                        'is_pilot' => 'cleanEncodeUTF8',
                        'tma_max_marks' => 'cleanEncodeUTF8',
                        'tma_min_marks' => 'cleanEncodeUTF8',
                        'theory_max_marks' => 'cleanEncodeUTF8',
                        'practical_max_marks' => 'cleanEncodeUTF8',
                        'is_iti_toc' => 'cleanEncodeUTF8',
                        'is_toc' => 'cleanEncodeUTF8',
                        'is_vocational' => 'cleanEncodeUTF8',
                        'is_agneevir' => 'cleanEncodeUTF8',
                    ],
                ],
            ],
            \components\behaviors\GuidBehavior::className(),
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

        if (isset($params['code'])) {            
            if (is_array($params['code'])) {
                $modelAQ->andWhere(['in', $tableName . '.code', $params['code']]);
            } else {
                $modelAQ->andWhere($tableName . '.code =:code', [':code' => $params['code']]);
            }
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName . '.guid =:guid', [':guid' => $params['guid']]);
        }

        if (isset($params['courseCode'])) {

        }

        if (isset($params['courseCode'])) {
            if (is_array($params['courseCode'])) {
                $modelAQ->andWhere(['in', $tableName . '.course_code', $params['courseCode']]);
            } else {
                $modelAQ->andWhere($tableName . '.course_code =:courseCode', [':courseCode' => $params['courseCode']]);
            }
        }

        if (isset($params['onDemand'])) {
            $modelAQ->andWhere($tableName . '.on_demand =:onDemand', [':onDemand' => $params['onDemand']]);
        }

        if (isset($params['isPractical'])) {
            $modelAQ->andWhere($tableName . '.is_practical =:isPractical', [':isPractical' => $params['isPractical']]);
        }

        if (isset($params['isvocational'])) {
            $modelAQ->andWhere($tableName . '.is_vocational =:isvocational', [':isvocational' => $params['isvocational']]);
        }

        if (isset($params['isLanguage'])) {
            $modelAQ->andWhere($tableName . '.is_language =:isLanguage', [':isLanguage' => $params['isLanguage']]);
        }

        if (isset($params['isPilot'])) {
            $modelAQ->andWhere($tableName . '.is_pilot =:isPilot', [':isPilot' => $params['isPilot']]);
        }

        if (isset($params['tradeId'])) {
            $modelAQ->andWhere($tableName . '.trade_id =:tradeId', [':tradeId' => $params['tradeId']]);
        }

        if (isset($params['tradeIsNull'])) {
            $modelAQ->andWhere($tableName . '.trade_id IS NULL');
        }

        if (isset($params['isItiToc'])) {
            $modelAQ->andWhere($tableName . '.is_iti_toc =:isItiToc', [':isItiToc' => $params['isItiToc']]);
        }

        if (isset($params['isAgniveerOnly'])) {
            $modelAQ->andWhere($tableName . '.is_agneevir =:isAgniveerOnly', [':isAgniveerOnly' => $params['isAgniveerOnly']]);
        }
        if (isset($params['isToc'])) {
            $modelAQ->andWhere($tableName . '.is_toc =:isToc', [':isToc' => $params['isToc']]);
        }

        if (isset($params['isSecSrSecOnly'])) {
            $modelAQ->andWhere($tableName . '.code between 201 and 399');
        }

        if (isset($params['isSelectedSubjectOnly'])) {
            $modelAQ->andWhere($tableName . '.code between 201 and 899');
        }

        if (isset($params['isSubjectExpertSubjectOnly'])) {
            $modelAQ->{$params['isSubjectExpertSubjectOnly']}('subject_expert_detail', 'subject_expert_detail.subject_code = subject.code');

            if (isset($params['subjectExpertId'])) {
                $modelAQ->andWhere('subject_expert_detail.subject_expert_id =:subjectExpertId', [':subjectExpertId' => $params['subjectExpertId']]);
            }
        }

        if (isset($params['joinWithCourse'])) {
            $modelAQ->{$params['joinWithCourse']}('course', 'course.code = subject.course_code');
        }

        if (isset($params['isAgniveerSecAndSrSec'])) {
            $modelAQ->andWhere(['OR', 
                ['OR',
                    ['IN', $tableName .'.course_code', [Course::SECONDARY, Course::SENIOR_SECONDARY]],
                    ['=', $tableName .'.is_agneevir', self::IS_AGNIVEER_SUBJECT]
                ],
                
            ]);
            if (isset($params['joinWithCourseGroupSubject'])) {
                $modelAQ->{$params['joinWithCourseGroupSubject']}('course_group_subject', 'course_group_subject.subject_code = subject.code');
                
                if (isset($params['joinWithCourseGroup'])) {
                    $modelAQ->{$params['joinWithCourseGroup']}('course_group', 'course_group.id = course_group_subject.course_group_id');

                    if ($params['isSpecialCategory']) {
                        $modelAQ->andWhere(['IN', 'course_group.special_category_id', $params['isSpecialCategory']]);
                    }
                }
            }
        }

        

        // echo $modelAQ->createCommand()->getRawSql();die;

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

    public static function findByCode($code, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['code' => $code], $params));
    }

    public static function findByGuid($guid, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }

    public static function findByCourseCode($courseCode, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['courseCode' => $courseCode], $params));
    }

    public static function getSubjectDropdown($courseCode = null, $options = [], $returnData = false)
    {
        $params = [
            'forceCache' => true,
            'isDeleted' => caching\ModelCache::IS_DELETED_NO,
            'status' => caching\ModelCache::IS_ACTIVE_YES,
            'resultCount' => caching\ModelCache::RETURN_ALL,
        ];
        if (!empty($courseCode)) {
            $params['courseCode'] = $courseCode;
        }
        if (isset($options['onDemand'])) {
            $params['onDemand'] = $options['onDemand'];
        }
        if (!empty($options['isPractical'])) {
            $params['isPractical'] = $options['isPractical'];
        }
        if (!empty($options['isPilot'])) {
            $params['isPilot'] = $options['isPilot'];
        }
        if (!empty($options['tradeId'])) {
            $params['tradeId'] = $options['tradeId'];
        }
        if (!empty($options['isItiToc'])) {
            $params['isItiToc'] = $options['isItiToc'];
        }
        if (!empty($options['isToc'])) {
            $params['isToc'] = $options['isToc'];
        }
        if (!empty($options['tradeIsNull'])) {
            $params['tradeIsNull'] = 1;
        }
        if (isset($options['isvocational'])) {
            $params['isvocational'] = $options['isvocational'];
        }
        if (isset($options['isSecSrSecOnly'])) {
            $params['isSecSrSecOnly'] = $options['isSecSrSecOnly'];
        }

        if (isset($options['isSubjectExpertSubjectOnly'])) {
            $params['isSubjectExpertSubjectOnly'] = $options['isSubjectExpertSubjectOnly'];
        }

        if (isset($options['subjectExpertId'])) {
            $params['subjectExpertId'] = $options['subjectExpertId'];
        }

        if (isset($options['code'])) {
            $params['code'] = $options['code'];
        }

        if (isset($options['selectCols'])) {
            $params['selectCols'] = $options['selectCols'];
        }

        if (isset($options['joinWithCourse'])) {
            $params['joinWithCourse'] = $options['joinWithCourse'];
        }

        if (isset($options['isSelectedSubjectOnly'])) {
            $params['isSelectedSubjectOnly'] = $options['isSelectedSubjectOnly'];
        }

        if (isset($options['isAgniveerOnly'])) {
            $params['isAgniveerOnly'] = $options['isAgniveerOnly'];
        }

        if (isset($options['isAgniveerSecAndSrSec'])) {
            $params['isAgniveerSecAndSrSec'] = $options['isAgniveerSecAndSrSec'];
        }
        if (isset($options['joinWithCourseGroupSubject'])) {
            $params['joinWithCourseGroupSubject'] = $options['joinWithCourseGroupSubject'];
        }
        if (isset($options['joinWithCourseGroup'])) {
            $params['joinWithCourseGroup'] = $options['joinWithCourseGroup'];
        }
        if (isset($options['isSpecialCategory'])) {
            $params['isSpecialCategory'] = $options['isSpecialCategory'];
        }

        $subjects = self::findByParams($params);
        $subjectArr = [];

        if($returnData == true){
            return $subjects;
        } else {
            foreach ($subjects as $list) {
                $subjectArr[$list['code']] = $list['code'] . '-' . $list['name'];
            }
        }
        return $subjectArr;
    }

    public static function getSubjectExpertDropdown($courseCode = null, $options = [])
    {

        $params = [
            'forceCache' => true,
            'isDeleted' => caching\ModelCache::IS_DELETED_NO,
            'status' => caching\ModelCache::IS_ACTIVE_YES,
            'resultCount' => caching\ModelCache::RETURN_ALL,
            'courseCode' => [Course::SECONDARY, Course::SENIOR_SECONDARY]
        ];

        $params['isSecSrSecOnly'] = true;
        $params['selectCols'] = array('subject.code', 'subject.name', 'subject.course_code');

        $subjects = self::findByParams(\yii\helpers\ArrayHelper::merge($options, $params));

        $subjectArr = [];
        $courseNameArr = [
            Course::SECONDARY => 'Secondary',
            Course::SENIOR_SECONDARY => 'SrSecondary',
        ];
        foreach ($subjects as $list) {
            $name = trim($list['name']);
            if (!isset($subjectArr[$name])) {
                $subjectArr[$name] = $list['code'] . '-' . $courseNameArr[$list['course_code']];
            } else {
                $subjectArr[$name] .= '|' . $list['code'] . '-' . $courseNameArr[$list['course_code']];
            }
        }
        $subjectArr = array_flip($subjectArr);
        // echo '<pre>';
        // print_r($subjectArr);die;
        return $subjectArr;
    }

    public static function parseSujectCodeCourseStr($subjectCodeCourseStr = '') {
        if (!$subjectCodeCourseStr) {
            return [];
        }
        $subjectCodeCourseArr = [];
        $tempArr = explode('|', $subjectCodeCourseStr);
        foreach($tempArr as $tempStr) {
            $tempArr2 = explode('-', $tempStr);
            $subjectCodeCourseArr[$tempArr2[0]] = $tempArr2[1];
        }
        return $subjectCodeCourseArr;
    }

    public static function getLanguageSubject($params = [])
    {
        $selectCols = array('subject.code', 'subject.name');
        $queryParams = [
            'isDeleted' => caching\ModelCache::IS_DELETED_NO,
            'resultCount' => caching\ModelCache::RETURN_ALL,
            // 'isPractical' => 0,
            'isLanguage' => 1,
            'selectCols' => $selectCols,
        ];
        $languageSubjectList = self::findByParams(ArrayHelper::merge($queryParams, $params));
        $subjects = [];
        foreach ($languageSubjectList as $subject) {
            $subjects[$subject['code']] = $subject['code'] . '-' . $subject['name'];
        }
        return $subjects;

    }

    public static function getMediumSubject($params = [])
    {
        $selectCols = array('subject.code', 'subject.name');
        $queryParams = [
            'isDeleted' => caching\ModelCache::IS_DELETED_NO,
            'resultCount' => caching\ModelCache::RETURN_ALL,
            // 'isPractical' => 0,
            'isLanguage' => 0,
            'selectCols' => $selectCols,
        ];

        $mediumSubjects = self::findByParams(ArrayHelper::merge($queryParams, $params));
        $subjects = [];
        foreach ($mediumSubjects as $subject) {
            $subjects[$subject['code']] = $subject['code'] . '-' . $subject['name'];
        }
        return $subjects;

    }

    public static function getExistingLearnerSubject($params = [])
    {
        $subjects = self::getSubjectDropdown($params['courseCode'], [
            'onDemand' => 1,
        ]);
        $studentSubjects = \common\models\ExistingStudent::getSubjects($params['enrollmentNo']);
        $list = [];
        if (empty($studentSubjects)) {
            return $list;
        }
        foreach ($studentSubjects as $value) {
            if (array_key_exists($value, $subjects)) {
                $list[$value] = $subjects[$value];
                //StudentSubject::AddExistingSubjects($params['studentId'],$value);
            }
        }
        return $list;
    }

    public static function getName($code)
    {
        $data = self::findByCode($code);
        if (!empty($data)) {
            return $data['name'];
        }
        return '';
    }

    public function validateTMA()
    {
        if ($this->tma_min_marks > $this->tma_max_marks) {
            $this->addError('tma_passing', 'TMA Minimum Marks cannot be greater than TMA Maximum Marks');
        }
    }

    public static function getExamSubjectDropdown($result)
    {
        $subject = [];
        if (!empty($result)) {
            foreach ($result as $list) {
                $subject[$list['subject_code']] = $list['subject_code'] . "-" . $list['name'];
            }
        } else {
            throw new \components\exceptions\AppException(Yii::t('app', 'No Subject exist for this selection'));
        }
        return $subject;
    }

    public static function getAllSubjectDropdown($params = [])
    {
        $queryParams = [
            'isDeleted' => caching\ModelCache::IS_DELETED_NO,
            'resultCount' => caching\ModelCache::RETURN_ALL,
        ];
        $courses = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));

        $subject = [];
        foreach ($courses as $list) {
            $subject[$list['code']] = $list['code'] . "-" . $list['name'];
        }
        return $subject;
    }

    public static function getIsVocationalDropdown()
    {
        return [
            self::IS_VOCATIONAL_YES => 'Is Vocational Yes',
            self::IS_VOCATIONAL_NO => 'Is Vocational No'
        ];
    }

    public static function getIsPracticalDropdown()
    {
        return [
            self::IS_PRACTICAL_YES => 'Is Practical Yes',
            self::IS_PRACTICAL_NO => 'Is Practical No'
        ];
    }
}
