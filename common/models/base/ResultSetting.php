<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "result_setting".
 *
 * @property int $id
 * @property int $type
 * @property string|null $search_result_heading
 * @property string|null $result_detail_heading1
 * @property string|null $result_detail_heading2
 * @property int|null $display_order
 * @property string|null $exam_year
 * @property string|null $content
 * @property int|null $created_on
 * @property int|null $modified_on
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
            [['type', 'display_order', 'created_on', 'modified_on'], 'integer'],
            [['search_result_heading', 'result_detail_heading1', 'result_detail_heading2'], 'string', 'max' => 255],
            [['exam_year'], 'string', 'max' => 200],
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
            'result_detail_heading1' => 'Result Detail Heading1',
            'result_detail_heading2' => 'Result Detail Heading2',
            'display_order' => 'Display Order',
            'exam_year' => 'Exam Year',
            'content' => 'Content',
            'created_on' => 'Created On',
            'modified_on' => 'Modified On',
        ];
    }
}
