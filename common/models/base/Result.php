<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "result".
 *
 * @property int $id
 * @property string $guid
 * @property int $result_type
 * @property int $academic_year_code
 * @property string $enrollment_no
 * @property string $student_name
 * @property string $father_name
 * @property string $mother_name
 * @property string $guardian_name
 * @property string $date_of_birth
 * @property int $regional_code
 * @property int $exam_center_code
 * @property string $study_center_code
 * @property int $final_result
 * @property int $exam_year
 * @property string $exam_month
 * @property int $ode_month
 * @property string $penalty_tag
 * @property string $is_improvement
 * @property int $created_by
 * @property int $modified_by
 * @property int $created_on
 * @property int $modified_on
 *
 * @property AcademicYear $academicYearCode
 * @property User $createdBy
 * @property ExamCenter $examCenterCode
 * @property User $modifiedBy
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
            [['result_type', 'academic_year_code', 'regional_code', 'exam_center_code', 'final_result', 'exam_year', 'ode_month', 'created_by', 'modified_by', 'created_on', 'modified_on'], 'integer'],
            [['enrollment_no', 'student_name', 'exam_year', 'ode_month'], 'required'],
            [['date_of_birth'], 'safe'],
            [['guid'], 'string', 'max' => 40],
            [['enrollment_no', 'student_name', 'father_name', 'mother_name', 'guardian_name'], 'string', 'max' => 50],
            [['study_center_code'], 'string', 'max' => 6],
            [['exam_month'], 'string', 'max' => 2],
            [['penalty_tag'], 'string', 'max' => 10],
            [['is_improvement'], 'string', 'max' => 1],
            [['academic_year_code', 'enrollment_no', 'exam_year', 'exam_month'], 'unique', 'targetAttribute' => ['academic_year_code', 'enrollment_no', 'exam_year', 'exam_month']],
            [['academic_year_code'], 'exist', 'skipOnError' => true, 'targetClass' => AcademicYear::className(), 'targetAttribute' => ['academic_year_code' => 'code']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['exam_center_code'], 'exist', 'skipOnError' => true, 'targetClass' => ExamCenter::className(), 'targetAttribute' => ['exam_center_code' => 'code']],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['modified_by' => 'id']],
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
            'id' => Yii::t('app', 'ID'),
            'guid' => Yii::t('app', 'Guid'),
            'result_type' => Yii::t('app', 'Result Type'),
            'academic_year_code' => Yii::t('app', 'Academic Year Code'),
            'enrollment_no' => Yii::t('app', 'Enrollment No'),
            'student_name' => Yii::t('app', 'Student Name'),
            'father_name' => Yii::t('app', 'Father Name'),
            'mother_name' => Yii::t('app', 'Mother Name'),
            'guardian_name' => Yii::t('app', 'Guardian Name'),
            'date_of_birth' => Yii::t('app', 'Date Of Birth'),
            'regional_code' => Yii::t('app', 'Regional Code'),
            'exam_center_code' => Yii::t('app', 'Exam Center Code'),
            'study_center_code' => Yii::t('app', 'Study Center Code'),
            'final_result' => Yii::t('app', 'Final Result'),
            'exam_year' => Yii::t('app', 'Exam Year'),
            'exam_month' => Yii::t('app', 'Exam Month'),
            'ode_month' => Yii::t('app', 'Ode Month'),
            'penalty_tag' => Yii::t('app', 'Penalty Tag'),
            'is_improvement' => Yii::t('app', 'Is Improvement'),
            'created_by' => Yii::t('app', 'Created By'),
            'modified_by' => Yii::t('app', 'Modified By'),
            'created_on' => Yii::t('app', 'Created On'),
            'modified_on' => Yii::t('app', 'Modified On'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAcademicYearCode()
    {
        return $this->hasOne(AcademicYear::className(), ['code' => 'academic_year_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'created_by']);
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
    public function getModifiedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'modified_by']);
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
