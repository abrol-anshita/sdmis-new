<?php

namespace common\models;

use Yii;
use common\models\base\StudyCenterNotification as BaseStudyCenterNotification;

class StudyCenterNotification extends BaseStudyCenterNotification
{

    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [ 'created_on'],
                    
                ],
            ],
            
            
            
        ];
    }

    public function 

}
