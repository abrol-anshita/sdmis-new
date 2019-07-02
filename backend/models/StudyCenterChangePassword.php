<?php
namespace backend\models;

use Yii;
use yii\base\Model;
use common\models\Student;

/**
 * Password reset form
 */
class StudyCenterChangePassword extends Model
{
    public $new_password;
    public $confirm_new_password;

    
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['new_password', 'confirm_new_password'], 'required'],
            ['confirm_new_password', 'compare', 'compareAttribute' => 'new_password'],
            ['new_password', 'string', 'min' => 6],
        ];
    }
}
