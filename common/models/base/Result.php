<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "result".
 *
 * @property int $id
 * @property string $guid
 * @property int $result_type
 * @property string $enrollment_no
 * @property string $student_name
 * @property string $father_name
 * @property string $mother_name
 * @property string $guardian_name
 * @property string $date_of_birth
 * @property int $regional_code
 * @property int $exam_center_code
 * @property string $study_center_code
 * @property string $result
 * @property int $exam_year
 * @property int $exam_month
 * @property int $penalty_tag
 * @property int $is_improvement
 * @property int $created_on
 * @property int $modified_on
 *
 * @property ExamCenter $examCenterCode
 * @property Regional $regionalCode
 * @property StudyCenter $studyCenterCode
 * @property ResultSubject[] $resultSubjects
 * @property Subject[] $subjectCodes
 */
class Result extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'result';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['result_type', 'enrollment_no', 'student_name', 'exam_year', 'exam_month', 'penalty_tag'], 'required'],
            [['result_type', 'regional_code', 'exam_center_code', 'exam_year', 'exam_month', 'penalty_tag', 'is_improvement', 'created_on', 'modified_on'], 'integer'],
            [['date_of_birth'], 'safe'],
            [['guid'], 'string', 'max' => 40],
            [['enrollment_no'], 'string', 'max' => 12],
            [['student_name', 'father_name', 'mother_name', 'guardian_name'], 'string', 'max' => 50],
            [['study_center_code'], 'string', 'max' => 6],
            [['result'], 'string', 'max' => 30],
            [['enrollment_no', 'exam_year', 'exam_month'], 'unique', 'targetAttribute' => ['enrollment_no', 'exam_year', 'exam_month']],
            [['exam_center_code'], 'exist', 'skipOnError' => true, 'targetClass' => ExamCenter::className(), 'targetAttribute' => ['exam_center_code' => 'code']],
            [['regional_code'], 'exist', 'skipOnError' => true, 'targetClass' => Regional::className(), 'targetAttribute' => ['regional_code' => 'code']],
            [['study_center_code'], 'exist', 'skipOnError' => true, 'targetClass' => StudyCenter::className(), 'targetAttribute' => ['study_center_code' => 'code']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'guid' => 'Guid',
            'result_type' => 'Result Type',
            'enrollment_no' => 'Enrollment No',
            'student_name' => 'Student Name',
            'father_name' => 'Father Name',
            'mother_name' => 'Mother Name',
            'guardian_name' => 'Guardian Name',
            'date_of_birth' => 'Date Of Birth',
            'regional_code' => 'Regional Code',
            'exam_center_code' => 'Exam Center Code',
            'study_center_code' => 'Study Center Code',
            'result' => 'Result',
            'exam_year' => 'Exam Year',
            'exam_month' => 'Exam Month',
            'penalty_tag' => 'Penalty Tag',
            'is_improvement' => 'Is Improvement',
            'created_on' => 'Created On',
            'modified_on' => 'Modified On',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getExamCenterCode()
    {
        return $this->hasOne(ExamCenter::className(), ['code' => 'exam_center_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getRegionalCode()
    {
        return $this->hasOne(Regional::className(), ['code' => 'regional_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenterCode()
    {
        return $this->hasOne(StudyCenter::className(), ['code' => 'study_center_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getResultSubjects()
    {
        return $this->hasMany(ResultSubject::className(), ['result_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectCodes()
    {
        return $this->hasMany(Subject::className(), ['code' => 'subject_code'])->viaTable('result_subject', ['result_id' => 'id']);
    }
}
