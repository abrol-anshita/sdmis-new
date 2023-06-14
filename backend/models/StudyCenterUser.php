<?php

namespace backend\models;

use Yii;
use yii\base\Model;

/**
 * Study Center user form
 * @author Amit Handa
 */
class StudyCenterUser extends Model
{

    public $regional_center_code;
    public $category;
    public $user_prefix;
    public $password_postfix;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['category', 'user_prefix', 'password_postfix'], 'required'],
            [['regional_center_code', 'category'], 'integer'],
            [['user_prefix', 'password_postfix'], 'string'],
        ];
    }
    
    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['modified_on', 'created_on'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['modified_on'],
                ],
            ],
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['user_prefix','password_postfix']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'user_prefix' => 'cleanEncodeUTF8',
                        'password_postfix' => 'cleanEncodeUTF8',
                    ],
                ]
            ],
            
        ];
    }
}
