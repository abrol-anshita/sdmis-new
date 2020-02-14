<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "exam_datesheet".
 *
 * @property int $id
 * @property string $guid
 * @property int $exam_year
 * @property int $exam_block
 * @property int $is_overseas
 * @property int $theory_practical
 * @property int $subject_code
 * @property string $start_datetime
 * @property string $end_datetime
 * @property int $is_active
 * @property int $is_deleted
 * @property int $created_on
 * @property int $created_by
 * @property int $modified_on
 * @property int $modified_by
 *
 * @property User $createdBy
 * @property Block $examBlock
 * @property AcademicYear $examYear
 * @property User $modifiedBy
 * @property Subject $subjectCode
 */
class ExamDatesheet extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'exam_datesheet';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['guid', 'exam_year', 'exam_block', 'subject_code', 'start_datetime', 'end_datetime'], 'required'],
            [['exam_year', 'exam_block', 'is_overseas', 'theory_practical', 'subject_code', 'is_active', 'is_deleted', 'created_on', 'created_by', 'modified_on', 'modified_by'], 'integer'],
            [['start_datetime', 'end_datetime'], 'safe'],
            [['guid'], 'string', 'max' => 36],
            [['exam_year', 'exam_block', 'is_overseas', 'theory_practical', 'subject_code'], 'unique', 'targetAttribute' => ['exam_year', 'exam_block', 'is_overseas', 'theory_practical', 'subject_code']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['exam_block'], 'exist', 'skipOnError' => true, 'targetClass' => Block::className(), 'targetAttribute' => ['exam_block' => 'code']],
            [['exam_year'], 'exist', 'skipOnError' => true, 'targetClass' => AcademicYear::className(), 'targetAttribute' => ['exam_year' => 'code']],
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
            'exam_year' => Yii::t('app', 'Exam Year'),
            'exam_block' => Yii::t('app', 'Exam Block'),
            'is_overseas' => Yii::t('app', 'Is Overseas'),
            'theory_practical' => Yii::t('app', 'Theory Practical'),
            'subject_code' => Yii::t('app', 'Subject Code'),
            'start_datetime' => Yii::t('app', 'Start Datetime'),
            'end_datetime' => Yii::t('app', 'End Datetime'),
            'is_active' => Yii::t('app', 'Is Active'),
            'is_deleted' => Yii::t('app', 'Is Deleted'),
            'created_on' => Yii::t('app', 'Created On'),
            'created_by' => Yii::t('app', 'Created By'),
            'modified_on' => Yii::t('app', 'Modified On'),
            'modified_by' => Yii::t('app', 'Modified By'),
        ];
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
    public function getExamBlock()
    {
        return $this->hasOne(Block::className(), ['code' => 'exam_block']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getExamYear()
    {
        return $this->hasOne(AcademicYear::className(), ['code' => 'exam_year']);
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
}
