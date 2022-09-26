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
    //public $captcha;

    public $google_recapcha_response;
    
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
        $rules = [
            
            [['email'], 'required', 'message' => 'email cannot be blank.'],
            [['google_recapcha_response'], 'string'],
            
            // [['captcha'], 'required'],
            // [['captcha'], 'captcha', 
            //     'captchaAction' => \yii\helpers\Url::toRoute('library-users/captcha'),
            //     'message' => 'The captcha code is incorrect.', 'caseSensitive' => true],
        ];

        //Verify Re-Captcha only for Production Environment
        if (!\components\Helper::isDevlopmentApplication()) {
            $rules[] = ['google_recapcha_response', 'validateGoogleReCaptcha'];
        }

        return $rules;
    }

    public function validateGoogleReCaptcha($token)
    {
        $response =  Yii::$app->googleReCaptcha->verify($token);
        if(!$response){
            $this->addError('googleReCaptcha', 'Google Re-Captcha Verfication Failed.');
        }
        return $response;
    }
    

}
