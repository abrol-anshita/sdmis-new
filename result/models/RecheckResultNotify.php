<?php

namespace result\models;

use Yii;

/**
 * This is the model class for table "recheck_result_notify".
 *
 * @property string $olroll
 * @property string $olsub1
 * @property string $res1
 */
class RecheckResultNotify extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'recheck_result_notify';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['olroll'], 'string', 'max' => 12],
            [['olsub1'], 'string', 'max' => 3],
            [['res1'], 'string', 'max' => 25],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'olroll' => 'Olroll',
            'olsub1' => 'Olsub1',
            'res1' => 'Res1',
        ];
    }
}
