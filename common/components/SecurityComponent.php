<?php

namespace common\components;

use Yii;
/**
 * Description of Security
 *
 * @author Pawan Kumar
 */
class SecurityComponent extends \yii\base\Component
{

    private $iv; 
    private $key;
    
    public function init()
    {
        $this->iv = Yii::$app->params['security-iv'];
        $this->key = Yii::$app->params['security-key'];
        parent::init();
    }

    public function setIV($iv) {
        $this->iv = $iv;
    }

    public function setKey($key) {
        $this->key = $key;
    }
    
    /**
     * @param string $str
     * @param bool $isBinary whether to encrypt as binary or not. Default is: false
     * @return string Encrypted data
     */

    
    function encrypt($str)
    {
        $encrypt = openssl_encrypt($str, 'AES-256-CBC', $this->key, 0, $this->iv);
        return $encrypt;
    }

    /**
     * @param string $code
     * @param bool $isBinary whether to decrypt as binary or not. Default is: false
     * @return string Decrypted data
     */
    function decrypt($str)
    {
        $decrypt = openssl_decrypt($str, 'AES-256-CBC', $this->key, 0, $this->iv);
        return $decrypt;
    }

}
