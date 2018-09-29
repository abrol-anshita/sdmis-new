<?php

namespace components;

use Yii;
use yii\base\Component;

class Security extends Component 
{

    public static function encrypt($str, $key) 
    {
        $key = self::hex2bin($key);

        $td = mcrypt_module_open("rijndael-128", "", "cbc", "fedcba9876543210");

        mcrypt_generic_init($td, $key, "fedcba9876543210");
        $encrypted = mcrypt_generic($td, $str);

        mcrypt_generic_deinit($td);
        mcrypt_module_close($td);

        return bin2hex($encrypted);
    }

    public static function decrypt($code, $key) 
    {
        $key = self::hex2bin($key);
        $code = self::hex2bin($code);

        $td = mcrypt_module_open("rijndael-128", "", "cbc", "");

        mcrypt_generic_init($td, $key, "fedcba9876543210");
        $decrypted = mdecrypt_generic($td, $code);

        mcrypt_generic_deinit($td);
        mcrypt_module_close($td);

        return utf8_encode(trim($decrypted));
    }

    private static function hex2bin($hexdata) 
    {
        $bindata = "";

        for ($i = 0; $i < strlen($hexdata); $i += 2) {
            $bindata .= chr(hexdec(substr($hexdata, $i, 2)));
        }
        return $bindata;
    }

}
