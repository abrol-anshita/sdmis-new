<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "student_fee".
 *
 * @property int $id
 * @property int $academic_year_code
 * @property int $admission_type
 * @property int $account_head
 * @property int $account_sub_head
 * @property int $student_id
 * @property int $stream_code
 * @property string $module
 * @property string $total_fee
 * @property string $other_details
 * @property int $status
 * @property int $created_on
 * @property int $is_offline
 * @property int $is_flagged 1. identical_other_details, 2. different other_details
 * @property int $created_by
 * @property int $modified_on
 * @property int $modified_by
 *
 * @property StudentEservice[] $studentEservices
 * @property AcademicYear $academicYearCode
 * @property AccountHead $accountHead
 * @property User $createdBy
 * @property User $modifiedBy
 * @property Stream $streamCode
 * @property Student $student
 * @property StudentFeeDetail[] $studentFeeDetails
 * @property StudentRecheckSubject[] $studentRecheckSubjects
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
            [['academic_year_code'], 'exist', 'skipOnError' => true, 'targetClass' => AcademicYear::className(), 'targetAttribute' => ['academic_year_code' => 'code']],
            [['account_head', 'account_sub_head'], 'exist', 'skipOnError' => true, 'targetClass' => AccountHead::className(), 'targetAttribute' => ['account_head' => 'parent_code', 'account_sub_head' => 'code']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['modified_by' => 'id']],
            [['stream_code'], 'exist', 'skipOnError' => true, 'targetClass' => Stream::className(), 'targetAttribute' => ['stream_code' => 'code']],
            [['student_id'], 'exist', 'skipOnError' => true, 'targetClass' => Student::className(), 'targetAttribute' => ['student_id' => 'id']],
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
            'admission_type' => Yii::t('app', 'Admission Type'),
            'account_head' => Yii::t('app', 'Account Head'),
            'account_sub_head' => Yii::t('app', 'Account Sub Head'),
            'student_id' => Yii::t('app', 'Student ID'),
            'stream_code' => Yii::t('app', 'Stream Code'),
            'module' => Yii::t('app', 'Module'),
            'total_fee' => Yii::t('app', 'Total Fee'),
            'other_details' => Yii::t('app', 'Other Details'),
            'status' => Yii::t('app', 'Status'),
            'created_on' => Yii::t('app', 'Created On'),
            'is_offline' => Yii::t('app', 'Is Offline'),
            'is_flagged' => Yii::t('app', 'Is Flagged'),
            'created_by' => Yii::t('app', 'Created By'),
            'modified_on' => Yii::t('app', 'Modified On'),
            'modified_by' => Yii::t('app', 'Modified By'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentEservices()
    {
        return $this->hasMany(StudentEservice::className(), ['student_fees_id' => 'id']);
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
    public function getAccountHead()
    {
        return $this->hasOne(AccountHead::className(), ['parent_code' => 'account_head', 'code' => 'account_sub_head']);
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
    public function getStudent()
    {
        return $this->hasOne(Student::className(), ['id' => 'student_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentFeeDetails()
    {
        return $this->hasMany(StudentFeeDetail::className(), ['student_fees_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentRecheckSubjects()
    {
        return $this->hasMany(StudentRecheckSubject::className(), ['student_fees_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTransactions()
    {
        return $this->hasMany(Transaction::className(), ['student_fees_id' => 'id']);
    }
}
