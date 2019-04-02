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
 * @property int $exam_month
 * @property int $subject_code
 * @property string $theory_exam_date
 * @property string $theory_exam_time
 * @property string $practical_exam_start_date
 * @property string $practical_exam_end_date
 * @property string $practical_exam_time
 * @property int $created_by
 * @property int $created_on
 * @property int $modified_by
 * @property int $modified_on
 *
 * @property PublicExamCenterAttendanceSummary[] $publicExamCenterAttendanceSummaries
 * @property User $createdBy
 * @property User $modifiedBy
 * @property Subject $subjectCode
 * @property PublicExamDatesheetDetail[] $publicExamDatesheetDetails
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
            [['guid', 'exam_year', 'exam_month', 'subject_code', 'theory_exam_date'], 'required'],
            [['is_overseas', 'exam_year', 'exam_month', 'subject_code', 'created_by', 'created_on', 'modified_by', 'modified_on'], 'integer'],
            [['theory_exam_date', 'practical_exam_start_date', 'practical_exam_end_date'], 'safe'],
            [['guid'], 'string', 'max' => 40],
            [['theory_exam_time', 'practical_exam_time'], 'string', 'max' => 50],
            [['guid'], 'unique'],
            [['exam_year', 'exam_month', 'subject_code', 'is_overseas'], 'unique', 'targetAttribute' => ['exam_year', 'exam_month', 'subject_code', 'is_overseas']],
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
            'id' => Yii::t('app', 'ID'),
            'guid' => Yii::t('app', 'Guid'),
            'is_overseas' => Yii::t('app', 'Is Overseas'),
            'exam_year' => Yii::t('app', 'Exam Year'),
            'exam_month' => Yii::t('app', 'Exam Month'),
            'subject_code' => Yii::t('app', 'Subject Code'),
            'theory_exam_date' => Yii::t('app', 'Theory Exam Date'),
            'theory_exam_time' => Yii::t('app', 'Theory Exam Time'),
            'practical_exam_start_date' => Yii::t('app', 'Practical Exam Start Date'),
            'practical_exam_end_date' => Yii::t('app', 'Practical Exam End Date'),
            'practical_exam_time' => Yii::t('app', 'Practical Exam Time'),
            'created_by' => Yii::t('app', 'Created By'),
            'created_on' => Yii::t('app', 'Created On'),
            'modified_by' => Yii::t('app', 'Modified By'),
            'modified_on' => Yii::t('app', 'Modified On'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPublicExamCenterAttendanceSummaries()
    {
        return $this->hasMany(PublicExamCenterAttendanceSummary::className(), ['public_exam_datesheet_id' => 'id']);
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
    public function getModifiedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'modified_by']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectCode()
    {
        return $this->hasOne(Subject::className(), ['code' => 'subject_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPublicExamDatesheetDetails()
    {
        return $this->hasMany(PublicExamDatesheetDetail::className(), ['public_exam_datesheet_id' => 'id']);
    }
}
