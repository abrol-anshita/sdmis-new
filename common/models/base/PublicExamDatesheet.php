<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "public_exam_datesheet".
 *
 * @property int $id
 * @property string $guid
 * @property int $is_overseas
 * @property int $exam_year
 * @property int $exam_block
 * @property int $subject_code
 * @property string $theory_exam_date
 * @property string|null $theory_exam_time
 * @property string|null $practical_exam_start_date
 * @property string|null $practical_exam_end_date
 * @property string|null $practical_exam_time
 * @property int $created_by
 * @property int|null $created_on
 * @property int|null $modified_by
 * @property int|null $modified_on
 *
 * @property User $createdBy
 * @property User $modifiedBy
 * @property PublicExamAttendance[] $publicExamAttendances
 * @property PublicExamAttendance[] $publicExamAttendances0
 * @property PublicExamCenterAttendanceSummary[] $publicExamCenterAttendanceSummaries
 * @property Subject $subjectCode
 */
class PublicExamDatesheet extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'public_exam_datesheet';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['guid', 'exam_year', 'exam_block', 'subject_code', 'theory_exam_date'], 'required'],
            [['is_overseas', 'exam_year', 'exam_block', 'subject_code', 'created_by', 'created_on', 'modified_by', 'modified_on'], 'integer'],
            [['theory_exam_date', 'practical_exam_start_date', 'practical_exam_end_date'], 'safe'],
            [['guid'], 'string', 'max' => 40],
            [['theory_exam_time', 'practical_exam_time'], 'string', 'max' => 50],
            [['guid'], 'unique'],
            [['exam_year', 'exam_block', 'subject_code', 'is_overseas'], 'unique', 'targetAttribute' => ['exam_year', 'exam_block', 'subject_code', 'is_overseas']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['modified_by' => 'id']],
            [['subject_code'], 'exist', 'skipOnError' => true, 'targetClass' => Subject::className(), 'targetAttribute' => ['subject_code' => 'code']],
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
            'is_overseas' => 'Is Overseas',
            'exam_year' => 'Exam Year',
            'exam_block' => 'Exam Block',
            'subject_code' => 'Subject Code',
            'theory_exam_date' => 'Theory Exam Date',
            'theory_exam_time' => 'Theory Exam Time',
            'practical_exam_start_date' => 'Practical Exam Start Date',
            'practical_exam_end_date' => 'Practical Exam End Date',
            'practical_exam_time' => 'Practical Exam Time',
            'created_by' => 'Created By',
            'created_on' => 'Created On',
            'modified_by' => 'Modified By',
            'modified_on' => 'Modified On',
        ];
    }

    /**
     * Gets query for [[CreatedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'created_by']);
    }

    /**
     * Gets query for [[ModifiedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getModifiedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'modified_by']);
    }

    /**
     * Gets query for [[PublicExamAttendances]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPublicExamAttendances()
    {
        return $this->hasMany(PublicExamAttendance::className(), ['exam_date' => 'theory_exam_date']);
    }

    /**
     * Gets query for [[PublicExamAttendances0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPublicExamAttendances0()
    {
        return $this->hasMany(PublicExamAttendance::className(), ['subject_code' => 'subject_code']);
    }

    /**
     * Gets query for [[PublicExamCenterAttendanceSummaries]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPublicExamCenterAttendanceSummaries()
    {
        return $this->hasMany(PublicExamCenterAttendanceSummary::className(), ['public_exam_datesheet_id' => 'id']);
    }

    /**
     * Gets query for [[SubjectCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectCode()
    {
        return $this->hasOne(Subject::className(), ['code' => 'subject_code']);
    }
}
