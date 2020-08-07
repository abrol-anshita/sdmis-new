<?php

namespace common\models;

use Yii;
use common\models\base\ExistingStudentSubject as BaseExistingStudentSubject;

/**
 * Description of ExistingStudentSubject
 *
 * @author Nitish
 */
class ExistingStudentSubject extends BaseExistingStudentSubject
{
    const MAX_EXAM_SUBJECT_2018 = 4;
    const IS_TMA_YES = 1;
    const IS_TMA_NO = 0;
    const IS_RESULT_PASS = 1;
    const IS_ELIGIBLE_FOR_CHANGE = 0;
    const IS_APPLIED_FOR_CHANGE = 4;
    const IS_ATTEMPTED = 2;
    const IS_FAILED = 3;
    const IS_BLOCKED = 5;
    const IS_TOC_YES = 1;
    const IS_TOC_NO = 0;
    
    const TOC_STATUS_APPLIED = 0; 
    const TOC_STATUS_APPROVED = 1; 
    const TOC_STATUS_REJECTED = 2; 
    const TOC_STATUS_VERIFIED = 3; 
    
    const TMA_STATUS_PENDING = 0;
    const TMA_STATUS_AI_FREEZE = 1;
    const TMA_STATUS_RC_FREEZE = 2;
    const PART_ADMISSION_SUBJACT = 4;
    const TYPE_THEORY = 1;
    const TYPE_PRACTICAL = 2;
    
    public $course_code;
    public $enrollment_no;
    public $reference_no;
    public $name;
    public $father_name;
    public $mother_name;
    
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
            $modelAQ->select($tableName . '.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName . '.id =:id', [':id' => $params['id']]);
        }
        
        if (isset($params['studentId'])) {
            $modelAQ->andWhere($tableName . '.existing_student_id =:studentId', [':studentId' => $params['studentId']]);
        }

        if (isset($params['subjectCode'])) {
            $modelAQ->andWhere($tableName . '.subject_code =:subjectCode', [':subjectCode' => $params['subjectCode']]);
        }
        
        if (isset($params['isTma'])) {
            $modelAQ->andWhere($tableName . '.is_tma =:isTma', [':isTma' => $params['isTma']]);
        }
        
        if (isset($params['courseGroupId'])) {
            $modelAQ->andWhere($tableName . '.course_group_id =:courseGroupId', [':courseGroupId' => $params['courseGroupId']]);
        }
        
        if (isset($params['joinWithSubject']) && in_array($params['joinWithSubject'], ['innerJoin', 'leftJoin', 'rightJoin'])) {
            $modelAQ->{$params['joinWithSubject']}('subject', 'subject.code = student_subject.subject_code');

            if (isset($params['isPractical'])) {
                $modelAQ->andWhere('subject.is_practical =:isPractical', [':isPractical' => $params['isPractical']]);
            }
        }
        
        if (isset($params['isToc'])) {
            $modelAQ->andWhere($tableName . '.is_transfer_of_credit =:isToc', [':isToc' => $params['isToc']]);
        }
        
        if (isset($params['notToc'])) {
            $modelAQ->andWhere($tableName . '.is_transfer_of_credit =:notToc', [':notToc' => self::IS_TOC_NO]);
        }
        
        if(isset($params['notResultBlocked'])){
            $modelAQ->andWhere($tableName . '.result!=:notResultBlocked', [':notResultBlocked' => self::IS_BLOCKED]);
        }
        
        if(isset($params['resultDeclared'])){
            $modelAQ->andWhere($tableName . '.result =:pass OR '.$tableName . '.result =:fail', [':pass' => self::IS_RESULT_PASS, ':fail' => self::IS_FAILED]);
        }
        
        if(isset($params['resultStatus'])){
            $modelAQ->andWhere($tableName . '.result =:resultStatus', [':resultStatus' => $params['resultStatus']]);
        }
        
        if(isset($params['tocStatus'])){
            $modelAQ->andWhere($tableName . '.transfer_of_credit_status =:tocStatus', [':tocStatus' => $params['tocStatus']]);
        }
        if(isset($params['notToc'])){
            $modelAQ->andWhere($tableName . '.is_transfer_of_credit = :notToc', [':notToc' => self::IS_TOC_NO]);
        }
        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }
    
    public static function findByExistingStudentId($studentId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId], $params));
    }
}
