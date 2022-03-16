<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "mst_configuration".
 *
 * @property int $id
 * @property string $type
 * @property string|null $config_val1
 * @property string|null $config_val2
 * @property string|null $config_val3
 * @property string|null $config_val4
 * @property string|null $config_val5
 * @property string|null $config_val6
 * @property string|null $config_val7
 * @property int $is_active
 * @property int|null $modified_on
 * @property int|null $created_on
 */
class MstConfiguration extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'mst_configuration';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['type'], 'required'],
            [['is_active', 'modified_on', 'created_on'], 'integer'],
            [['type'], 'string', 'max' => 50],
            [['config_val1', 'config_val2', 'config_val3', 'config_val4', 'config_val5', 'config_val6', 'config_val7'], 'string', 'max' => 100],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'type' => 'Type',
            'config_val1' => 'Config Val1',
            'config_val2' => 'Config Val2',
            'config_val3' => 'Config Val3',
            'config_val4' => 'Config Val4',
            'config_val5' => 'Config Val5',
            'config_val6' => 'Config Val6',
            'config_val7' => 'Config Val7',
            'is_active' => 'Is Active',
            'modified_on' => 'Modified On',
            'created_on' => 'Created On',
        ];
    }
}
