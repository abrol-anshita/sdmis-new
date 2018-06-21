<?php

namespace components;

use Yii;

/**
 * Description of TemplateComponent
 *
 * @author Ravi Sikarwar
 */
class TemplateComponent extends \yii\base\Component
{

    public $templateContent;

    public function buildTemplate($params = [])
    {
        //replace template var with value
        $token = [
            'username' => 'abc',
            'firstname' => 'abc',
            'password' => 'abc',
        ];
        $pattern = '{{%s}}';
        foreach ($token as $key => $val) {
            $varMap[sprintf($pattern, $key)] = $val;
        }

        $this->templateContent = strtr($params['content'], $varMap);
    }
    
    public function OtpSmsMessage($otp = NULL)
    {
        if(empty($otp)){
            return '';
        }
        $this->templateContent = 'Dear User, Your generated PIN(OTP) is '.$otp.' Please validate through this OTP code. From NIOS HQ';
        
        return $this->templateContent;
    }
    
    public function LoginDetailsMail($name, $username, $password)
    {
        $domain = (isset($_SERVER) && isset($_SERVER['HTTP_HOST'])) ? $_SERVER['HTTP_HOST'] : '';
        $this->templateContent = 'Dear '.$name.'\\n, We have created a login in the NIOS Student Management Information '
                . 'System Portal Successfully !!\\n Below are the Login credentials \\n'
                . 'Url: '.$domain.'\\n'
                . 'Username: '.$username.'\\n'
                . 'Password: '.$password.'\\n';
        
        return $this->templateContent;
    }

}
