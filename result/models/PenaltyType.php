<?php

namespace result\models;

use Yii;

/**
 * This is the model class for table "penalty_type".
 *
 * @property int $id
 * @property string $guid
 * @property string $code
 * @property string $name
 * @property int $is_deleted
 * @property int $modified_on
 * @property int $created_on
 */
class PenaltyType extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'penalty_type';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['is_deleted', 'modified_on', 'created_on'], 'integer'],
            [['guid'], 'string', 'max' => 36],
            [['code'], 'string', 'max' => 4],
            [['name'], 'string', 'max' => 250],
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
            'code' => 'Code',
            'name' => 'Name',
            'is_deleted' => 'Is Deleted',
            'modified_on' => 'Modified On',
            'created_on' => 'Created On',
        ];
    }
}
