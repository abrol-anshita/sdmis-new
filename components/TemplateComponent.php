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
        $pattern = '{{%s}}';
        foreach ($params as $key => $val) {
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
        $this->templateContent = 'Dear '.$name.', We have created a login in the NIOS Student Management Information '
                . 'System Portal Successfully !! Below are the Login credentials  '
                . 'Url: '.$domain.'  '
                . 'Username: '.$username.'  '
                . 'Password: '.$password.'  ';
        
        return $this->templateContent;
    }
    public function GenerateTemplate($params = [])
    {
        if(empty($params)){
            return '';
        }
        self::buildTemplate($params);
        return $this->templateContent;
    }

}
