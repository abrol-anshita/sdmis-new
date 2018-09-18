<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "student_eservice_fee_detail".
 *
 * @property int $id
 * @property int $student_eservice_fee_id
 * @property double $fee
 * @property string $additional_details
 * @property int $approved_status
 * @property int $created_on
 * @property int $modified_on
 */
class StudentEserviceFeeDetail extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'student_eservice_fee_detail';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['student_eservice_fee_id'], 'required'],
            [['student_eservice_fee_id', 'approved_status', 'created_on', 'modified_on'], 'integer'],
            [['fee'], 'number'],
            [['additional_details'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'student_eservice_fee_id' => 'Student Eservice Fee ID',
            'fee' => 'Fee',
            'additional_details' => 'Additional Details',
            'approved_status' => 'Approved Status',
            'created_on' => 'Created On',
            'modified_on' => 'Modified On',
        ];
    }
}
