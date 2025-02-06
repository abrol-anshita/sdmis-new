<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "dynamic_reports".
 *
 * @property int $repcat
 * @property int $repsubcat
 * @property int $repid
 * @property string|null $title
 * @property string|null $selectclause
 * @property string|null $fromclause
 * @property string|null $whereclause
 * @property string|null $groupclause
 * @property string|null $havingclause
 * @property string|null $orderclause
 */
class DynamicReports extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'dynamic_reports';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['repcat', 'repsubcat', 'repid'], 'required'],
            [['repcat', 'repsubcat', 'repid'], 'integer'],
            [['selectclause', 'fromclause', 'whereclause', 'groupclause', 'havingclause', 'orderclause'], 'string'],
            [['title'], 'string', 'max' => 500],
            [['repcat', 'repsubcat', 'repid'], 'unique', 'targetAttribute' => ['repcat', 'repsubcat', 'repid']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'repcat' => 'Repcat',
            'repsubcat' => 'Repsubcat',
            'repid' => 'Repid',
            'title' => 'Title',
            'selectclause' => 'Selectclause',
            'fromclause' => 'Fromclause',
            'whereclause' => 'Whereclause',
            'groupclause' => 'Groupclause',
            'havingclause' => 'Havingclause',
            'orderclause' => 'Orderclause',
        ];
    }
}
