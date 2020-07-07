<?php
namespace backend\models;

use Yii;
use yii\base\Model;
use common\models\Student;
use components\Helper;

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
            ['new_password', 'match', 'pattern' => Helper::passwordRegex(), 'message' => 'Password must be 8 chanacter long, contain at least one lower and upper case chanacter, one special character and a digit.'],
        ];
    }
}
