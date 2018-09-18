<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "student_eservice_fee".
 *
 * @property int $id
 * @property int $eservice_id
 * @property int $student_id
 * @property double $total_fee
 * @property int $payment_status
 * @property int $approved_status
 * @property int $created_by
 * @property int $modified_by
 * @property int $created_on
 * @property int $modified_on
 *
 * @property Student $createdBy
 * @property Eservice $eservice
 * @property Student $modifiedBy
 * @property Student $student
 */
class StudentEserviceFee extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'student_eservice_fee';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'approved_status'], 'required'],
            [['id', 'eservice_id', 'student_id', 'payment_status', 'approved_status', 'created_by', 'modified_by', 'created_on', 'modified_on'], 'integer'],
            [['total_fee'], 'number'],
            [['id'], 'unique'],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => Student::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['eservice_id'], 'exist', 'skipOnError' => true, 'targetClass' => Eservice::className(), 'targetAttribute' => ['eservice_id' => 'id']],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => Student::className(), 'targetAttribute' => ['modified_by' => 'id']],
            [['student_id'], 'exist', 'skipOnError' => true, 'targetClass' => Student::className(), 'targetAttribute' => ['student_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'eservice_id' => 'Eservice ID',
            'student_id' => 'Student ID',
            'total_fee' => 'Total Fee',
            'payment_status' => 'Payment Status',
            'approved_status' => 'Approved Status',
            'created_by' => 'Created By',
            'modified_by' => 'Modified By',
            'created_on' => 'Created On',
            'modified_on' => 'Modified On',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(Student::className(), ['id' => 'created_by']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEservice()
    {
        return $this->hasOne(Eservice::className(), ['id' => 'eservice_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getModifiedBy()
    {
        return $this->hasOne(Student::className(), ['id' => 'modified_by']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudent()
    {
        return $this->hasOne(Student::className(), ['id' => 'student_id']);
    }
}
