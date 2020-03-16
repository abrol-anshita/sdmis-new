<?php

namespace common\models;

use Yii;
use common\models\base\StudentResult As BaseStudentResult;

/**
 * Description of StudentPreviousSubject
 *
 * @author Pawan Kumar
 */
class StudentResult extends BaseStudentResult
{

    const GRADE_A = 1;
    const GRADE_B = 2;
    const GRADE_C = 3;
    const GRADE_D = 4;
    const GRADE_E = 5;
    
//    const RESULT_PASS = 1;
//    const RESULT_PART_PASS = 2;
//    const RESULT_REAPPEAR = 3;
//    const RESULT_ABSENT = 4;

    const TALENT_PAINTING = 1;
    const TALENT_SINGING = 2;
    const TALENT_DANCING = 3;
    const TALENT_MUSIC  = 4;
    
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

    public static function getGradeDropDown()
    {
        return [
            self::GRADE_A => 'A',
            self::GRADE_B => 'B',
            self::GRADE_C => 'C',
            self::GRADE_D => 'D',
            self::GRADE_E => 'E',
        ];
    }
    
    public static function getResultDropDown()
    {
        return [
            Student::IS_RESULT_PASS => 'P-Pass',
            Student::IS_RESULT_PART_PASS => 'PP-Part Pass',
            Student::IS_RESULT_FAIL => 'R-Reappear',
            Student::IS_RESULT_ABSENT => 'Ab-Absent',
        ];
    }
    
    public static function getTalentDropDown()
    {
        return [
            self::TALENT_PAINTING => 'Painting',
            self::TALENT_SINGING => 'Singing',
            self::TALENT_DANCING => 'Dancing',
            self::TALENT_MUSIC => 'Music',
        ];
    }

    public static function primaryKey()
    {
        return [
            'student_id', 'subject_code'
        ];
    }

    public static function saveData($studentId, $params = [])
    {
        $queryParams = [
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
            'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
        ];
        $previousSubjectModels = StudentPreviousSubject::findByStudentId($studentId, $queryParams);
        foreach ($previousSubjectModels as $previousSubjectModel) {
            $previousSubjectModel->delete();
        }
        $previousSubjects = $params['previousSubjects'];
        if(empty($previousSubjects)){
            return;
        }
        foreach ($previousSubjects as $subjectCode => $previousSubject) {
            $previousSubjectModel = new StudentPreviousSubject();
            $previousSubjectModel->student_id = $studentId;
            $previousSubjectModel->subject_code = $subjectCode;
            $previousSubjectModel->subject_name = Subject::getName($subjectCode);
            $previousSubjectModel->is_transfer_of_credit = !empty($previousSubject['is_toc']) ? self::IS_TOC_YES : self::IS_TOC_NO;
            $previousSubjectModel->transfer_of_credit_thory_mark = !empty($previousSubject['theory']) ? $previousSubject['theory'] : NULL;
            $previousSubjectModel->transfer_of_credit_practical_mark = !empty($previousSubject['practical']) ? $previousSubject['practical'] : NULL;
            $previousSubjectModel->transfer_of_credit_status = self::TOC_STATUS_APPLIED;
            $previousSubjectModel->transfer_of_credit_status = self::TOC_STATUS_APPLIED;
            $previousSubjectModel->modified_by = $studentId;
            $previousSubjectModel->created_by = $studentId;
            if(!$previousSubjectModel->validate()){
                throw new \components\exceptions\AppException(\components\Helper::convertModelErrorsToString($previousSubjectModel->getErrors()));
            }
            $previousSubjectModel->save();
        }
    }
}
