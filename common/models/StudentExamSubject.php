<?php

namespace common\models;

use Yii;
use common\models\base\StudentExamSubject as BaseStudentExamSubject;
use common\models\caching\ModelCache;
use common\models\StudentFee;
use common\models\Student;
use common\models\Stream;
use common\models\Block;

/**
 * This is the  description of StudentExamSubject model class".
 * 
 * @author Nitish Mallick
 *
 */
class StudentExamSubject extends BaseStudentExamSubject
{
    const OCTOBER_EXAM = 12;
    const APRIL_EXAM = 11;
    const IS_FA_YES = 1;
    const IS_FA_NO = 0;

    public static function primaryKey()
    {
        return ['student_id', 'subject_code'];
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
                'attributes' => ['student_id', 'academic_year_code', 'block_code', 'subject_code', 'exam_date','is_appear','is_fa']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'student_id' => 'cleanEncodeUTF8',
                        'academic_year_code' => 'cleanEncodeUTF8',
                        'block_code' => 'cleanEncodeUTF8',
                        'exam_date' => 'cleanEncodeUTF8',
                        'subject_code' => 'cleanEncodeUTF8',
                        'is_appear' => 'cleanEncodeUTF8',
                        'is_fa' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'student_id' => 'cleanEncodeUTF8',
                        'academic_year_code' => 'cleanEncodeUTF8',
                        'block_code' => 'cleanEncodeUTF8',
                        'exam_date' => 'cleanEncodeUTF8',
                        'subject_code' => 'cleanEncodeUTF8',
                        'is_appear' => 'cleanEncodeUTF8',
                        'is_fa' => 'cleanEncodeUTF8',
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

        if(isset($params['distinct'])){
            $modelAQ->distinct();
        }

        if (isset($params['studentId'])) {
            $modelAQ->andWhere($tableName . '.student_id =:studentId', [':studentId' => $params['studentId']]);
        }

        if (isset($params['subjectCode'])) {
            $modelAQ->andWhere($tableName . '.subject_code =:subjectCode', [':subjectCode' => $params['subjectCode']]);
        }

        if(isset($params['inSubjectCodes'])){
            $modelAQ->andWhere(['IN', $tableName . '.subject_code', $params['inSubjectCodes']]);
        }

        if (isset($params['blockCode'])) {
            $modelAQ->andWhere($tableName . '.block_code =:blockCode', [':blockCode' => $params['blockCode']]);
        }

        if (isset($params['isAppear'])) {
            $modelAQ->andWhere($tableName . '.is_appear =:isAppear', [':isAppear' => $params['isAppear']]);
        }

        if (isset($params['isFa'])) {
            $modelAQ->andWhere($tableName . '.is_fa =:isFa', [':isFa' => $params['isFa']]);
        }

        if (isset($params['academicYearCode'])) {
            $modelAQ->andWhere($tableName . '.academic_year_code =:academicYearCode', [':academicYearCode' => $params['academicYearCode']]);
        }

        if (isset($params['joinWithSubject']) && in_array($params['joinWithSubject'], ['innerJoin', 'leftJoin', 'rightJoin'])) {
            $modelAQ->{$params['joinWithSubject']}('subject', 'subject.code = student_exam_subject.subject_code');

            if (isset($params['isPractical'])) {
                $modelAQ->andWhere('subject.is_practical =:isPractical', [':isPractical' => $params['isPractical']]);
            }
            
            if(isset($params['inTmaReceived'])){
             $modelAQ->andWhere(['IN', 'subject'. '.tma_received', $params['inTmaReceived']]);
            }
        }
        
        if (isset($params['joinWithStudentSubject']) && in_array($params['joinWithStudentSubject'], ['innerJoin', 'leftJoin', 'rightJoin'])) {
            $modelAQ->{$params['joinWithStudentSubject']}('student_subject', 'student_subject.subject_code = student_exam_subject.subject_code');
            $modelAQ->andWhere('student_subject.student_id = student_exam_subject.student_id');
            
            if(isset($params['inTmaReceived'])){
             $modelAQ->andWhere(['IN', 'student_subject'. '.tma_received', $params['inTmaReceived']]);
            }
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findByStudentId($studentId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId], $params));
    }

    public static function hasPaymentAccess($studentId)
    {
        $studentModel = Student::findById($studentId);
        if (!in_array($studentModel['stream_code'], [
                    Stream::STREAM_1CODE,
                    Stream::STREAM_2CODE])) {
            return false;
        }
        if ($studentModel['is_result'] == Student::IS_RESULT_BLOCKED_YES) {
            return false;
        }
       
        if (!in_array($studentModel['application_status'], [
                    Student::APPLICATION_STATUS_APPROVED,
                    Student::APPLICATION_STATUS_PROVISIONAL_APPROVED])) {
            return false;
        }
        $isEligibleForExam = Student::isEligibleForExam($studentId, [
            'publicExam' => true
        ]);
        
        if ($isEligibleForExam) {
            return true;
        }
        return false;
    }

    public static function hasExamFaPaymentAccess($studentId)
    {
        $studentModel = Student::findById($studentId);
        if (!in_array($studentModel['stream_code'], [
                    Stream::STREAM_1CODE])) {
            return false;
        }
        
        if ($studentModel['is_result'] == Student::IS_RESULT_BLOCKED_YES) {
            return false;
        }
       
        if (!in_array($studentModel['application_status'], [
                    Student::APPLICATION_STATUS_APPROVED,
                    Student::APPLICATION_STATUS_PROVISIONAL_APPROVED])) {
            return false;
        }
        
        $isEligibleForExam = Student::isEligibleForExamFa($studentId, [
            'publicExam' => true
        ]);
        
        if ($isEligibleForExam) {
            return true;
        }

        return false;
    }

    public static function getExamSubjectGroups()
    {
        return [
            1  => [309, 376],
            2  => [333, 350],
            3  => [303, 304, 305, 307, 310, 341, 342, 343],
            4  => [312, 315, 339, 346],
            5  => [313, 317, 335, 348, 374],
            6  => [330, 331, 337, 347, 373],
            7  => [314, 320, 338, 345, 375],
            8  => [204, 205, 207, 208, 210, 228, 231, 232, 233, 235],
            9  => [236, 237, 238],
            10 => [225, 246],
            11 => [222, 248],
            12 => [215, 247],
            13 => [243, 249, 250],
        ];
    }
    
    public static function getPublicExamSubjectGroups()
    {
        return [
            1  => [203,204, 205, 207, 208, 210, 228, 230, 231, 232, 233, 235, 236, 237, 238],
          //  2  => [245, 246, 247, 248, 285],
            3  => [303, 304, 305, 307, 310, 341, 342, 343, 344], // Group A
            4 => [312,315,333,339], // Group C
            5 => [313,317,335,374], // Group D
            6 => [314,320,338,375], // Group E
            7 => [330,331,337,373] // Group F
        ];
    }

    public static function saveData($params)
    {
        if (empty($params) || empty($params['selectedSubjects'])) {
            return;
        }
        foreach ($params['selectedSubjects'] as $key => $selectedSubject) {
            $examSubjects = self::findByParams([
                        'studentId' => $params['studentId'],
                        'academicYearCode' => $params['activeExamBlock'][0],
                        'blockCode' => $params['activeExamBlock'][1],
                        'subjectCode' => $selectedSubject,
            ]);
            if (empty($examSubjects)) {
                $studentExamSubjectModel = new StudentExamSubject;
                $studentExamSubjectModel->student_id = $params['studentId'];
                $studentExamSubjectModel->subject_code = $selectedSubject;
                $studentExamSubjectModel->academic_year_code = $params['activeExamBlock'][0];
                $studentExamSubjectModel->block_code = $params['activeExamBlock'][1];
                $studentExamSubjectModel->is_fa = ((isset($params['isFaExam']) && $params['isFaExam'] == 1) ? $params['isFaExam'] : 0);
                if ($studentExamSubjectModel->save()) {
                    StudentSubject::updateOnExamFee($studentExamSubjectModel->student_id, $selectedSubject);
                }
            }
        }
        return true;
    }

    public static function checkExamSubjects($studentId, $isFa = 0)
    {
        $activeExamBlock = BlockDate::getActiveExamBlock(Stream::STREAM_1CODE);
        if (empty($activeExamBlock)) {
            return false;
        }
        $examSubjects = self::findByParams([
                    'studentId' => $studentId,
                    'academicYearCode' => $activeExamBlock['academicYearCode'],
                    'blockCode' => $activeExamBlock['blockCode'],
                    'resultCount' => ModelCache::RETURN_ALL,
                    'isFa' => $isFa
        ]);
        $subjects = StudentSubject::findByStudentId($studentId, [
                    'resultCount' => ModelCache::RETURN_ALL
        ]);
        //print_r()
        if (count($subjects) > count($examSubjects)) {
            return true;
        }
        return false;
    }
    
    public static function getExamMonthArr()
    {
        return[
          self::APRIL_EXAM => 'April',
          self::OCTOBER_EXAM => 'October'
        ];
    }

    public static function getAcademicYearArr($currentCode = null)
    {
        $params = [
            'distinct' => true,
            'selectCols' => [
                'academic_year_code'
            ],
            'resultCount' => ModelCache::RETURN_ALL,
            'orderBy' => [
                'academic_year_code' => SORT_DESC
            ],
        ];
        $data = self::findByParams($params);
        $academicArr = [];
        $allAcademicYear = AcademicYear::getAllAcademicYears(['streamCode' => Stream::STREAM_1CODE], $currentCode);
        // echo "<pre>";
        // print_r($allAcademicYear);
        // die;
        if(empty($data)){
            return $academicArr;
        }

        foreach($data as $val){
            $academicArr[$val['academic_year_code']] = $allAcademicYear[$val['academic_year_code']];
        }

        return $academicArr;
    }

    public static function getExamDate($studentId, $params = [])
    {
        if(empty($params['subjectCode']) || empty($params['examYear']) || empty($params['accountSubHead'])){
            return NULL;
        }
        
        $block = substr($params['accountSubHead'], 3, 2);

        if($block == 10){
            $block = Block::BLOCK_2CODE;
        }elseif($block == 04){
            $block = Block::BLOCK_1CODE;
        }
        
        $publicRecords = self::findByStudentId($studentId, [
            'subjectCode' => $params['subjectCode'],
            'academicYearCode' => $params['examYear'],
            'blockCode' => $block,
        ]);
        
        if(empty($publicRecords)){
            return NULL;
        }
        
        return $publicRecords['exam_date'];
    }

    public static function getStudentExamSubjects($studentId)
    {
        $activeExamBlock = BlockDate::getActiveExamBlock(Stream::STREAM_1CODE);
        if (empty($activeExamBlock)) {
            return false;
        }
        $examSubjects = self::findByParams([
            'selectCols' => [
                'subject_code'
            ],
            'studentId' => $studentId,
            'academicYearCode' => $activeExamBlock['academicYearCode'],
            'blockCode' => $activeExamBlock['blockCode'],
            'resultCount' => ModelCache::RETURN_ALL
        ]);

        $subjectList = [];
        if ($examSubjects !== NULL) {
            foreach ($examSubjects as $subject) {
                $subjectList[] = $subject['subject_code'];
            }
        }
        return $subjectList;
    }
}
