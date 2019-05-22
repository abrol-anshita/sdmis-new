<?php

namespace result\models\base;

use Yii;

/**
 * This is the model class for table "result_archieve".
 *
 * @property int $id
 * @property string $guid
 * @property int $type 1-on demand exam, 2- public exam
 * @property int $academic_year_code
 * @property int $regional_code
 * @property int $exam_center_code
 * @property string $study_center_code
 * @property string $enrollment_no
 * @property string $student_name
 * @property string $father_name
 * @property string $mother_name
 * @property string $guardian_name
 * @property string $date_of_birth
 * @property int $final_result
 * @property int $exam_year
 * @property int $exam_month
 * @property string $penalty_tag
 * @property string $is_improvement
 * @property int $result_media_id
 * @property int $modified_by
 * @property int $modified_on
 * @property int $created_on
 *
 * @property ResultMedia $resultMedia
 * @property AcademicYear $academicYearCode
 * @property ExamCenter $examCenterCode
 * @property User $modifiedBy
 * @property Regional $regionalCode
 * @property StudyCenter $studyCenterCode
 * @property ResultSubjectArchieve[] $resultSubjectArchieves
 * @property Subject[] $subjectCodes
 */
class ResultArchieve extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'result_archieve';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['type', 'enrollment_no', 'student_name', 'exam_year', 'exam_month'], 'required'],
            [['type', 'academic_year_code', 'regional_code', 'exam_center_code', 'final_result', 'exam_year', 'exam_month', 'result_media_id', 'modified_by', 'modified_on', 'created_on'], 'integer'],
            [['date_of_birth'], 'safe'],
            [['guid'], 'string', 'max' => 40],
            [['study_center_code'], 'string', 'max' => 6],
            [['enrollment_no', 'student_name', 'father_name', 'mother_name', 'guardian_name'], 'string', 'max' => 50],
            [['penalty_tag'], 'string', 'max' => 10],
            [['is_improvement'], 'string', 'max' => 1],
            [['result_media_id'], 'exist', 'skipOnError' => true, 'targetClass' => ResultMedia::className(), 'targetAttribute' => ['result_media_id' => 'id']],
            [['academic_year_code'], 'exist', 'skipOnError' => true, 'targetClass' => AcademicYear::className(), 'targetAttribute' => ['academic_year_code' => 'code']],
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
            'type' => Yii::t('app', 'Type'),
            'academic_year_code' => Yii::t('app', 'Academic Year Code'),
            'regional_code' => Yii::t('app', 'Regional Code'),
            'exam_center_code' => Yii::t('app', 'Exam Center Code'),
            'study_center_code' => Yii::t('app', 'Study Center Code'),
            'enrollment_no' => Yii::t('app', 'Enrollment No'),
            'student_name' => Yii::t('app', 'Student Name'),
            'father_name' => Yii::t('app', 'Father Name'),
            'mother_name' => Yii::t('app', 'Mother Name'),
            'guardian_name' => Yii::t('app', 'Guardian Name'),
            'date_of_birth' => Yii::t('app', 'Date Of Birth'),
            'final_result' => Yii::t('app', 'Final Result'),
            'exam_year' => Yii::t('app', 'Exam Year'),
            'exam_month' => Yii::t('app', 'Exam Month'),
            'penalty_tag' => Yii::t('app', 'Penalty Tag'),
            'is_improvement' => Yii::t('app', 'Is Improvement'),
            'result_media_id' => Yii::t('app', 'Result Media ID'),
            'modified_by' => Yii::t('app', 'Modified By'),
            'modified_on' => Yii::t('app', 'Modified On'),
            'created_on' => Yii::t('app', 'Created On'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getResultMedia()
    {
        return $this->hasOne(ResultMedia::className(), ['id' => 'result_media_id']);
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
    public function getResultSubjectArchieves()
    {
        return $this->hasMany(ResultSubjectArchieve::className(), ['result_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectCodes()
    {
        return $this->hasMany(Subject::className(), ['code' => 'subject_code'])->viaTable('result_subject_archieve', ['result_id' => 'id']);
    }
}
