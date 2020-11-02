<?php

namespace result\models;

use Yii;
use common\models\base\ResultSetting as BaseResultSetting;

/**
 * Description of ResultSetting
 *
 * @author Pawan
 */
class ResultSetting extends BaseResultSetting
{

    const SETTINGS_ID = 1;
    const TYPE_INDEX_HEADER = 4;
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['updated_at', 'created_at'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['updated_at'],
                ],
            ],
        ];
    }
    
    public static function getSettings($id)
    {
        return self::find()->where('id =:id', [':id' => $id])->one();
    }

}
