<?php

namespace common\models;


use Yii;
use common\models\base\AuthItemChild As BaseAuthItemChild;

/**
 * This is the model class for table "AuthItemChild".
 * 
 *@author Jaspreet
 */
class AuthItemChild extends BaseAuthItemChild
{

    public function behaviors()
    {
        return [
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['parent','child']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'parent' => 'cleanEncodeUTF8',
                        'child' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'parent' => 'cleanEncodeUTF8',
                        'child' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
        ];
    }
    
}
