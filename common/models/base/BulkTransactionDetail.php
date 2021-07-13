<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "bulk_transaction_detail".
 *
 * @property int $id
 * @property int|null $study_centre_id
 * @property int $student_id
 * @property int $student_fee_id
 * @property int $bulk_transaction_id
 * @property int|null $created_on
 * @property int|null $modified_on
 * @property int|null $created_by
 * @property int|null $modified_by
 *
 * @property BulkTransaction $bulkTransaction
 * @property User $createdBy
 * @property User $modifiedBy
 * @property Student $student
 * @property StudentFee $studentFee
 * @property StudyCenter $studyCentre
 */
class BulkTransactionDetail extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'bulk_transaction_detail';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['study_centre_id', 'student_id', 'student_fee_id', 'bulk_transaction_id', 'created_on', 'modified_on', 'created_by', 'modified_by'], 'integer'],
            [['student_id', 'student_fee_id', 'bulk_transaction_id'], 'required'],
            [['bulk_transaction_id'], 'exist', 'skipOnError' => true, 'targetClass' => BulkTransaction::className(), 'targetAttribute' => ['bulk_transaction_id' => 'id']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['modified_by' => 'id']],
            [['student_fee_id'], 'exist', 'skipOnError' => true, 'targetClass' => StudentFee::className(), 'targetAttribute' => ['student_fee_id' => 'id']],
            [['student_id'], 'exist', 'skipOnError' => true, 'targetClass' => Student::className(), 'targetAttribute' => ['student_id' => 'id']],
            [['study_centre_id'], 'exist', 'skipOnError' => true, 'targetClass' => StudyCenter::className(), 'targetAttribute' => ['study_centre_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'study_centre_id' => 'Study Centre ID',
            'student_id' => 'Student ID',
            'student_fee_id' => 'Student Fee ID',
            'bulk_transaction_id' => 'Bulk Transaction ID',
            'created_on' => 'Created On',
            'modified_on' => 'Modified On',
            'created_by' => 'Created By',
            'modified_by' => 'Modified By',
        ];
    }

    /**
     * Gets query for [[BulkTransaction]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBulkTransaction()
    {
        return $this->hasOne(BulkTransaction::className(), ['id' => 'bulk_transaction_id']);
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
     * Gets query for [[Student]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudent()
    {
        return $this->hasOne(Student::className(), ['id' => 'student_id']);
    }

    /**
     * Gets query for [[StudentFee]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentFee()
    {
        return $this->hasOne(StudentFee::className(), ['id' => 'student_fee_id']);
    }

    /**
     * Gets query for [[StudyCentre]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCentre()
    {
        return $this->hasOne(StudyCenter::className(), ['id' => 'study_centre_id']);
    }
}
