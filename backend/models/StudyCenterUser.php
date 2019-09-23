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

}
