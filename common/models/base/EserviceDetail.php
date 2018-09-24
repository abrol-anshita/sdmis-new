<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "eservice_detail".
 *
 * @property int $id
 * @property int $eservice_id
 * @property string $with_effect_date
 * @property double $fee
 * @property int $is_active
 * @property int $is_deleted
 * @property int $created_on
 * @property int $created_by
 * @property int $modified_on
 * @property int $modified_by
 * @property string $guid
 *
 * @property User $createdBy
 * @property User $modifiedBy
 */
class EserviceDetail extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'eservice_detail';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['eservice_id', 'with_effect_date', 'fee', 'created_by', 'modified_by', 'guid'], 'required'],
            [['eservice_id', 'is_active', 'is_deleted', 'created_on', 'created_by', 'modified_on', 'modified_by'], 'integer'],
            [['with_effect_date'], 'safe'],
            [['fee'], 'number'],
            [['guid'], 'string', 'max' => 40],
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
            'eservice_id' => 'Eservice ID',
            'with_effect_date' => 'With Effect Date',
            'fee' => 'Fee',
            'is_active' => 'Is Active',
            'is_deleted' => 'Is Deleted',
            'created_on' => 'Created On',
            'created_by' => 'Created By',
            'modified_on' => 'Modified On',
            'modified_by' => 'Modified By',
            'guid' => 'Guid',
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
}
