<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "student_fee".
 *
 * @property int $id
 * @property int $academic_year_code
 * @property int|null $admission_type
 * @property int $account_head
 * @property int $account_sub_head
 * @property int $student_id
 * @property int $stream_code
 * @property string $module
 * @property float|null $total_fee
 * @property string|null $other_details
 * @property int $status
 * @property int|null $created_on
 * @property int $is_offline
 * @property int|null $is_flagged 1. identical_other_details, 2. different other_details
 * @property int|null $created_by
 * @property int|null $modified_on
 * @property int|null $modified_by
 *
 * @property AcademicYear $academicYearCode
 * @property AccountHead $accountHead
 * @property BulkTransactionDetail[] $bulkTransactionDetails
 * @property User $createdBy
 * @property User $modifiedBy
 * @property Stream $streamCode
 * @property Student $student
 * @property StudentEservice[] $studentEservices
 * @property StudentFeeDetail[] $studentFeeDetails
 * @property StudentRecheckSubject[] $studentRecheckSubjects
 * @property StudentResultCorrection[] $studentResultCorrections
 * @property StudentSubjectRecheck[] $studentSubjectRechecks
 * @property Transaction[] $transactions
 */
class StudentFee extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'student_fee';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['academic_year_code', 'account_head', 'account_sub_head', 'student_id', 'stream_code', 'module'], 'required'],
            [['academic_year_code', 'admission_type', 'account_head', 'account_sub_head', 'student_id', 'stream_code', 'status', 'created_on', 'is_offline', 'is_flagged', 'created_by', 'modified_on', 'modified_by'], 'integer'],
            [['module'], 'string'],
            [['total_fee'], 'number'],
            [['other_details'], 'string', 'max' => 2000],
            [['academic_year_code'], 'exist', 'skipOnError' => true, 'targetClass' => AcademicYear::class, 'targetAttribute' => ['academic_year_code' => 'code']],
            [['account_head', 'account_sub_head'], 'exist', 'skipOnError' => true, 'targetClass' => AccountHead::class, 'targetAttribute' => ['account_head' => 'parent_code', 'account_sub_head' => 'code']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['created_by' => 'id']],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['modified_by' => 'id']],
            [['stream_code'], 'exist', 'skipOnError' => true, 'targetClass' => Stream::class, 'targetAttribute' => ['stream_code' => 'code']],
            [['student_id'], 'exist', 'skipOnError' => true, 'targetClass' => Student::class, 'targetAttribute' => ['student_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'academic_year_code' => 'Academic Year Code',
            'admission_type' => 'Admission Type',
            'account_head' => 'Account Head',
            'account_sub_head' => 'Account Sub Head',
            'student_id' => 'Student ID',
            'stream_code' => 'Stream Code',
            'module' => 'Module',
            'total_fee' => 'Total Fee',
            'other_details' => 'Other Details',
            'status' => 'Status',
            'created_on' => 'Created On',
            'is_offline' => 'Is Offline',
            'is_flagged' => 'Is Flagged',
            'created_by' => 'Created By',
            'modified_on' => 'Modified On',
            'modified_by' => 'Modified By',
        ];
    }

    /**
     * Gets query for [[AcademicYearCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAcademicYearCode()
    {
        return $this->hasOne(AcademicYear::class, ['code' => 'academic_year_code']);
    }

    /**
     * Gets query for [[AccountHead]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAccountHead()
    {
        return $this->hasOne(AccountHead::class, ['parent_code' => 'account_head', 'code' => 'account_sub_head']);
    }

    /**
     * Gets query for [[BulkTransactionDetails]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBulkTransactionDetails()
    {
        return $this->hasMany(BulkTransactionDetail::class, ['student_fee_id' => 'id']);
    }

    /**
     * Gets query for [[CreatedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(User::class, ['id' => 'created_by']);
    }

    /**
     * Gets query for [[ModifiedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getModifiedBy()
    {
        return $this->hasOne(User::class, ['id' => 'modified_by']);
    }

    /**
     * Gets query for [[StreamCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStreamCode()
    {
        return $this->hasOne(Stream::class, ['code' => 'stream_code']);
    }

    /**
     * Gets query for [[Student]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudent()
    {
        return $this->hasOne(Student::class, ['id' => 'student_id']);
    }

    /**
     * Gets query for [[StudentEservices]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentEservices()
    {
        return $this->hasMany(StudentEservice::class, ['student_fees_id' => 'id']);
    }

    /**
     * Gets query for [[StudentFeeDetails]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentFeeDetails()
    {
        return $this->hasMany(StudentFeeDetail::class, ['student_fees_id' => 'id']);
    }

    /**
     * Gets query for [[StudentRecheckSubjects]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentRecheckSubjects()
    {
        return $this->hasMany(StudentRecheckSubject::class, ['student_fees_id' => 'id']);
    }

    /**
     * Gets query for [[StudentResultCorrections]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentResultCorrections()
    {
        return $this->hasMany(StudentResultCorrection::class, ['student_fee_id' => 'id']);
    }

    /**
     * Gets query for [[StudentSubjectRechecks]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentSubjectRechecks()
    {
        return $this->hasMany(StudentSubjectRecheck::class, ['student_fee_id' => 'id']);
    }

    /**
     * Gets query for [[Transactions]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTransactions()
    {
        return $this->hasMany(Transaction::class, ['student_id' => 'student_id', 'student_fees_id' => 'id']);
    }
}
