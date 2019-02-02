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
        
        if (isset($params['joinStudyCenter'])) {
            $modelAQ->{$params['joinStudyCenter']}('study_center', 'study_center.id = pcp_batch.study_center_id');
            
            if (isset($params['regionalCenterCode'])) {
                $modelAQ->andWhere('study_center.regional_center_code =:regionalCenterCode', [':regionalCenterCode' => $params['regionalCenterCode']]);
            }
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName.'.guid =:guid', [':guid' => $params['guid']]);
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
            $modelAQ->andWhere($tableName.'.course_code =:courseCode', [':courseCode' => $params['courseCode']]);
        }
        
        if (isset($params['mediumCode'])) {
            $modelAQ->andWhere($tableName.'.medium_code =:mediumCode', [':mediumCode' => $params['mediumCode']]);
        }
        
        if (isset($params['subjectCode'])) {
            $modelAQ->andWhere($tableName.'.subject_code =:subjectCode', [':subjectCode' => $params['subjectCode']]);
        }        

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
            'selectCols' => [new \yii\db\Expression("pcp_batch.course_code, pcp_batch.subject_code, pcp_batch.name batch_name, pcp_calendar.date, pcp_calendar.start_time, pcp_calendar.end_time, pcp_calendar.tutor_name, (CASE WHEN pcp_batch.course_code = ".Course::SECONDARY." THEN 'Secondary' WHEN pcp_batch.course_code = ".Course::SENIOR_SECONDARY." THEN 'Sr Secondary' END) course, subject.name as subject, pcp_batch.modified_on, COUNT(pcp_batch_student.student_id) Totalstudents ")],
            'joinPcpCalendar' => 'innerJoin',
            'joinPcpBatchStudent' => 'innerJoin',
            'joinSubject' => 'innerJoin',
            'groupBy' => "pcp_batch.id",
            'resultCount' => caching\ModelCache::RETURN_ALL,
            'orderBy' => [
                'pcp_batch.course_code' => SORT_ASC,
                'pcp_batch.subject_code' => SORT_ASC,
                'pcp_calendar.date' => SORT_ASC
            ],
        ];

        return self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
    }
}
