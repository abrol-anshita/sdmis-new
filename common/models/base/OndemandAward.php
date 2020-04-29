<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "ondemand_award".
 *
 * @property int $id
 * @property int $academic_year_code
 * @property int $block_code
 * @property int $regional_code
 * @property int $subject_code
 * @property string $exam_date
 * @property int $sheet_serial_no
 * @property int $fictitious_rollno
 * @property double $marks
 * @property int $created_on
 * @property int $modified_on
 * @property int $created_by
 * @property int $modified_by
 *
 * @property AcademicYear $academicYearCode
 * @property Block $blockCode
 * @property User $createdBy
 * @property User $modifiedBy
 * @property Regional $regionalCode
 * @property Subject $subjectCode
 */
class OndemandAward extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'ondemand_award';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['academic_year_code', 'block_code', 'regional_code', 'subject_code', 'exam_date', 'sheet_serial_no', 'fictitious_rollno'], 'required'],
            [['academic_year_code', 'block_code', 'regional_code', 'subject_code', 'sheet_serial_no', 'fictitious_rollno', 'created_on', 'modified_on', 'created_by', 'modified_by'], 'integer'],
            [['exam_date'], 'safe'],
            [['marks'], 'number'],
            [['academic_year_code', 'block_code', 'regional_code', 'subject_code', 'exam_date', 'sheet_serial_no', 'fictitious_rollno'], 'unique', 'targetAttribute' => ['academic_year_code', 'block_code', 'regional_code', 'subject_code', 'exam_date', 'sheet_serial_no', 'fictitious_rollno']],
            [['academic_year_code'], 'exist', 'skipOnError' => true, 'targetClass' => AcademicYear::className(), 'targetAttribute' => ['academic_year_code' => 'code']],
            [['block_code'], 'exist', 'skipOnError' => true, 'targetClass' => Block::className(), 'targetAttribute' => ['block_code' => 'code']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['modified_by' => 'id']],
            [['regional_code'], 'exist', 'skipOnError' => true, 'targetClass' => Regional::className(), 'targetAttribute' => ['regional_code' => 'code']],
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
            'academic_year_code' => Yii::t('app', 'Academic Year Code'),
            'block_code' => Yii::t('app', 'Block Code'),
            'regional_code' => Yii::t('app', 'Regional Code'),
            'subject_code' => Yii::t('app', 'Subject Code'),
            'exam_date' => Yii::t('app', 'Exam Date'),
            'sheet_serial_no' => Yii::t('app', 'Sheet Serial No'),
            'fictitious_rollno' => Yii::t('app', 'Fictitious Rollno'),
            'marks' => Yii::t('app', 'Marks'),
            'created_on' => Yii::t('app', 'Created On'),
            'modified_on' => Yii::t('app', 'Modified On'),
            'created_by' => Yii::t('app', 'Created By'),
            'modified_by' => Yii::t('app', 'Modified By'),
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
    public function getBlockCode()
    {
        return $this->hasOne(Block::className(), ['code' => 'block_code']);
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
    public function getRegionalCode()
    {
        return $this->hasOne(Regional::className(), ['code' => 'regional_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectCode()
    {
        return $this->hasOne(Subject::className(), ['code' => 'subject_code']);
    }
}
