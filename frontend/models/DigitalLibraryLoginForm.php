<?php

namespace frontend\models;

use Yii;
use yii\base\Model;
use common\models\LibraryUsers;

/**
 * Description of DigitalLibraryLoginForm form
 *
 * @author Hp
 */
class DigitalLibraryLoginForm extends Model
{

    public $email;
    public $captcha;
    
    public function behaviors()
    {
        return [
            \components\behaviors\LoginBehavior::className()
        ];
    }
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            
            [['email'], 'required', 'message' => 'email cannot be blank.'],
            
            [['captcha'], 'required'],
            [['captcha'], 'captcha', 
                'captchaAction' => \yii\helpers\Url::toRoute('library-users/captcha'),
                'message' => 'The captcha code is incorrect.', 'caseSensitive' => true],
            ];
    }
    

}
