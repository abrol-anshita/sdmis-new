<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "eservice_detail".
 *
 * @property int $id
 * @property string $guid
 * @property int $eservice_id
 * @property string $with_effect_date
 * @property double $fee
 * @property int $is_active
 * @property int $is_deleted
 * @property int $created_on
 * @property int $created_by
 * @property int $modified_on
 * @property int $modified_by
 *
 * @property User $createdBy
 * @property Eservice $eservice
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
            [['guid', 'eservice_id', 'with_effect_date', 'fee', 'created_by', 'modified_by'], 'required'],
            [['eservice_id', 'is_active', 'is_deleted', 'created_on', 'created_by', 'modified_on', 'modified_by'], 'integer'],
            [['with_effect_date'], 'safe'],
            [['fee'], 'number'],
            [['guid'], 'string', 'max' => 40],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['eservice_id'], 'exist', 'skipOnError' => true, 'targetClass' => Eservice::className(), 'targetAttribute' => ['eservice_id' => 'id']],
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
            'guid' => 'Guid',
            'eservice_id' => 'Eservice ID',
            'with_effect_date' => 'With Effect Date',
            'fee' => 'Fee',
            'is_active' => 'Is Active',
            'is_deleted' => 'Is Deleted',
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
    public function getEservice()
    {
        return $this->hasOne(Eservice::className(), ['id' => 'eservice_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getModifiedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'modified_by']);
    }
}
