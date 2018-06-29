<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "student_fee_detail".
 *
 * @property int $student_fees_id
 * @property string $component_type
 * @property string $component_amount
 * @property double $unit_rate
 * @property int $no_of_unit
 * @property int $created_on
 * @property int $modified_on
 *
 * @property StudentFees $studentFees
 */
class StudentFeeDetail extends \yii\db\ActiveRecord
{
    public static function primaryKey()
    {
        return ['student_fees_id', 'component_type'];
    }
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'student_fee_detail';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['student_fees_id', 'no_of_unit', 'created_on', 'modified_on'], 'integer'],
            [['component_amount', 'unit_rate'], 'number'],
            [['component_type'], 'string', 'max' => 255],
            [['student_fees_id'], 'exist', 'skipOnError' => true, 'targetClass' => StudentFees::className(), 'targetAttribute' => ['student_fees_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'student_fees_id' => 'Student Fees ID',
            'component_type' => 'Component Type',
            'component_amount' => 'Component Amount',
            'unit_rate' => 'Unit Rate',
            'no_of_unit' => 'No Of Unit',
            'created_on' => 'Created On',
            'modified_on' => 'Modified On',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentFees()
    {
        return $this->hasOne(StudentFees::className(), ['id' => 'student_fees_id']);
    }
}
