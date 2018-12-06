<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "master_view".
 *
 * @property string $master_name
 */
class MasterView extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'master_view';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['master_name'], 'required'],
            [['master_name'], 'string'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'master_name' => Yii::t('app', 'Master Name'),
        ];
    }
}
