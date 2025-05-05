<?php

namespace common\models;

use Yii;
use common\models\base\StudentSubject as BaseStudentSubject;
use common\models\caching\ModelCache;

/**
 * This is the model class for table "student_subject".
 *
 * @property int $student_id
 * @property int $subject_code
 * @property int $course_group_id
 * @property int $created_on
 * @property int $modified_on
 *
 * @property CourseGroup $courseGroup
 * @property Student $student
 * @property Subject $subjectCode
 */
class StudentSubject extends BaseStudentSubject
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
    const IS_APPEAR_YES = 1;
    const IS_APPEAR_NO = 0;
    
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
    
    const TMA_NOT_RECEIVE = 0;
    const TMA_RECEIVE_AI = 1;
    const TMA_RECEIVE_RC = 2;
    const TMA_FEE_RECEIVED = 3;
    const TMA_UPLOADED_ONLINE = 4;
    const TMA_UPLOADED_ONLINE_WITH_LATE_FEE = 5;
    
    const TMA_ALLOCATION_STATUS_PENDING = 0;
    const TMA_ALLOCATION_STATUS_ALLOCATED = 1;
    const TMA_ALLOCATION_STATUS_REALLOCATED = 2;
    
    const TMA_EVALUATION_STATUS_PENDING = 0;
    const TMA_EVALUATION_STATUS_COMPLETED = 1;
  
    
    const TMA_MARKS_NOT_ENTERED = 0;
    
    const IS_TMA_CHECKED_YES = 1;
    const IS_TMA_CHECKED_NO = 0;

    const IS_TMA_EVALUATED_YES = 1;
    const IS_TMA_EVALUATED_NO = 0;
    
    const IS_TMA_ALLOCATED_YES = 1;
    const IS_TMA_ALLOCATED_NO = 0;

    const ABSENT_IN_THEORY = 7;
    const ABSENT_IN_PRACTICAL = 8;
    const ABSENT_IN_BOTH = 9;
    const REMOVE_ATTENDANCE = 0;

    const AGNIVEER_AWARD_ENTRY_APPROVED = 1;
    const AGNIVEER_AWARD_ENTRY_REJECTED = 2;
    
    public $total_students;
    public $total_teachers;
    public $allocated_students;
    public $unallocated_students;
    public $ai_name;
    public $ai_id;
    public $rc_code;
    public $studentGuid;

    //for AllocatedAndUnEvaluatedSearch modal
    public $stuEnroll;
    public $name;
    public $RCCode;
    public $RCName;
    public $AiCode;
    public $AiName;
    public $subjCode;
    public $subjectName;
    public $mediumName;
    public $subExpName;
   //for AllocatedAndUnEvaluatedSearch modal
    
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
                'attributes' => ['subject_code','result','is_appear','course_group_id',
                'is_tma','is_transfer_of_credit','transfer_of_credit_theory_mark',
                'transfer_of_credit_practical_mark','transfer_of_credit_status',
                'tma_media_id','theory_marks','practical_marks','tma_marks',
                'tma_revised_marks','tma_weightage_marks','is_tma_checked',
                'tma_status','tma_received','tma_medium_code','tma_q1_mark',
                'tma_q2_mark','tma_q3_mark','tma_q4_mark','tma_q5_mark',
                'tma_q6_mark','tma_allocation_status','tma_evaluation_status',
                'subject_expert_id','subject_expert_detail_id','tma_comments',
                'tma_upload_date','tma_reupload_date','tma_allocated_date','tma_evaluation_date','is_tma_draft']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'subject_code' => 'cleanEncodeUTF8',
                        'result' => 'cleanEncodeUTF8',
                        'is_appear' => 'cleanEncodeUTF8',
                        'course_group_id' => 'cleanEncodeUTF8',
                        'is_tma' => 'cleanEncodeUTF8',
                        'is_transfer_of_credit' => 'cleanEncodeUTF8',
                        'transfer_of_credit_theory_mark' => 'cleanEncodeUTF8',
                        'transfer_of_credit_practical_mark' => 'cleanEncodeUTF8',
                        'transfer_of_credit_status' => 'cleanEncodeUTF8',
                        'tma_media_id' => 'cleanEncodeUTF8',
                        'theory_marks' => 'cleanEncodeUTF8',
                        'practical_marks' => 'cleanEncodeUTF8',
                        'tma_marks' => 'cleanEncodeUTF8',
                        'tma_revised_marks' => 'cleanEncodeUTF8',
                        'tma_weightage_marks' => 'cleanEncodeUTF8',
                        'is_tma_checked' => 'cleanEncodeUTF8',
                        'tma_status' => 'cleanEncodeUTF8',
                        'tma_received' => 'cleanEncodeUTF8',
                        'tma_medium_code' => 'cleanEncodeUTF8',
                        'tma_q1_mark' => 'cleanEncodeUTF8',
                        'tma_q2_mark' => 'cleanEncodeUTF8',
                        'tma_q3_mark' => 'cleanEncodeUTF8',
                        'tma_q4_mark' => 'cleanEncodeUTF8',
                        'tma_q5_mark' => 'cleanEncodeUTF8',
                        'tma_q6_mark' => 'cleanEncodeUTF8',
                        'tma_allocation_status' => 'cleanEncodeUTF8',
                        'tma_evaluation_status' => 'cleanEncodeUTF8',
                        'subject_expert_id' => 'cleanEncodeUTF8',
                        'subject_expert_detail_id' => 'cleanEncodeUTF8',
                        'tma_comments' => 'cleanEncodeUTF8',
                        'tma_upload_date' => 'cleanEncodeUTF8',
                        'tma_reupload_date' => 'cleanEncodeUTF8',
                        'tma_allocated_date' => 'cleanEncodeUTF8',
                        'tma_evaluation_date' => 'cleanEncodeUTF8',
                        'is_tma_draft' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'subject_code' => 'cleanEncodeUTF8',
                        'result' => 'cleanEncodeUTF8',
                        'is_appear' => 'cleanEncodeUTF8',
                        'course_group_id' => 'cleanEncodeUTF8',
                        'is_tma' => 'cleanEncodeUTF8',
                        'is_transfer_of_credit' => 'cleanEncodeUTF8',
                        'transfer_of_credit_theory_mark' => 'cleanEncodeUTF8',
                        'transfer_of_credit_practical_mark' => 'cleanEncodeUTF8',
                        'transfer_of_credit_status' => 'cleanEncodeUTF8',
                        'tma_media_id' => 'cleanEncodeUTF8',
                        'theory_marks' => 'cleanEncodeUTF8',
                        'practical_marks' => 'cleanEncodeUTF8',
                        'tma_marks' => 'cleanEncodeUTF8',
                        'tma_revised_marks' => 'cleanEncodeUTF8',
                        'tma_weightage_marks' => 'cleanEncodeUTF8',
                        'is_tma_checked' => 'cleanEncodeUTF8',
                        'tma_status' => 'cleanEncodeUTF8',
                        'tma_received' => 'cleanEncodeUTF8',
                        'tma_medium_code' => 'cleanEncodeUTF8',
                        'tma_q1_mark' => 'cleanEncodeUTF8',
                        'tma_q2_mark' => 'cleanEncodeUTF8',
                        'tma_q3_mark' => 'cleanEncodeUTF8',
                        'tma_q4_mark' => 'cleanEncodeUTF8',
                        'tma_q5_mark' => 'cleanEncodeUTF8',
                        'tma_q6_mark' => 'cleanEncodeUTF8',
                        'tma_allocation_status' => 'cleanEncodeUTF8',
                        'tma_evaluation_status' => 'cleanEncodeUTF8',
                        'subject_expert_id' => 'cleanEncodeUTF8',
                        'subject_expert_detail_id' => 'cleanEncodeUTF8',
                        'tma_comments' => 'cleanEncodeUTF8',
                        'tma_upload_date' => 'cleanEncodeUTF8',
                        'tma_reupload_date' => 'cleanEncodeUTF8',
                        'tma_allocated_date' => 'cleanEncodeUTF8',
                        'tma_evaluation_date' => 'cleanEncodeUTF8',
                        'is_tma_draft' => 'cleanEncodeUTF8',
                    ]
                ]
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
            $modelAQ->andWhere($tableName . '.student_id =:studentId', [':studentId' => $params['studentId']]);
        }

        if (isset($params['subjectCode'])) {
            $modelAQ->andWhere($tableName . '.subject_code =:subjectCode', [':subjectCode' => $params['subjectCode']]);
        }
        
        if (isset($params['isTma'])) {
            $modelAQ->andWhere($tableName . '.is_tma =:isTma', [':isTma' => $params['isTma']]);
        }

        if (isset($params['isTmaEvaluated'])) {
            $modelAQ->andWhere($tableName . '.tma_evaluation_status =:isTmaEvaluated', [':isTmaEvaluated' => $params['isTmaEvaluated']]);
        }

        if (isset($params['inTmaEvaluated'])) {
            $modelAQ->andWhere(['IN', $tableName. '.tma_evaluation_status', $params['inTmaEvaluated']]);
        }
        
        if (isset($params['isTmaAllocated'])) {
            $modelAQ->andWhere($tableName . '.tma_allocation_status =:isTmaAllocated', [':isTmaAllocated' => $params['isTmaAllocated']]);
        }

        if (isset($params['inTmaAllocated'])) {
            $modelAQ->andWhere(['IN', $tableName. '.tma_allocation_status', $params['inTmaAllocated']]);
        }
        
        if (isset($params['courseGroupId'])) {
            $modelAQ->andWhere($tableName . '.course_group_id =:courseGroupId', [':courseGroupId' => $params['courseGroupId']]);
        }
        
        if (isset($params['joinWithSubject']) && in_array($params['joinWithSubject'], ['innerJoin', 'leftJoin', 'rightJoin'])) {
            $modelAQ->{$params['joinWithSubject']}('subject', 'subject.code = student_subject.subject_code');

            if (isset($params['isPractical'])) {
                $modelAQ->andWhere('subject.is_practical =:isPractical', [':isPractical' => $params['isPractical']]);
            }
            if (isset($params['isVocational'])) {
                $modelAQ->andWhere('subject.is_vocational =:isVocational', [':isVocational' => $params['isVocational']]);
            }
        }

        if (isset($params['joinWithStudentSubjectTmaLog']) && in_array($params['joinWithStudentSubjectTmaLog'], ['innerJoin', 'leftJoin', 'rightJoin'])) {
            $modelAQ->{$params['joinWithStudentSubjectTmaLog']}('student_subject_tma_log tmaUploadAcademicYear', 'tmaUploadAcademicYear.student_id = student_subject.student_id AND student_subject.subject_code = tmaUploadAcademicYear.subject_code');

            if (isset($params['academicYearCode'])) {
                $modelAQ->andWhere('tmaUploadAcademicYear.academic_year_code =:academicYearCode', [':academicYearCode' => $params['academicYearCode']]);
            }

            if (isset($params['blockCodeTmaLog'])) {
                $modelAQ->andWhere('tmaUploadAcademicYear.block_code =:blockCodeTmaLog', [':blockCodeTmaLog' => $params['blockCodeTmaLog']]);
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
        
        if(isset($params['inResultStatus'])){
            $modelAQ->andWhere(['IN', $tableName. '.result', $params['inResultStatus']]);
        }
        
        if(isset($params['inTmaReceived'])){
            $modelAQ->andWhere(['IN', $tableName. '.tma_received', $params['inTmaReceived']]);
        }

        if(isset($params['isTmaReceived'])){
            $modelAQ->andWhere($tableName . '.tma_received =:isTmaReceived', [':isTmaReceived' => $params['isTmaReceived']]);
        }
        
        if(isset($params['tocStatus'])){
            $modelAQ->andWhere($tableName . '.transfer_of_credit_status =:tocStatus', [':tocStatus' => $params['tocStatus']]);
        }

        if(isset($params['tmaMediumCode']) && !empty($params['tmaMediumCode'])){
            $modelAQ->andWhere($tableName . '.tma_medium_code =:tmaMediumCode', [':tmaMediumCode' => $params['tmaMediumCode']]);
        }

        if(isset($params['tmaAllocatedDate']) && !empty($params['tmaAllocatedDate'])){
            $modelAQ->andWhere($tableName . '.tma_allocated_date =:tmaAllocatedDate', [':tmaAllocatedDate' => $params['tmaAllocatedDate']]);
        }

        if(isset($params['tmaReUploadDate']) && !empty($params['tmaReUploadDate'])){
            $modelAQ->andWhere($tableName . '.tma_reupload_date =:tmaReUploadDate', [':tmaReUploadDate' => $params['tmaReUploadDate']]);
        }

        if(isset($params['tmaUploadDateGreaterThanAndEqual']) && !empty($params['tmaUploadDateGreaterThanAndEqual'])){
            $modelAQ->andWhere($tableName . '.tma_upload_date >= :tmaUploadDateGreaterThanAndEqual', [':tmaUploadDateGreaterThanAndEqual' => $params['tmaUploadDateGreaterThanAndEqual']]);
        }

        if(isset($params['isTmaReUploadDateNull'])){
            $modelAQ->andWhere($tableName . '.tma_reupload_date IS NULL');
        }

        // Check For TMA Uploaded or Re-uploaded with Days check condition 
        if (isset($params['tmaReuploadCheckCondition']) && !empty($params['tmaReuploadCheckCondition'])) {
            $subParams = $params['tmaReuploadCheckCondition'];
            if(!empty($subParams['inTmaReceived']) && !empty($subParams['tmaUploadDateDaysCheck']) && !empty($subParams['inTmaReceivedForDateCheck'])){
                
                $modelAQ->andWhere(['OR', 
                    ['OR',
                        ['IN', 'student_subject.tma_received', $subParams['inTmaReceived']],
                        ['IS','student_subject.tma_received', NULL]
                    ],
                    ['AND',
                        ['IN','student_subject.tma_received', $subParams['inTmaReceivedForDateCheck']],
                        ['>=', 'student_subject.tma_upload_date', new \yii\db\Expression("DATE(NOW() - INTERVAL ".$subParams['tmaUploadDateDaysCheck']." DAY)") ]
                    ] 
                ]);
            }

        }

        if (isset($params['tmaUploadGreaterThan7DaysCheck']) && !empty($params['tmaUploadGreaterThan7DaysCheck'])) {
            // tma_upload_date  >= DATE(NOW() - INTERVAL 7 DAY)
            $modelAQ->andWhere($tableName . '.tma_upload_date < DATE(NOW() -INTERVAL :tmaUploadGreaterThan7DaysCheck DAY)', [':tmaUploadGreaterThan7DaysCheck' => $params['tmaUploadGreaterThan7DaysCheck']]);
        }

        if (isset($params['isNullTMAMarks'])) {
            $modelAQ->andWhere($tableName . ".tma_marks IS NULL");
        }

        if (isset($params['isNullTMAReceived'])) {
            $modelAQ->andWhere($tableName . ".tma_received IS NULL OR " . $tableName . ".tma_received = 0");
        }
        
        if (isset($params['joinWithStudent']) && in_array($params['joinWithStudent'], ['innerJoin', 'leftJoin', 'rightJoin'])) {
            $modelAQ->{$params['joinWithStudent']}('student', 'student.id = student_subject.student_id');

            if (isset($params['joinStudyCenter'])) {
                $modelAQ->{$params['joinStudyCenter']}('study_center', 'study_center.id = student.study_center_id');
            }

            if (isset($params['studyCenterId'])) {
                $modelAQ->andWhere('student.study_center_id =:studyCenterId', [':studyCenterId' => $params['studyCenterId']]);
            }
            
            if (isset($params['joinPcpStudyCenter'])) {
                $modelAQ->{$params['joinPcpStudyCenter']}('study_center', 'study_center.id = student.pcp_centre_id');
            }
            
            if (isset($params['pcpCentreId'])) {
                $modelAQ->andWhere('student.pcp_centre_id =:pcpCentreId', [':pcpCentreId' => $params['pcpCentreId']]);
            }

            if (isset($params['regionalCode'])) {
                $modelAQ->andWhere('student.regional_code =:regionalCode', [':regionalCode' => $params['regionalCode']]);
            }
        }

        if (isset($params['joinMedia'])) {
            $modelAQ->innerJoin('media', 'media.id = student_subject.tma_media_id');
        }
        else if(isset($params['leftJoinMedia'])) {
            $modelAQ->leftJoin('media', 'media.id = student_subject.tma_media_id');
        }

        if (isset($params['joinTmaMedium'])) {
            $modelAQ->{$params['joinTmaMedium']}('medium', 'medium.code = student_subject.tma_medium_code');

        }

        if (isset($params['joinSubjectExpert'])) {
            $modelAQ->{$params['joinSubjectExpert']}('subject_expert', 'subject_expert.id = student_subject.subject_expert_id');

        }

        if (isset($params['joinSubject'])) {
            $modelAQ->{$params['joinSubject']}('subject', 'subject.code = student_subject.subject_code');

        }
        

        if (isset($params['joinRegional'])) {
            $modelAQ->{$params['joinRegional']}('regional', 'regional.code = student.regional_code');

        }
        
        $rawSql = $modelAQ->createCommand()->getRawSql();
       //echo $rawSql;exit;
        if($rawSql == 'SELECT `student_subject`.* FROM `student_subject`'){
            throw new \components\exceptions\AppException('Student Subject Model parameter empty case.');
        }
        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public static function findByStudentId($studentId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId], $params));
    }
    
    public static function findByStudyCenterId($studyCentreId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studyCenterId' => $studyCentreId], $params));
    }
    
    public static function findByPcpCentreId($studyCentreId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['pcpCentreId' => $studyCentreId], $params));
    }
    
    public static function findByRegionalCode($regionalCode, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['regionalCode' => $regionalCode], $params));
    }

    public static function findBySubjectCode($subjectCode, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['subjectCode' => $subjectCode], $params));
    }
    
    public static function findByKeys($params = [])
    {
        return self::findByParams($params);
    }
    
    public static function getStudentSubject($studentId, $params = [])
    {
        $isMultipleStudents = is_array($studentId) ? true : false;
        $query =  self::find()
                ->select('student_subject.*, subject.name')
                ->leftJoin('subject', 'subject.code = student_subject.subject_code')
                ->orderBy(['subject.name' => SORT_ASC]);
        
        if($isMultipleStudents) {
            $query->where(['IN','student_subject.student_id', $studentId]);
        } else {
            $query->where('student_subject.student_id=:studentId', [':studentId' => $studentId]);
        }
        
        if(!empty($params) && !empty($params['onDemand'])){
            $query->andWhere('subject.on_demand=:onDemand', [':onDemand' => $params['onDemand']]);
        }        
        if(!empty($params) && !empty($params['notToc'])){
            $query->andWhere('student_subject.is_transfer_of_credit=:notToc', [':notToc' => self::IS_TOC_NO]);
        }
        if(!empty($params) && !empty($params['isToc'])){
            $query->andWhere('student_subject.is_transfer_of_credit=:isToc', [':isToc' => self::IS_TOC_YES]);
        }   
        if(!empty($params) && !empty($params['isAppear'])){
            $query->andWhere('student_subject.is_appear=:isAppear', [':isAppear' => self::IS_APPEAR_YES]);
        }
        if(!empty($params) && !empty($params['notAppear'])){
            $query->andWhere('student_subject.is_appear=:notAppear', [':notAppear' => self::IS_APPEAR_NO]);
        }
        if(!empty($params) && !empty($params['notResultBlocked'])){
            $query->andWhere('student_subject.result!=:notResultBlocked', [':notResultBlocked' => self::IS_BLOCKED]);
        }
        if(!empty($params) && !empty($params['isPractical'])){
            $query->andWhere('subject.is_practical=:isPractical', [':isPractical' => Subject::IS_PRACTICAL_YES]);
        }
        if(!empty($params) && isset($params['notVocational'])){
            $query->andWhere('subject.is_vocational=:notVocational', [':notVocational' => Subject::IS_VOCATIONAL_NO]);
        }
        if (isset($params['courseCode'])) {
            if (is_array($params['courseCode'])) {
                $query->andWhere(['in', 'subject.course_code', $params['courseCode']]);
            } else {
                $query->andWhere('subject.course_code =:courseCode', [':courseCode' => $params['courseCode']]);
            }
        }
        //print_r($query->createCommand()->getRawSql());exit;
        $studentSubject =  $query->asArray()
                ->all();
        $list = [];
        if ($studentSubject !== NULL) {
            foreach ($studentSubject as $value) {
                if($isMultipleStudents){
                    $list[$value['student_id']][$value['subject_code']] = $value['name'].'-'.$value['subject_code'];
                }else{
                    $list[$value['subject_code']] = $value['name'].'-'.$value['subject_code'];
                }
            }
        }
       
        return $list;
    }
    
    public static function getStudentPracticalSubject($studentId, $params = [])
    {
        $query = self::find()
                ->select('student_subject.*, subject.name')
                ->leftJoin('subject', 'subject.code = student_subject.subject_code')
                ->where('student_subject.student_id=:studentId', [':studentId' => $studentId])
                ->andWhere('subject.is_practical=:isPractical', [':isPractical' => 1])
                ->orderBy(['subject.name' => SORT_ASC]);
        
        if(!empty($params) && !empty($params['notToc'])){
            $query->andWhere('student_subject.is_transfer_of_credit=:notToc', [':notToc' => self::IS_TOC_NO]);
        }
        $studentSubject =  $query->asArray()
                ->all();
        $list = [];
        if ($studentSubject !== NULL) {
            foreach ($studentSubject as $value) {
                $list[$value['subject_code']] = $value['name'].'-'.$value['subject_code'];
            }
        }
       
        return $list;
    }
    
    public static function checkScienceSubject($studentId = NULL)
    {
        if($studentId === NULL){
            return false;
        }
        
        $subjects =  self::find()
                ->select('student_subject.*, subject.name')
                ->leftJoin('subject', 'subject.code = student_subject.subject_code')
                ->where('student_subject.student_id=:studentId', [':studentId' => $studentId])
                ->andWhere('subject.is_science=:isScience', [':isScience' => 1])
                ->orderBy(['subject.name' => SORT_ASC])
                ->asArray()
                ->all();
        
        if(empty($subjects)){
            return false;
        }
        
        return true;
    }
    
    public static function getStudentTOCSubjects($studentId, $params = []){
          return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId], $params));
    }
    
    /**
     * save record**
     * @param type $data
     * @return boolean
     * @throws \Exception
     * @throws \components\exceptions\AppException
     */
    public function saveRecord($data) {
        
        try {
            $isSubjectExist = StudentSubject::findByStudentId($data['studentId'], [
                'subjectCode' => $data['subjectCode'],
                'existOnly' => true
            ]);

            if($isSubjectExist){
                return false;
            }
            $model = new StudentSubject;
            $model->student_id = $data['studentId'];
            $model->subject_code = $data['subjectCode'];
            $model->course_group_id = CourseGroupSubject::getCode($data['subjectCode']);
            $model->created_by = $data['studentId'];
            if(!$model->save()) {
                throw new \components\exceptions\AppException(\components\Helper::convertModelErrorsToString($model->errors));
            }
        }
        catch (\Exception $ex) {
            throw $ex;
        }
        return TRUE;
    }
    
    public static function getAllStudentSubject($studentIds)
    {
        $studentSubject =  self::find()
                ->select('student_subject.*, subject.name, student_id')
                ->leftJoin('subject', 'subject.code = student_subject.subject_code')
                ->andWhere(['IN', 'student_id', $studentIds])
                ->asArray()
                ->all();
        $list = [];
        if ($studentSubject !== NULL) {
            foreach ($studentSubject as $value) {
                $list[$value['student_id']][] = $value['name'].'-'.$value['subject_code'];
            }
        }
        return $list;
    }
    
    public static function getStudentSubjectByCourseGroup($studentId)
    {
        $studentSubject =  self::find()
                ->select(['COUNT(student_subject.subject_code) AS cnt', 'course_group_id'])
                ->where('student_subject.student_id=:studentId', [':studentId' => $studentId])
                ->andWhere('student_subject.is_transfer_of_credit IS NULL OR student_subject.is_transfer_of_credit=:isToc', [':isToc' => StudentSubject::IS_TOC_NO])
                ->groupBy(['course_group_id'])       
                ->asArray()
                ->all();
        $list = [];
        if ($studentSubject !== NULL) {
            foreach ($studentSubject as $value) {
                $list[$value['course_group_id']] = $value['cnt'];
            }
        }
        
        return $list;
    }
    
    public static function getSubjectsEligibleForChange($studentId)
    {
        $studentSubject =  self::find()
                ->select('student_subject.*, subject.name, student_id')
                ->innerJoin('subject', 'subject.code = student_subject.subject_code')
                ->where('student_subject.student_id=:studentId', [':studentId' => $studentId])
                ->andWhere('student_subject.result IS NULL OR student_subject.result = 0 OR student_subject.result = :result', [':result' =>  StudentSubject::IS_FAILED] )
                ->andWhere('student_subject.is_transfer_of_credit = :isTOC ', [':isTOC' =>  StudentSubject::IS_TOC_NO] )
                ->asArray()
                ->all();
        
        $list = [];
        if ($studentSubject !== NULL) {
            foreach ($studentSubject as $value) {
                $list[$value['subject_code']] = $value['name'].'-'.$value['subject_code'];
            }
        }
        return $list;
    }
    
        public static function getSubjectsEligibleForRemove($studentId)
    {
        $studentSubject =  self::find()
                ->select('student_subject.*, subject.name, student_id')
                ->innerJoin('subject', 'subject.code = student_subject.subject_code')
                ->where('student_subject.student_id=:studentId', [':studentId' => $studentId])
                ->andWhere('student_subject.result != :result', [':result' =>  StudentSubject::IS_RESULT_PASS] )
                ->andWhere('student_subject.is_appear=:notAppear', [':notAppear' => self::IS_APPEAR_NO] )
                ->asArray()
                ->all();
        
        $list = [];
        if ($studentSubject !== NULL) {
            foreach ($studentSubject as $value) {
                $list[$value['subject_code']] = $value['name'].'-'.$value['subject_code'];
            }
        }
       
        return $list;
    }
    
    public static function AddExistingSubjects($studentId, $subjectCode)
    {
        $studentSubjectModel = self::findByStudentId($studentId, [
            'subjectCode' => $subjectCode
        ]);
        if(empty($studentSubjectModel)){
            $studentSubjectModel = new StudentSubject;
            $studentSubjectModel->student_id = $studentId;
            $studentSubjectModel->subject_code = $subjectCode;
            $studentSubjectModel->course_group_id = 0;
            $studentSubjectModel->created_by = $studentId;
            $studentSubjectModel->modified_by = $studentId;
            $studentSubjectModel->save();
        }
    }
    
    public static function updateTma($studentId, $params = NULL)
    {
        if(empty($params) || empty($params['selectedSubjects'])){
            return;
        }
        foreach ($params['selectedSubjects'] as $key => $selectedSubject) {
            $studentSubject = self::findByParams([
                'studentId' => $studentId,
                'subjectCode' => $selectedSubject,
                'resultFormat' => caching\ModelCache::RETURN_TYPE_OBJECT
            ]);
            if(!empty($studentSubject) && $studentSubject->is_tma == self::IS_TMA_NO){
                if($params['tmaLateFees']){
                    $studentSubject->tma_received = self::TMA_FEE_RECEIVED;
                }
                $studentSubject->is_tma = self::IS_TMA_YES;
                $studentSubject->save(true, ['is_tma', 'tma_received']);
            }
        }
        return true;
    }
    
    public static function updateResultForChange($subjectCode, $studentId)
    {
        //Find Subject & Set Flag for Applied for Change
        $params = [
            'resultCount' => ModelCache::RETURN_ONE,
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
            'subjectCode' => $subjectCode
        ];
       $studentSubject = \common\models\StudentSubject::findByStudentId($studentId, $params);
        if(!empty($studentSubject)){
            $studentSubject->result = StudentSubject::IS_APPLIED_FOR_CHANGE;
            $studentSubject->save(true, ['result']);
        }
    }
    
    public static function updateOnExamFee($studentId, $subjectCode)
    {
        $params = [
            'resultCount' => ModelCache::RETURN_ONE,
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
            'subjectCode' => $subjectCode
        ];
        $studentSubject = \common\models\StudentSubject::findByStudentId($studentId, $params);
        if(!empty($studentSubject) && $studentSubject->result != self::IS_RESULT_PASS){
            $studentSubject->result = StudentSubject::IS_ATTEMPTED;
            $studentSubject->save(true, ['result']);
        }
    }
    
    public static function changeResultStatus($studentId, $params)
    {
        $queryParams = [
            'resultCount' => ModelCache::RETURN_ONE,
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
            'subjectCode' => $params['subjectCode']
        ];
        $studentSubject = \common\models\StudentSubject::findByStudentId($studentId, $queryParams);
        if(!empty($studentSubject) && $studentSubject->result != self::IS_RESULT_PASS){
            $studentSubject->result = $params['resultStatus'];
            $studentSubject->save(true, ['result']);
        }
    }
    
    public static function saveData($studentId, $params = [])
    {
        $queryParams = [
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
            'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
        ];
        $studentSubjectModels = self::findByStudentId($studentId, $queryParams);
        if(!empty($studentSubjectModels)){
            foreach ($studentSubjectModels as $studentSubjectModels) {
                $studentSubjectModels->delete();
            }
        }
        $subjects = $params['subjects'];
        if(empty($subjects)){
            return;
        }
        foreach ($subjects as $key => $subject) {
            $studentSubject = new \common\models\StudentSubject;
            $studentSubject->student_id = $studentId;
            $studentSubject->subject_code = $subject['code'];
            $studentSubject->course_group_id = isset($subject['coursegroup']) && !empty($subject['coursegroup'])? $subject['coursegroup'] : \common\models\CourseGroupSubject::getCode($subject['code']);
            if(!empty($subject['isOndemand']) 
                    && $subject['isOndemand'] == \common\models\Subject::IS_ON_DEMAND_YES){
                $courseGroupId = $params['courseCode'] == Course::SECONDARY ? CourseGroup::SEC_ODE_GROUP : CourseGroup::SR_SEC_ODE_GROUP;
                $studentSubject->course_group_id = $courseGroupId;
            }
            if(!empty($subject['isToc']) 
                    && $subject['isToc'] == \common\models\StudentPreviousSubject::IS_TOC_YES){
                $studentSubject->is_transfer_of_credit = \common\models\StudentPreviousSubject::IS_TOC_YES;
                $studentSubject->transfer_of_credit_theory_mark = $subject['theory'];
                $studentSubject->transfer_of_credit_practical_mark = $subject['practical'];
                if(!empty($params['isSpecialCategory']) && $params['isSpecialCategory'] == \common\models\Student::SPECIAL_CATEGORY_ITI){
                    $itiCourseGroupId = $params['courseCode'] == Course::SECONDARY ? CourseGroup::SEC_ITI_GROUP : CourseGroup::SR_SEC_ITI_GROUP;
                    $studentSubject->course_group_id = $itiCourseGroupId;
                }
            }
            if(!$studentSubject->validate()){
                throw new \components\exceptions\AppException(\components\Helper::convertModelErrorsToString($studentSubject->getErrors()));
            }
            $studentSubject->save();
        }
    }
    
    public static function getTmaStatusList()
    {
        return [
            self::TMA_STATUS_PENDING => 'Pending',
            self::TMA_STATUS_AI_FREEZE => 'AI Freeze',
            self::TMA_STATUS_RC_FREEZE => 'RC freeze'
        ];
    }
    
    public static function getSubjectResult($studentId, $params = [])
    {
        $list = [];
        $studentSubjects = \common\models\StudentSubject::findByStudentId($studentId, $params);
        if(empty($studentSubjects)){
            return $list;
        }
        foreach($studentSubjects as $studentSubject){
            $list[$studentSubject['subject_code']] = $studentSubject['result'];
        }
        
        return $list;
    }
    
    public static function getTocStatus()
    {
        return [
            self::TOC_STATUS_APPLIED => 'Applied',
            self::TOC_STATUS_VERIFIED => 'Verified',
            self::TOC_STATUS_APPROVED => 'Approved',
            self::TOC_STATUS_REJECTED => 'Rejected'
        ];
    }
    
    public static function getMakerTocStatus()
    {
        return [
            self::TOC_STATUS_APPLIED => 'Applied',
            self::TOC_STATUS_VERIFIED => 'Verified',
        ];
    }
    
    public static function getJDSSSTocStatus()
    {
        return [
            self::TOC_STATUS_VERIFIED => 'Verified',
            self::TOC_STATUS_APPROVED => 'Approved',
            self::TOC_STATUS_REJECTED => 'Rejected'
        ];
    }
    
    public static function getTmsStatus()
    {
        return [
            self::TMA_NOT_RECEIVE => 'Submission pending',
            self::TMA_RECEIVE_AI => 'Submitted at AI',
            self::TMA_RECEIVE_RC => 'Submitted at RC',
            self::TMA_FEE_RECEIVED => 'TMA Late Fee submitted, TMA submission pending',
            self::TMA_UPLOADED_ONLINE => 'Uploaded Online',
            self::TMA_UPLOADED_ONLINE_WITH_LATE_FEE => 'Uploaded Online With Late Fee'
        ];
    }

    public static function getTmaReceivedStatus(){
        return [
            self::TMA_NOT_RECEIVE => 'TMA Not Received',
            self::TMA_RECEIVE_AI => 'TMA Received By AI',
            self::TMA_RECEIVE_RC => 'TMA Received By RC',
            self::TMA_FEE_RECEIVED => 'TMA Late Fee Received',
            self::TMA_UPLOADED_ONLINE => 'TMA Uploaded Online',
            self::TMA_UPLOADED_ONLINE_WITH_LATE_FEE => 'TMA Uploaded Online With Late Fee'
        ]; 
    }

    public static function getTmaAllocatedStatus(){
        return [
            self::TMA_ALLOCATION_STATUS_PENDING => 'TMA Allocation Pending',
            self::TMA_ALLOCATION_STATUS_ALLOCATED => 'TMA Allocated',
            self::TMA_ALLOCATION_STATUS_REALLOCATED => 'TMA Re-Allocated'
            
        ]; 
    }

    public static function getTmaAllocatedUnAllocated(){
        return [
            self::IS_TMA_ALLOCATED_NO => 'TMA UnAllocated',
            self::IS_TMA_ALLOCATED_YES => 'TMA Allocated',
            
            
        ]; 
    }

    public static function getTmaEvaluationStatus(){
        return [
            self::TMA_EVALUATION_STATUS_PENDING => 'TMA Evaluation Pending',
            self::TMA_EVALUATION_STATUS_COMPLETED => 'TMA Evaluated',
        ]; 
    }
    public static function getIsTmaChecked()
    {
        return [
            self::IS_TMA_CHECKED_YES => 'TMA Checked',
            self::IS_TMA_CHECKED_NO => 'TMA Not Checked',
            
        ];
    }

    public static function getIsTmaEvaluated()
    {
        return [
            self::IS_TMA_EVALUATED_YES => 'TMA Evaluated',
            self::IS_TMA_EVALUATED_NO => 'TMA Not Evaluated',
            
        ];
    }
    
    public static function getTmaSubjectWise($studyCenterCode = null, $regionalCode = null, $params = [])
    {
        
        $queryParams = [
            'selectCols' => [
                new \yii\db\Expression('DISTINCT regional.code RCCode'),
                'regional.name RCName',
                'study_center.code AICode',
                'study_center.name AIName',
                'student_subject.subject_code',
                'subject.name SubName',
                
                new \yii\db\Expression("count(student_subject.student_id) TotStudents"),
                
            ],
            'joinStudentSubject' => 'innerjoin',
            'joinStudyCenter' => 'innerJoin',
            'joinRegional' => 'innerjoin',
            'joinSubject' => 'innerjoin',
            'studentSubjectTmaRecieved' => \common\models\StudentSubject::TMA_UPLOADED_ONLINE,
            'groupBy' => ['regional.code', 'study_center.code', 'student_subject.subject_code', 'subject.name'],
            'resultCount' => caching\ModelCache::RETURN_ALL
        ];

        if(!empty($studyCenterCode)){
            $queryParams['studyCenterCode'] = $studyCenterCode;
        }
        if(!empty($regionalCode)){
            $queryParams['regionalCode'] = $regionalCode;
        }

        $records = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        
        return $records;
    }
    
    public static function getTmaUploaded($params = null){
        $queryParams = [
            'selectCols' => [
               'student_subject.id',
                'student_subject.student_id',
                'student_subject.tma_medium_code',
                'student_subject.subject_code',
                'subject.name SubName',
                
                new \yii\db\Expression("count(student_subject.student_id) TotStudents"),
                
            ],
            'joinStudentSubject' => 'innerjoin',
            'joinStudyCenter' => 'innerJoin',
            'joinRegional' => 'innerjoin',
            'joinSubject' => 'innerjoin',
            'studentSubjectTmaRecieved' => \common\models\StudentSubject::TMA_UPLOADED_ONLINE,
            'groupBy' => ['regional.code', 'study_center.code', 'student_subject.subject_code', 'subject.name'],
            'resultCount' => caching\ModelCache::RETURN_ALL
        ];
    }

    public static function getTmaStatus($params = null){
        $queryParams = [
            'selectCols' => [
                new \yii\db\Expression('DISTINCT regional.code RCCode'),
                'regional.name RCName',
                new \yii\db\Expression("COUNT(DISTINCT student_subject.`student_id`) totalStudents"),
                new \yii\db\Expression("COUNT(CASE WHEN student_subject.`tma_received` =0 OR student_subject.`tma_received` is NULL THEN student_subject.`student_id` END) tmaNotReceived"),
                new \yii\db\Expression("COUNT(CASE WHEN student_subject.`tma_received` =1 THEN student_subject.`student_id` END) tmaReceivedAI"),
                new \yii\db\Expression("COUNT(CASE WHEN student_subject.`tma_received` =2 THEN student_subject.`student_id` END) tmaReceivedRC"),
                new \yii\db\Expression("COUNT(CASE WHEN student_subject.`tma_received` =4 THEN student_subject.`student_id` END) tmaUploadedOnline"),
                new \yii\db\Expression("COUNT(CASE WHEN student_subject.`tma_received` =3 THEN student_subject.`student_id` END) tmaFeeReceived"),
                new \yii\db\Expression("COUNT(CASE WHEN student_subject.`tma_received` =5 THEN student_subject.`student_id` END) tmaUploadedOnlineWithLateFee"),
                new \yii\db\Expression("COUNT(CASE WHEN student_subject.`tma_evaluation_status` =0 THEN student_subject.`student_id` END) tmaNotEvaluated"),
                new \yii\db\Expression("COUNT(CASE WHEN student_subject.`tma_evaluation_status` =1 THEN student_subject.`student_id` END) tmaEvaluated"),
                new \yii\db\Expression("COUNT(CASE WHEN student_subject.`tma_allocation_status` =0 THEN student_subject.`student_id` END) tmaAllocationPending"),
                new \yii\db\Expression("COUNT(CASE WHEN student_subject.`tma_allocation_status` =1 THEN student_subject.`student_id` END) tmaAllocated"),
                new \yii\db\Expression("COUNT(CASE WHEN student_subject.`tma_allocation_status` =2 THEN student_subject.`student_id` END) tmaReAllocated")
                
            ],
            'joinWithStudent' => 'innerJoin',
            'joinRegional' => 'innerjoin',
            'joinWithStudentSubjectTmaLog' => 'innerJoin',
            'groupBy' => ['regional.code'],
             //'printQ' => 1,
            'resultCount' => caching\ModelCache::RETURN_ALL
        ];

        $records = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        
        return $records;
    }

    public static function getStudentAndSubjectExpertData($regionalCenterCode = null, $studyCenterCode = null, $params = null){
        

        // $query = StudentSubject::find()
        //     ->select( new \yii\db\Expression("COUNT(student_subject.student_id) as TotStudents")
        //             . ', regional.code as RCCode, regional.name as RCName, study_center.code as AICode, study_center.name as AIName, student_subject.subject_code SubCode, subject.name SubName, student_subject.tma_medium_code MedCode, medium.name MedName, t.totTeachers as total_teachers'
        //             )
        //         ->where('student_subject.tma_evaluation_status = :evalStatus', [':evalStatus' => StudentSubject::TMA_EVALUATION_STATUS_PENDING])
        //         ->andWhere(['IN', 'student_subject.tma_received', [StudentSubject::TMA_UPLOADED_ONLINE, StudentSubject::TMA_UPLOADED_ONLINE_WITH_LATE_FEE]])
            
        //     ->innerJoin('student', 'student.id = student_subject.student_id')
        //     ->innerJoin('subject', 'subject.code = student_subject.subject_code')
        //     ->innerJoin('medium', 'medium.code = student_subject.tma_medium_code');       

        $query = StudentSubject::find();
          $selectParams =[      
                
            'regional.code as RCCode','regional.name as RCName','study_center.code as AICode','study_center.name as AIName','student_subject.subject_code SubCode','subject.name SubName', 'student_subject.tma_medium_code MedCode','medium.name MedName', 't.totTeachers AS total_teachers,'
                       .new \yii\db\Expression("SUM(if(student_subject.tma_allocation_status = '0', 1, 0)) AS unallocated_students"),
                        new \yii\db\Expression("SUM(if(student_subject.tma_allocation_status = '1', 1, 0)) AS allocated_students"),
                        new \yii\db\Expression("COUNT(student_subject.student_id) AS TotStudents")
                        
                        ];
                 $query ->where('student_subject.tma_evaluation_status = :evalStatus', [':evalStatus' => StudentSubject::TMA_EVALUATION_STATUS_PENDING])
                
                 ->andWhere(['IN', 'student_subject.tma_received', [StudentSubject::TMA_UPLOADED_ONLINE, StudentSubject::TMA_UPLOADED_ONLINE_WITH_LATE_FEE]])
                
                ->innerJoin('student', 'student.id = student_subject.student_id')
                ->innerJoin('subject', 'subject.code = student_subject.subject_code')
                ->innerJoin('medium', 'medium.code = student_subject.tma_medium_code');
                 $query->select($selectParams);
         
        $query2 = SubjectExpertDetail::find()
            ->select( new \yii\db\Expression("COUNT(distinct subject_expert_detail.subject_expert_id) as totTeachers")
                    . ', subject_expert_detail.subject_code, subject_expert_detail.medium_code'
                    )
            
            ->innerJoin('subject_expert', 'subject_expert.id = subject_expert_detail.subject_expert_id')
            ->andWhere('subject_expert.is_deleted != 1 AND subject_expert.status = 1');
        if (!empty($studyCenterCode)) {
            $query2->andWhere('subject_expert.study_center_id =:studyCenterId AND subject_expert.study_center_id IS NOT NULL', [':studyCenterId' => $studyCenterCode]);
        }
        $query2->groupBy('subject_expert_detail.subject_code, subject_expert_detail.medium_code, subject_expert_detail.subject_expert_id');
        $query->leftJoin(['t' => $query2], 't.subject_code = student_subject.subject_code and t.medium_code = student_subject.tma_medium_code ');
        $query->groupBy('student_subject.subject_code, student_subject.tma_medium_code');

        
        if (!empty($regionalCenterCode)) {
            $query->andWhere('student.regional_code =:regionalCode AND student.regional_code IS NOT NULL', [':regionalCode' => $regionalCenterCode]);
            $query->innerJoin('regional', 'regional.code = student.regional_code');
        }

        if (!empty($studyCenterCode)) {
            $query->andWhere('student.study_center_id =:studyCenterId AND student.study_center_id IS NOT NULL', [':studyCenterId' => $studyCenterCode]);
            $query->innerJoin('study_center', 'study_center.id = student.study_center_id');
        }
        
        if (isset($params['subjectCode']) && !empty($params['subjectCode'])) {
            $query->andWhere('student_subject.subject_code =:subjectCode', [':subjectCode' => $params['subjectCode']]);
        }
        if(isset($params['tmaMediumCode']) && !empty($params['tmaMediumCode'])){
            $query->andWhere('student_subject.tma_medium_code =:tmaMediumCode', [':tmaMediumCode' => $params['tmaMediumCode']]);
        }

        if (isset($params['tmaAllocationStatus']) && in_array($params['tmaAllocationStatus'], [0,1])) {
            $query->andWhere('student_subject.tma_allocation_status =:tmaAllocationStatus', [':tmaAllocationStatus' => $params['tmaAllocationStatus']]);
        }
        
        $records = $query->asArray()->all();
        

        //echo $query->createCommand()->rawSql;exit;
        
        return $records;
    }

    public static function getStudentAndSubjectExpertDataRegionWise($params = null){
    
        

        $query = StudentSubject::find();
          $selectParams =[      
                
            'regional.code as RCCode','regional.name as RCName','student_subject.subject_code SubCode','subject.name SubName', 'student_subject.tma_medium_code MedCode','medium.name MedName', 't.totTeachers AS total_teachers,'
                       .new \yii\db\Expression("SUM(if(student_subject.tma_allocation_status = '0', 1, 0)) AS unallocated_students"),
                        new \yii\db\Expression("SUM(if(student_subject.tma_allocation_status = '1', 1, 0)) AS allocated_students"),
                        new \yii\db\Expression("COUNT(student_subject.student_id) AS TotStudents")
                        
                        ];
                 $query->where('student_subject.tma_evaluation_status = :evalStatus', [':evalStatus' => StudentSubject::TMA_EVALUATION_STATUS_PENDING])
                
                 ->andWhere(['IN', 'student_subject.tma_received', [StudentSubject::TMA_UPLOADED_ONLINE, StudentSubject::TMA_UPLOADED_ONLINE_WITH_LATE_FEE]])
                
                ->innerJoin('student', 'student.id = student_subject.student_id')
                ->innerJoin('subject', 'subject.code = student_subject.subject_code')
                ->innerJoin('medium', 'medium.code = student_subject.tma_medium_code');
                 $query->select($selectParams);
         
        $query2 = SubjectExpertDetail::find()
            ->select( new \yii\db\Expression("COUNT(distinct subject_expert_detail.subject_expert_id) as totTeachers")
                    . ', subject_expert_detail.subject_code, subject_expert_detail.medium_code'
                    )
            ->andWhere('subject_expert.is_deleted != 1 AND subject_expert.status = 1 AND subject_expert.regional_code =:regionalCode',[':regionalCode' => $params['regionalCode']])
            ->innerJoin('subject_expert', 'subject_expert.id = subject_expert_detail.subject_expert_id');

        // if (!empty($studyCenterCode)) {
        //     $query2->andWhere('subject_expert.study_center_id =:studyCenterId AND subject_expert.study_center_id IS NOT NULL', [':studyCenterId' => $studyCenterCode]);
        // }
        $query2->groupBy('subject_expert_detail.subject_code, subject_expert_detail.medium_code,');
        $query->leftJoin(['t' => $query2], 't.subject_code = student_subject.subject_code and t.medium_code = student_subject.tma_medium_code ');
        $query->groupBy('student_subject.subject_code, student_subject.tma_medium_code');

        
        // if (!empty($regionalCenterCode)) {
            $query->andWhere('student.regional_code =:regionalCode AND student.regional_code IS NOT NULL', [':regionalCode' => $params['regionalCode']]);
            $query->innerJoin('regional', 'regional.code = student.regional_code');
        //}

        if (!empty($studyCenterCode)) {
            $query->andWhere('student.study_center_id =:studyCenterId AND student.study_center_id IS NOT NULL', [':studyCenterId' => $studyCenterCode]);
            $query->innerJoin('study_center', 'study_center.id = student.study_center_id');
        }
        
        if (isset($params['subjectCode']) && !empty($params['subjectCode'])) {
            $query->andWhere('student_subject.subject_code =:subjectCode', [':subjectCode' => $params['subjectCode']]);
        }
        if(isset($params['tmaMediumCode']) && !empty($params['tmaMediumCode'])){
            $query->andWhere('student_subject.tma_medium_code =:tmaMediumCode', [':tmaMediumCode' => $params['tmaMediumCode']]);
        }
        if (isset($params['tmaAllocationStatus']) && in_array($params['tmaAllocationStatus'], [0,1])) {
            $query->andWhere('student_subject.tma_allocation_status =:tmaAllocationStatus', [':tmaAllocationStatus' => $params['tmaAllocationStatus']]);
        }
        
        $records = $query->asArray()->all();
        
        // $records = \common\models\Regional::find()
        // ->select([
        //     'tempTable.RCCode',
        //     'tempTable.RCName',
        //     new \yii\db\Expression("SUM(total_teachers) as total_teachers"),
        //     new \yii\db\Expression("SUM(unallocated_students) as unallocated_students"),
        //     new \yii\db\Expression("SUM(allocated_students) as allocated_students"),
        //     new \yii\db\Expression("SUM(TotStudents) as TotStudents")
        // ])
        // ->leftJoin(['tempTable' => $query],'tempTable.RCCode = regional.code')
        // ->where('regional.code =:code',[':code' => $params['regionalCode']])
        // ;// ->asArray()->all();
        // echo $records->createCommand()->rawSql;exit;
        
        return $records;
    }
    public static function getAllocatedAndUnallocatedDataRegionWise($params = null){
    
        

        $query = StudentSubject::find();
          $selectParams =[      
                
            'regional.code AS RCCode',
            'regional.name AS RCName',
            't.totTeachers AS total_teachers,'
                       .new \yii\db\Expression("SUM(if(student_subject.tma_allocation_status = '0', 1, 0)) AS unallocated_students"),
                        new \yii\db\Expression("SUM(if(student_subject.tma_allocation_status = '1', 1, 0)) AS allocated_students"),
                        new \yii\db\Expression("COUNT(student_subject.student_id) AS TotStudents")
                        
                        ];
                 $query->where('student_subject.tma_evaluation_status = :evalStatus', [':evalStatus' => StudentSubject::TMA_EVALUATION_STATUS_PENDING])
                
                 ->andWhere(['IN', 'student_subject.tma_received', [StudentSubject::TMA_UPLOADED_ONLINE, StudentSubject::TMA_UPLOADED_ONLINE_WITH_LATE_FEE]])
                
                ->innerJoin('student', 'student.id = student_subject.student_id');
                 $query->select($selectParams);
         
        $query2 = SubjectExpertDetail::find()
            ->select( new \yii\db\Expression("COUNT(distinct subject_expert_detail.subject_expert_id) as totTeachers").',subject_expert.regional_code')
            ->andWhere('subject_expert.is_deleted != 1 AND subject_expert.status = 1')
            ->innerJoin('subject_expert', 'subject_expert.id = subject_expert_detail.subject_expert_id');

        
        $query2->groupBy('subject_expert.regional_code');
        $query->leftJoin(['t' => $query2], 't.regional_code = student.regional_code');
        $query->groupBy('regional.code');

        $query->andWhere('student.regional_code IS NOT NULL');
        $query->innerJoin('regional', 'regional.code = student.regional_code');
        
        if (isset($params['regionalCode']) && !empty($params['regionalCode'])) {
            $query->andWhere('regional.code =:regionalCode', [':regionalCode' => $params['regionalCode']]);
        }

        if (isset($params['tmaAllocationStatus']) && in_array($params['tmaAllocationStatus'], [0,1])) {
            $query->andWhere('student_subject.tma_allocation_status =:tmaAllocationStatus', [':tmaAllocationStatus' => $params['tmaAllocationStatus']]);
        }
        
        $records = $query->asArray()->all();
        return $records;
    }

    public static function getAggregateTmaUploadReportAiWise($regionalCenterCode,$params = null){
    
        

        $query = StudentSubject::find();
          $selectParams =[      
                
            'regional.code AS RCCode',
            'regional.name AS RCName',
            'study_center.code AS AICode',
            'study_center.name AS AIName',
            'study_center.id AS AIId',
            't.totTeachers AS total_teachers,'
                       .new \yii\db\Expression("SUM(if(student_subject.tma_allocation_status = '0', 1, 0)) AS unallocated_students"),
                        new \yii\db\Expression("SUM(if(student_subject.tma_allocation_status = '1', 1, 0)) AS allocated_students"),
                        new \yii\db\Expression("COUNT(student_subject.student_id) AS TotStudents")
                        
                        ];
                 $query->where('student_subject.tma_evaluation_status = :evalStatus', [':evalStatus' => StudentSubject::TMA_EVALUATION_STATUS_PENDING])
                
                 ->andWhere(['IN', 'student_subject.tma_received', [StudentSubject::TMA_UPLOADED_ONLINE, StudentSubject::TMA_UPLOADED_ONLINE_WITH_LATE_FEE]])
                
                ->innerJoin('student', 'student.id = student_subject.student_id');
                 $query->select($selectParams);
         
            $query2 = SubjectExpertDetail::find()
            ->select( new \yii\db\Expression("COUNT(distinct subject_expert_detail.subject_expert_id) as totTeachers").',subject_expert.regional_code, subject_expert.study_center_id')
            
            ->innerJoin('subject_expert', 'subject_expert.id = subject_expert_detail.subject_expert_id')
            ->andWhere('subject_expert.is_deleted != 1 AND subject_expert.status = 1');
        
            $query2->andWhere(' subject_expert.study_center_id IS NOT NULL');
        
        $query2->groupBy('subject_expert.regional_code, subject_expert.study_center_id');
        $query->leftJoin(['t' => $query2], 't.regional_code = student.regional_code AND t.study_center_id = student.study_center_id');
        $query->groupBy('regional.code, study_center.id');


        
        if (!empty($regionalCenterCode)) {
            $query->andWhere('student.regional_code =:regionalCode AND student.regional_code IS NOT NULL', [':regionalCode' => $regionalCenterCode]);
            $query->innerJoin('regional', 'regional.code = student.regional_code');
        }

        
            $query->andWhere(' student.study_center_id IS NOT NULL');
            $query->innerJoin('study_center', 'study_center.id = student.study_center_id');
        
            if (isset($params['studyCenterCode']) && !empty($params['studyCenterCode'])) {
                $query->andWhere('study_center.id =:studyCenterCode', [':studyCenterCode' => $params['studyCenterCode']]);
            }
            if (isset($params['tmaAllocationStatus']) && in_array($params['tmaAllocationStatus'], [0,1])) {
                $query->andWhere('student_subject.tma_allocation_status =:tmaAllocationStatus', [':tmaAllocationStatus' => $params['tmaAllocationStatus']]);
            }
        
        
        $records = $query->asArray()->all();
        return $records;
    }

    public static function getSubjectExpertAndStudentName($regionalCenterCode = null, $studyCenterCode = null, $params = null){
        

        $queryParams = [
            'selectCols' => [
                new \yii\db\Expression("CONCAT( student.regional_code, ' - ', regional.name ) RCName"),
                new \yii\db\Expression("CONCAT( study_center.code, ' - ', study_center.name ) AIName"),
                 new \yii\db\Expression("CONCAT( student_subject.subject_expert_id, ' - ', subject_expert.name ) SubjectExpertName"),
                'student.name StudentName',
                new \yii\db\Expression("CONCAT( student_subject.subject_code, ' - ', subject.name ) SubName"),
                'medium.name MedName',
                new \yii\db\Expression("CASE WHEN student_subject.tma_evaluation_status = 1 THEN 'Evaluated' WHEN student_subject.tma_evaluation_status = 0 THEN 'Not Evaluated' END EvaluationStatus")
            ],
            
            'joinWithStudent' => 'innerJoin',
            'joinStudyCenter' => 'innerJoin',
            'joinRegional' => 'innerjoin',
            'joinWithSubject' => 'innerJoin',
            'joinTmaMedium' => 'innerjoin',
            'joinSubjectExpert' => 'innerjoin',
            
            // 'printQ' => 1,
            
            'orderBy'=>[
               new \yii\db\Expression('RCName'),
               new \yii\db\Expression('AIName')
            ],
            'resultCount' => caching\ModelCache::RETURN_ALL
        ];
        

        if (!empty($regionalCenterCode)) {
            $queryParams['regionalCode'] = $regionalCenterCode;
        }

        if (!empty($studyCenterCode)) {
            $queryParams['studyCenterCode'] = $studyCenterCode;
        }

        $records = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        
        return $records;
    }

    public static function getDocuments($studentId, $params = [])
    {
        $queryParams = [
            'selectCols' => 'student_subject.*, media.cdn_path, media.id AS mediaId, media.created_on',
            'leftJoinMedia' => TRUE,
            'studentId' => $studentId,
            'resultCount' => caching\ModelCache::RETURN_ALL,
            
        ];

        return self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
    }
    
    public function validateMarks($model)
    {
        $tmaDetailModel = TmaDetail::getQuestionsMarks($model->subject_code);

        $marksError = false;
        foreach ($tmaDetailModel as $questionNo => $maxMarks) {
            $field = "tma_q" . $questionNo . "_mark";
            if ($model->$field == '' || $model->$field > $maxMarks) {
                $marksError = true;
                $this->addError($field, 'TMA Que ' . $questionNo . ' Marks required or enter 0 and marks can\'t be greater than ' . $maxMarks);
            }
        }

        if ($model->tma_comments == '' || empty($model->tma_comments)) {
            $this->addError('tma_comments', 'Comments cannot be empty');
            return FALSE;
        }

        return (true && !$marksError);
    }

    public static function getAgniveerAttendanceDropdowns()
    {
        return [
            self::REMOVE_ATTENDANCE => 'Please Select',
            self::ABSENT_IN_THEORY => 'Absent in Theory',
            self::ABSENT_IN_PRACTICAL => 'Absent in Practical',
            self::ABSENT_IN_BOTH => 'Absent in Both',
        ];
    }
}
