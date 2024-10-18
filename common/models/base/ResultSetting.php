<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "result_setting".
 *
 * @property int $id
 * @property int $type
 * @property string|null $search_result_heading
 * @property string|null $result_detail_heading
 * @property string|null $content
 * @property int|null $created_at
 * @property int|null $updated_at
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
            [['type', 'created_at', 'updated_at'], 'integer'],
            [['search_result_heading', 'result_detail_heading'], 'string', 'max' => 255],
            [['content'], 'string', 'max' => 700],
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
            'search_result_heading' => 'Search Result Heading',
            'result_detail_heading' => 'Result Detail Heading',
            'content' => 'Content',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }
}
