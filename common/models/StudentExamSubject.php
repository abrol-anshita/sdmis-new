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

        if (isset($params['studentId'])) {
            $modelAQ->andWhere($tableName . '.student_id =:studentId', [':studentId' => $params['studentId']]);
        }

        if (isset($params['subjectCode'])) {
            $modelAQ->andWhere($tableName . '.subject_code =:subjectCode', [':subjectCode' => $params['subjectCode']]);
        }

        if (isset($params['blockCode'])) {
            $modelAQ->andWhere($tableName . '.block_code =:blockCode', [':blockCode' => $params['blockCode']]);
        }

        if (isset($params['academicYearCode'])) {
            $modelAQ->andWhere($tableName . '.academic_year_code =:academicYearCode', [':academicYearCode' => $params['academicYearCode']]);
        }

        if (isset($params['joinWithSubject']) && in_array($params['joinWithSubject'], ['innerJoin', 'leftJoin', 'rightJoin'])) {
            $modelAQ->{$params['joinWithSubject']}('subject', 'subject.code = student_exam_subject.subject_code');

            if (isset($params['isPractical'])) {
                $modelAQ->andWhere('subject.is_practical =:isPractical', [':isPractical' => $params['isPractical']]);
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
        $activeExamBlock = ExamBlockDate::getActiveExamBlock();

        if (empty($activeExamBlock)) {
            throw new \components\exceptions\AppException('Oops!! No active exam block found');
        }
        $currentDateTime = date('Y-m-d H:i:s');
        $startDateTime = date('Y-m-d 10:00:00', strtotime($activeExamBlock['start_date']));
        $endDateTime = date('Y-m-d 24:00:00', strtotime($activeExamBlock['extension_date']));

        if ($startDateTime > $currentDateTime || $endDateTime < $currentDateTime) {
            return false;
        }
        $studentModel = Student::findById($studentId);
        
        if ($studentModel['stream_code'] == Stream::STREAM_1CODE) {
            if (!in_array($studentModel['application_status'], 
                            [Student::APPLICATION_STATUS_APPROVED, 
                                Student::APPLICATION_STATUS_PROVISIONAL_APPROVED])) {
                return false;
            }
            if ($studentModel['block_code'] == Block::BLOCK_1CODE && $studentModel['existing_learner'] == Student::IS_EXISTING_LEARNER_NO && $studentModel['academic_year_code'] == AcademicYear::ACADEMIC_YEAR_2018) {
                return true;
            }
            elseif (($studentModel['block_code'] == Block::BLOCK_1CODE || $studentModel['block_code'] == Block::BLOCK_2CODE) && $studentModel['existing_learner'] == Student::IS_EXISTING_LEARNER_YES) {
                return true;
            }
            return false;
        }
        elseif ($studentModel['stream_code'] == Stream::STREAM_2CODE) {
            if (!in_array($studentModel['application_status'], 
                            [Student::APPLICATION_STATUS_APPROVED, 
                                Student::APPLICATION_STATUS_PROVISIONAL_APPROVED])) {
                return false;
            }
            if($studentModel['academic_year_code'] == AcademicYear::ACADEMIC_YEAR_2018){
                if($studentModel['is_exam_fee'] == Student::IS_RESULT_BLOCKED_YES){
                    return false;
                }
                return true;
            }
            $result = ExistingStudent::checkValidityExamFee($studentModel['enrollment_no']);
            if (!empty($result) && $result['status'] == 1) {
                return true;
            }
        }
        elseif (($studentModel['stream_code'] == Stream::STREAM_3CODE || $studentModel['stream_code'] == Stream::STREAM_4CODE) && $studentModel['existing_learner'] == Student::IS_EXISTING_LEARNER_YES) {
            $result = ExistingStudent::checkValidityExamFee($studentModel['enrollment_no']);
            if (!empty($result) && $result['status'] == 1) {
                return true;
            }
            return false;
        }
        
        return false;
    }

    public static function getExamSubjectGroups()
    {
        return [
            1 => [312, 315, 339, 346],
            2 => [313, 317, 335, 348],
            3 => [314, 320, 338, 345],
            4 => [330, 331, 333, 347],
            5 => [303, 304, 305, 307, 310, 341, 342],
            6 => [225, 246],
            7 => [222, 248],
            8 => [214, 245],
            9 => [215, 247],
            10 => [204, 205, 207, 208, 210, 228, 231, 232, 233, 235, 236, 237],
        ];
    }
    
    public static function saveData($params)
    {
        if(empty($params) || empty($params['selectedSubjects'])){
            return;
        }
        foreach ($params['selectedSubjects'] as $key => $selectedSubject) {
            $examSubjects = self::findByParams([
                'studentId' => $params['studentId'],
                'academicYearCode' => $params['activeExamBlock']['academic_year_code'],
                'blockCode' => $params['activeExamBlock']['block_code'],
                'subjectCode' => $selectedSubject,
            ]);
            if(empty($examSubjects)){
                $studentExamSubjectModel = new StudentExamSubject;
                $studentExamSubjectModel->student_id = $params['studentId'];
                $studentExamSubjectModel->subject_code = $selectedSubject;
                $studentExamSubjectModel->academic_year_code = $params['activeExamBlock']['academic_year_code'];
                $studentExamSubjectModel->block_code = $params['activeExamBlock']['block_code'];
                if($studentExamSubjectModel->save()){
                    StudentSubject::updateOnExamFee($studentExamSubjectModel->student_id, $selectedSubject);
                }
            }
        }
        return true;
    }
    
    public static function checkExamSubjects($studentId)
    {
        $activeExamBlock = ExamBlockDate::getActiveExamBlock();
        if (empty($activeExamBlock)) {
            throw new \components\exceptions\AppException('Oops!! No active exam block found');
        }
        $examSubjects = self::findByParams([
            'studentId' => $studentId,
            'academicYearCode' => $activeExamBlock['academic_year_code'],
            'blockCode' => $activeExamBlock['block_code'],
            'resultCount' => ModelCache::RETURN_ALL
        ]);
        $subjects = StudentSubject::findByStudentId($studentId, [
            'resultCount' => ModelCache::RETURN_ALL
        ]);
        if(count($subjects) > count($examSubjects)){
            return true;
        }
        return false;
    }

}
