<?php

namespace frontend\models;

use Yii;
use yii\base\Model;
use common\models\LibraryUsers;

/**
 * Description of Login form
 * Master Password For Temp : password!@12#$34
 * @author Hp
 */
class DigitalLibraryLoginForm extends Model
{

    public $email;
    public $captcha;
    private $libraryUsersModel;
    public $hasStudentLogin = true;
    public $ip_address;
    
    
    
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
            // username and password are both required
            [['email'], 'required', 'message' => 'email cannot be blank.'],
            
            [['captcha'], 'required'],
            [['captcha'], 'captcha', 
                'captchaAction' => \yii\helpers\Url::toRoute('library-users/captcha'),
                'message' => 'The captcha code is incorrect.', 'caseSensitive' => true],
            ];
    }
    
    

    /**
     * Logs in a student using the provided username number and password.
     *
     * @return bool whether the student is logged in successfully
     */
    public function login()
    {
        if ($this->validate()) {
            $loginDetail = Yii::$app->libraryUsers->login($this->getLibraryUsers());
            if(!empty($this->ip_address)){
                Yii::$app->session->set('ip_address', $this->ip_address);
            }
            return $loginDetail;
        }
        else {
            return false;
        }
    }
    
    
    protected function getLibraryUsers()
    {
        
        if ($this->libraryUsersModel === null) {
            $params = [
                
                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
            ];
            $this->libraryUsersModel = LibraryUsers::findByEmailId($this->email, $params);
        }

        return $this->libraryUsersModel;
    }

}
