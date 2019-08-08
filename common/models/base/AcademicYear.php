<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "academic_year".
 *
 * @property int $code
 * @property string $guid
 * @property string $name
 * @property string $from_date
 * @property string $to_date
 * @property int $is_allow_filter
 * @property int $is_active
 * @property int $is_deleted
 * @property int $created_on
 * @property int $created_by
 * @property int $modified_on
 * @property int $modified_by
 *
 * @property User $createdBy
 * @property User $modifiedBy
 * @property BlockDate[] $blockDates
 * @property ExamBlockDate[] $examBlockDates
 * @property ExamOnDemand[] $examOnDemands
 * @property Fee[] $fees
 * @property PcpBatch[] $pcpBatches
 * @property PublicExamAttendance[] $publicExamAttendances
 * @property Result[] $results
 * @property Student[] $students
 * @property StudentExamSubject[] $studentExamSubjects
 * @property StudentFee[] $studentFees
 * @property StudentRecheckSubject[] $studentRecheckSubjects
 * @property StudentWriter[] $studentWriters
 * @property StudyCenterSeat[] $studyCenterSeats
 */
class AcademicYear extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'academic_year';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['code', 'guid', 'name', 'from_date', 'to_date'], 'required'],
            [['code', 'is_allow_filter', 'is_active', 'is_deleted', 'created_on', 'created_by', 'modified_on', 'modified_by'], 'integer'],
            [['from_date', 'to_date'], 'safe'],
            [['guid'], 'string', 'max' => 36],
            [['name'], 'string', 'max' => 10],
            [['guid'], 'unique'],
            [['name'], 'unique'],
            [['code'], 'unique'],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['modified_by' => 'id']],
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
            'name' => Yii::t('app', 'Name'),
            'from_date' => Yii::t('app', 'From Date'),
            'to_date' => Yii::t('app', 'To Date'),
            'is_allow_filter' => Yii::t('app', 'Is Allow Filter'),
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
    public function getBlockDates()
    {
        return $this->hasMany(BlockDate::className(), ['academic_year_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getExamBlockDates()
    {
        return $this->hasMany(ExamBlockDate::className(), ['academic_year_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getExamOnDemands()
    {
        return $this->hasMany(ExamOnDemand::className(), ['academic_year_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getFees()
    {
        return $this->hasMany(Fee::className(), ['academic_year_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPcpBatches()
    {
        return $this->hasMany(PcpBatch::className(), ['academic_year_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPublicExamAttendances()
    {
        return $this->hasMany(PublicExamAttendance::className(), ['academic_year_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getResults()
    {
        return $this->hasMany(Result::className(), ['academic_year_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudents()
    {
        return $this->hasMany(Student::className(), ['academic_year_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentExamSubjects()
    {
        return $this->hasMany(StudentExamSubject::className(), ['academic_year_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentFees()
    {
        return $this->hasMany(StudentFee::className(), ['academic_year_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentRecheckSubjects()
    {
        return $this->hasMany(StudentRecheckSubject::className(), ['academic_year_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentWriters()
    {
        return $this->hasMany(StudentWriter::className(), ['academic_year_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenterSeats()
    {
        return $this->hasMany(StudyCenterSeat::className(), ['academic_year_code' => 'code']);
    }
}
