<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "result_type".
 *
 * @property int $id
 * @property string $guid
 * @property string $type
 * @property string $name
 * @property int $modified_on
 * @property int $created_on
 */
class ResultType extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'result_type';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['modified_on', 'created_on'], 'integer'],
            [['guid'], 'string', 'max' => 36],
            [['type'], 'string', 'max' => 10],
            [['name'], 'string', 'max' => 50],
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
            'name' => Yii::t('app', 'Name'),
            'modified_on' => Yii::t('app', 'Modified On'),
            'created_on' => Yii::t('app', 'Created On'),
        ];
    }
}
