<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "system".
 *
 * @property int $id
 * @property string $guid
 * @property string $type
 * @property string $sub_type
 * @property string $json_data
 * @property int $modified_on
 * @property int $created_on
 */
class System extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'system';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['type'], 'required'],
            [['json_data'], 'string'],
            [['modified_on', 'created_on'], 'integer'],
            [['guid'], 'string', 'max' => 40],
            [['type', 'sub_type'], 'string', 'max' => 100],
            [['guid'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'guid' => Yii::t('app', 'Guid'),
            'type' => Yii::t('app', 'Type'),
            'sub_type' => Yii::t('app', 'Sub Type'),
            'json_data' => Yii::t('app', 'Json Data'),
            'modified_on' => Yii::t('app', 'Modified On'),
            'created_on' => Yii::t('app', 'Created On'),
        ];
    }
}
