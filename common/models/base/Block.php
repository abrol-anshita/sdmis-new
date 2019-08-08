<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "block".
 *
 * @property int $code
 * @property string $guid
 * @property int $stream_code
 * @property string $name
 * @property string $reference_code
 * @property int $is_active
 * @property int $is_deleted
 * @property int $created_on
 * @property int $created_by
 * @property int $modified_on
 * @property int $modified_by
 *
 * @property User $createdBy
 * @property User $modifiedBy
 * @property Stream $streamCode
 * @property BlockDate[] $blockDates
 * @property ExamBlockDate[] $examBlockDates
 * @property ExamOnDemand[] $examOnDemands
 * @property PcpBatch[] $pcpBatches
 * @property Student[] $students
 * @property StudentExamSubject[] $studentExamSubjects
 * @property StudentRecheckSubject[] $studentRecheckSubjects
 * @property StudentWriter[] $studentWriters
 * @property StudyCenterSeat[] $studyCenterSeats
 */
class Block extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'block';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['code', 'guid', 'stream_code', 'name', 'reference_code'], 'required'],
            [['code', 'stream_code', 'is_active', 'is_deleted', 'created_on', 'created_by', 'modified_on', 'modified_by'], 'integer'],
            [['guid'], 'string', 'max' => 36],
            [['name'], 'string', 'max' => 30],
            [['reference_code'], 'string', 'max' => 1],
            [['guid'], 'unique'],
            [['code', 'stream_code'], 'unique', 'targetAttribute' => ['code', 'stream_code']],
            [['code'], 'unique'],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['modified_by' => 'id']],
            [['stream_code'], 'exist', 'skipOnError' => true, 'targetClass' => Stream::className(), 'targetAttribute' => ['stream_code' => 'code']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'code' => Yii::t('app', 'Code'),
            'guid' => Yii::t('app', 'Guid'),
            'stream_code' => Yii::t('app', 'Stream Code'),
            'name' => Yii::t('app', 'Name'),
            'reference_code' => Yii::t('app', 'Reference Code'),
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
    public function getModifiedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'modified_by']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStreamCode()
    {
        return $this->hasOne(Stream::className(), ['code' => 'stream_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getBlockDates()
    {
        return $this->hasMany(BlockDate::className(), ['block_code' => 'code', 'stream_code' => 'stream_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getExamBlockDates()
    {
        return $this->hasMany(ExamBlockDate::className(), ['block_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getExamOnDemands()
    {
        return $this->hasMany(ExamOnDemand::className(), ['block_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPcpBatches()
    {
        return $this->hasMany(PcpBatch::className(), ['block_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudents()
    {
        return $this->hasMany(Student::className(), ['block_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentExamSubjects()
    {
        return $this->hasMany(StudentExamSubject::className(), ['block_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentRecheckSubjects()
    {
        return $this->hasMany(StudentRecheckSubject::className(), ['block_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentWriters()
    {
        return $this->hasMany(StudentWriter::className(), ['block_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenterSeats()
    {
        return $this->hasMany(StudyCenterSeat::className(), ['block_code' => 'code']);
    }
}
