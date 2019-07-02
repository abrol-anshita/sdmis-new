<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "other_fee".
 *
 * @property int $id
 * @property int $reference_type
 * @property int $reference_id
 * @property string $module
 * @property string $total_fee
 * @property int $status
 * @property int $created_on
 * @property int $created_by
 * @property int $modified_on
 * @property int $modified_by
 *
 * @property User $createdBy
 * @property User $modifiedBy
 * @property OtherFeeDetail[] $otherFeeDetails
 */
class OtherFee extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'other_fee';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['reference_type', 'reference_id'], 'required'],
            [['reference_type', 'reference_id', 'status', 'created_on', 'created_by', 'modified_on', 'modified_by'], 'integer'],
            [['module'], 'string'],
            [['total_fee'], 'number'],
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
            'id' => 'ID',
            'reference_type' => 'Reference Type',
            'reference_id' => 'Reference ID',
            'module' => 'Module',
            'total_fee' => 'Total Fee',
            'status' => 'Status',
            'created_on' => 'Created On',
            'created_by' => 'Created By',
            'modified_on' => 'Modified On',
            'modified_by' => 'Modified By',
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
    public function getOtherFeeDetails()
    {
        return $this->hasMany(OtherFeeDetail::className(), ['other_fees_id' => 'id']);
    }
}
