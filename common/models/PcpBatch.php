<?php

namespace common\models;

use Yii;
use common\models\base\PcpBatch as BasePcpBatch;
use common\models\Block;
use common\models\Course;

/**
 * Description of PcpBatch
 *
 * @author Amit Handa
 */
class PcpBatch extends BasePcpBatch
{
    public $totalstudents;
    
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
                'attributes' => ['study_center_id', 'academic_year_code','block_code','course_code','medium_code','subject_code','name','calendar_status']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'study_center_id' => 'cleanEncodeUTF8',
                        'academic_year_code' => 'cleanEncodeUTF8',
                        'block_code' => 'cleanEncodeUTF8',
                        'course_code' => 'cleanEncodeUTF8',
                        'medium_code' => 'cleanEncodeUTF8',
                        'subject_code' => 'cleanEncodeUTF8',
                        'name' => 'cleanEncodeUTF8',
                        'calendar_status' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'study_center_id' => 'cleanEncodeUTF8',
                        'academic_year_code' => 'cleanEncodeUTF8',
                        'block_code' => 'cleanEncodeUTF8',
                        'course_code' => 'cleanEncodeUTF8',
                        'medium_code' => 'cleanEncodeUTF8',
                        'subject_code' => 'cleanEncodeUTF8',
                        'name' => 'cleanEncodeUTF8',
                        'calendar_status' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
            \components\behaviors\GuidBehavior::className()
        ];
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
        
        if (isset($params['joinPcpCalendar'])) {
            $modelAQ->{$params['joinPcpCalendar']}('pcp_calendar', 'pcp_batch.id = pcp_calendar.pcp_batch_id');
        }
        
        if (isset($params['joinPcpBatchStudent'])) {
            $modelAQ->{$params['joinPcpBatchStudent']}('pcp_batch_student', 'pcp_batch.id = pcp_batch_student.pcp_batch_id');
        }
        
        if (isset($params['joinSubject'])) {
            $modelAQ->{$params['joinSubject']}('subject', 'pcp_batch.subject_code = subject.code');
        }

        if (isset($params['joinCourse'])) {
            $modelAQ->{$params['joinCourse']}('course', 'course.code = pcp_batch.course_code');
        }
        
        if (isset($params['joinStudyCenter'])) {
            $modelAQ->{$params['joinStudyCenter']}('study_center', 'study_center.id = pcp_batch.study_center_id');
            
            if (isset($params['joinRegional'])) {
                $modelAQ->{$params['joinRegional']}('regional', 'regional.code = study_center.regional_center_code');
            }
            
            if (isset($params['regionalCenterCode'])) {
                $modelAQ->andWhere('study_center.regional_center_code =:regionalCenterCode', [':regionalCenterCode' => $params['regionalCenterCode']]);
            }

            if (isset($params['studyCenterType'])) {
                $modelAQ->andWhere('study_center.study_center_type =:studyCenterType', [':studyCenterType' => $params['studyCenterType']]);
            }

            if (isset($params['studyCenterCode'])) {
                $modelAQ->andWhere('study_center.code =:studyCenterCode', [':studyCenterCode' => $params['studyCenterCode']]);
            }
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName.'.guid =:guid', [':guid' => $params['guid']]);
        }
        
        if (isset($params['inIds'])) {
            $modelAQ->andWhere(['IN', $tableName.'.id', $params['inIds']]);
        }
        
        if (isset($params['studyCenterId'])) {
            $modelAQ->andWhere($tableName.'.study_center_id =:studyCenterId', [':studyCenterId' => $params['studyCenterId']]);
        }
        
        if (isset($params['academicYearCode'])) {
            $modelAQ->andWhere($tableName.'.academic_year_code =:academicYearCode', [':academicYearCode' => $params['academicYearCode']]);
        }
        
        if (isset($params['blockCode'])) {
            $modelAQ->andWhere($tableName.'.block_code =:blockCode', [':blockCode' => $params['blockCode']]);
        }
        
        if (isset($params['courseCode'])) {
            if (is_array($params['courseCode'])) {
                $modelAQ->andWhere(['IN', $tableName . '.course_code', $params['courseCode']]);
            }else{
                $modelAQ->andWhere($tableName.'.course_code =:courseCode', [':courseCode' => $params['courseCode']]);
            }
        }
        
        if (isset($params['mediumCode'])) {
            $modelAQ->andWhere($tableName.'.medium_code =:mediumCode', [':mediumCode' => $params['mediumCode']]);
        }
        
        if (isset($params['subjectCode'])) {
            $modelAQ->andWhere($tableName.'.subject_code =:subjectCode', [':subjectCode' => $params['subjectCode']]);
        }        
        //echo $modelAQ->createCommand()->rawSql; die;
        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findByGuid($guid, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }
    
    public static function findByStudyCenterId($stdudyCenterId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studyCenterId' => $stdudyCenterId], $params));
    }
    
    public static function findBySubjectCode($subjectCode, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['subjectCode' => $subjectCode], $params));
    }
    
    /**
     * student count for PCP in ai login
     * @param type $params
     * @return type
     */
    public static function getStudentsCountForPcpBatch($params = [])
    {
        $queryParams = [
            'selectCols' => [new \yii\db\Expression("pcp_batch.id, pcp_batch.course_code, pcp_batch.subject_code, pcp_batch.name, pcp_batch.modified_on, COUNT(pcp_batch_student.student_id) totalstudents ")],
            'joinPcpBatchStudent' => 'leftJoin',
            'joinSubject' => 'innerJoin',
            'groupBy' => "pcp_batch.id",
            'resultCount' => caching\ModelCache::RETURN_ALL,
            'resultFormat' => caching\ModelCache::RETURN_TYPE_OBJECT,
            'orderBy' => [
                'pcp_batch.course_code' => SORT_ASC,
                'pcp_batch.subject_code' => SORT_ASC,
                'pcp_batch.modified_on' => SORT_ASC
            ],
        ];

        return self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
    }
    
    
    /**
     * Get regional center dropdown
     * @param type $params
     * @return type
     */
    public static function getRegionalCenterDropdown($params = [])
    {
        $queryParams = [
            'selectCols' => [
                'regional.code', 'regional.name'
            ],
            'regional.status' => caching\ModelCache::IS_ACTIVE_YES,
            'joinStudyCenter' => 'innerJoin',
            'joinRegional' => 'innerJoin',
            'orderBy' => [
                'regional.code' => SORT_ASC
            ],
            'resultCount' => caching\ModelCache::RETURN_ALL,
        ];
        $regionalCenterModel = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        $list = [];
        if ($regionalCenterModel !== NULL) {
            foreach ($regionalCenterModel as $regionalCenter) {
                $list[$regionalCenter['code']] = $regionalCenter['name'].'('.$regionalCenter['code'].')';
            }
        }
        return $list;
    }
    
    public static function buildPcpBatchData($PcpCalendar)
    {
        $list = [];
        if(empty($PcpCalendar)){
            return $list;
        }
        
        $pcpBatchIds = array_unique(\yii\helpers\ArrayHelper::getColumn($PcpCalendar, 'pcp_batch_id'));
        $models = self::findByParams(['inIds' => $pcpBatchIds, 'resultCount' => caching\ModelCache::RETURN_ALL]);
        
        foreach ($models as $key => $model) {
            $list['batch'][] = [
                'subjectId' => $model['subject_code'],
                'batchId' => $model['id'],
                'batchName' => $model['name']
            ];
        }
        
        return $list;
    }

    public static function getAiUploadedPcpScheduleRcWiseReport($regionalCenterCode,$params = [])
    {
        $queryParams = [
            'selectCols' => [
                new \yii\db\Expression("DISTINCT study_center.regional_center_code RCCode,
                regional.name RCName, pcp_batch.course_code CourseCode," 
                ."(CASE WHEN pcp_batch.course_code = 2 THEN 'Secondary' WHEN pcp_batch.course_code = 3 THEN 'Senior Secondary' END) Course," 
                ."COUNT(DISTINCT study_center.code) TotalAI,"
                ."COUNT(DISTINCT pcp_batch_student.student_id) Totalstudents")
            ],
            'joinPcpCalendar' => 'innerJoin',
            'joinPcpBatchStudent' => 'innerJoin',
            'joinStudyCenter' => 'innerJoin',
            'joinRegional' => 'innerJoin',
            'joinCourse' => 'innerJoin',
            'regionalCenterCode' => $regionalCenterCode,
            'blockCode' => '11',
            'academicYearCode' => \common\models\AcademicYear::getActiveAcademicYearCode(\common\models\Stream::STREAM_1CODE),
            'studyCenterType' => '0',
            'courseCode' => ['2','3'],
            'groupBy' => "study_center.regional_center_code, pcp_batch.course_code 
            ",
            'resultCount' => caching\ModelCache::RETURN_ALL,
            'orderBy' => [
                'study_center.regional_center_code' => SORT_ASC,
                'pcp_batch.course_code' => SORT_ASC,
            ],
        ];

        return self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
    }

    public static function getAiUploadedPcpScheduleReport($regionalCenterCode, $studyCenterCode, $params = [])
    {
        $queryParams = [
            'selectCols' => [
                new \yii\db\Expression("DISTINCT study_center.regional_center_code RCCode,
                regional.name RCName," 
                ."CONCAT(study_center.code, '-', study_center.name) AS study_centre,"
                ."(CASE WHEN study_center.is_active = 1 THEN 'Active' WHEN study_center.is_active = 0 THEN 'In-active' WHEN study_center.is_active IN (2,3) THEN 'Disacc' END) isActive," 
                ."COUNT(DISTINCT pcp_batch_student.student_id) Totalstudents")
            ],
            'joinPcpCalendar' => 'innerJoin',
            'joinPcpBatchStudent' => 'innerJoin',
            'joinStudyCenter' => 'innerJoin',
            'joinRegional' => 'innerJoin',
            'joinCourse' => 'innerJoin',
            'regionalCenterCode' => $regionalCenterCode,
            'studyCenterCode' => $studyCenterCode,
            'blockCode' => '11',
            'academicYearCode' => \common\models\AcademicYear::getActiveAcademicYearCode(\common\models\Stream::STREAM_1CODE),
            'studyCenterType' => '0',
            'groupBy' => "study_center.regional_center_code, study_center.code, pcp_batch.course_code",
            'resultCount' => caching\ModelCache::RETURN_ALL,
            'orderBy' => [
                'study_center.regional_center_code' => SORT_ASC,
                'study_center.code' => SORT_ASC,
            ],
        ];

        return self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
    }
}
