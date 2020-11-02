<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "result_setting".
 *
 * @property int $id
 * @property string $search_result_heading
 * @property string $result_detail_heading
 * @property int $created_at
 * @property int $updated_at
 */
class ResultSetting extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'result_setting';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['created_at', 'updated_at'], 'integer'],
            [['search_result_heading', 'result_detail_heading'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'search_result_heading' => Yii::t('app', 'Search Result Heading'),
            'result_detail_heading' => Yii::t('app', 'Result Detail Heading'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
        ];
    }
}
