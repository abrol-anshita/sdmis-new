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
            
            if (isset($params['joinRegional'])) {
                $modelAQ->{$params['joinRegional']}('regional', 'regional.code = study_center.regional_center_code');
            }
            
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
    
    /**
     * Get study center dropdown
     * @param type $params
     * @return type
     */
    public static function getStudyCenterDropdown($params = [])
    {
        $queryParams = [
            'selectCols' => [
                'study_center.id', 'study_center.name', 'study_center.code'
            ],
            'joinStudyCenter' => 'innerJoin',
            'orderBy' => [
                'study_center.code' => SORT_ASC
            ],
            'study_center.status' => caching\ModelCache::IS_ACTIVE_YES,
            'isDeleted' => caching\ModelCache::IS_DELETED_NO,
            'resultCount' => caching\ModelCache::RETURN_ALL,
        ];
        $studyCenterModel = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        $list = [];
        if ($studyCenterModel !== NULL) {
            foreach ($studyCenterModel as $studyCenter) {
                if (isset($params['groupByCode'])) {
                    $list[$studyCenter['id']] = isset($studyCenter['code']) ? $studyCenter['code'] : '';
                }
                else {
                    $list[$studyCenter['id']] = $studyCenter['code'].'-'.$studyCenter['name'];
                }
            }
        }

        return $list;
    }
}
