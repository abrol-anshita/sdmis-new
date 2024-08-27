<?php
namespace components;

use yii\base\Component;

/**
 * GoogleAuthenticator component to generate secret key and verify code from google authenticator
 * REQUIRED : 2amigos/qrcode-library 
 * Register QrCode Component as 'qrcode' => ['class' => '\Da\QrCode\Component\QrCodeComponent']
 * @author Ashish Rawat
 */
class GoogleAuthenticator extends Component
{
    private $_secret;
    private $_codeLength = 6;
    private $_algo = 'SHA256';
    private $_period = 30;
    private $_issuer = 'nios'; // change it to a different issuer( used as title/label in the google authenticator on the entry )
    private $_qrcode;

    /**
     *  action - the action to be shown in title
     */
    private $_action = 'authentication';

    public static $_validAlgo = ['SHA1', 'SHA256', 'SHA512'];

    public function init()
    {
        try {
            $this->_qrcode = \Yii::$app->qrcode;
        } catch (\Throwable $th) {
            throw new \Exception('2amigos/qrcode-library required: https://github.com/2amigos/qrcode-library/blob/master/docs/index.md');
        }
        parent::init();
    }

    /**
     * Google Authenticator Secret
     */
    public function setSecret($secret)
    {
        $this->_secret = $secret;
    }

    /**
     * Issuer - Title/Label on the key to show in the Google Authenticator 
     */
    public function setIssuer($issuer)
    {
        $this->_issuer = $issuer;
    }

    /**
     * Actin - title to add in the label/title of the key to show in the Google Authenticator 
     */
    public function setAction($action)
    {
        $this->_action = $action;
    }

    public function getAction(){
        return $this->_action;
    }

    /**
     * Algo - valid 
     * @param $algo 'SHA1','SHA256','SHA512'
     */
    public function setAlgo($algo)
    {
        if (!in_array($algo, self::$_validAlgo)) {
            throw new \Exception('Invalid Algo supplied.');
        }
        $this->_algo = $algo;
    }

    /**
     * Google Authenticator Secret
     * Secret is: ".\Yii::$app->authenticator->secret;
     * @return string Google Authenticator Secret
     */
    public function getSecret($secretLength = 32)
    {
        $this->_secret = $this->createSecret($secretLength);
        return $this->_secret;
    }

    /**
     * Get QR-Code as data:uri url
     */
    public function getQRCodeDataUri()
    {
        $qrParams = 'otpauth://totp/' . $this->_issuer .':'. $this->_action . '?secret=' . $this->_secret ;
        if(!empty($this->_issuer)){
            $qrParams .='&issuer=' . $this->_issuer;
        }

        $qrParams .= '&algorithm=SHA256&digits='.$this->_codeLength.'&period='. $this->_period;
        return $this->_qrcode->setText($qrParams)
            ->setSize(500)
            ->setMargin(5)
            ->writeDataUri();
    }

    /**
     * Code
     * @param $secret string Secret
     * @param $code string Code
     * @param int|null $currentTimeSlice time slice if we want use other that time()
     * @return bool
     */
    public function verifyCode($code, $secret = null)
    {
        if(empty($secret)){
            $secret = $this->_secret;
        }
        return $this->verifyCodeCheck($secret, $code, 2);
    }

    /**
     * Calculate the code, with given secret and point in time.
     *
     * @param string   $secret
     * @param int|null $timeSlice
     *
     * @return string
     */
    private function getCode($secret, $timeSlice = null)
    {
        if ($timeSlice === null) {
            $timeSlice = floor(time() / 30);
        }

        $secretkey = $this->_base32Decode($secret);

        // Pack time into binary string
        $time = chr(0) . chr(0) . chr(0) . chr(0) . pack('N*', $timeSlice);
        // Hash it with users secret key
        $hm = hash_hmac($this->_algo, $time, $secretkey, true);
        // Use last nipple of result as index/offset
        $offset = ord(substr($hm, -1)) & 0x0F;
        // grab 4 bytes of the result
        $hashpart = substr($hm, $offset, 4);

        // Unpak binary value
        $value = unpack('N', $hashpart);
        $value = $value[1];
        // Only 32 bits
        $value = $value & 0x7FFFFFFF;

        $modulo = pow(10, $this->_codeLength);

        return str_pad($value % $modulo, $this->_codeLength, '0', STR_PAD_LEFT);
    }

    /**
     * Check if the code is correct. This will accept codes starting from $discrepancy*30sec ago to $discrepancy*30sec from now.
     *
     * @param string   $secret
     * @param string   $code
     * @param int      $discrepancy      This is the allowed time drift in 30 second units (8 means 4 minutes before or after)
     * @param int|null $currentTimeSlice time slice if we want use other that time()
     *
     * @return bool
     */
    private function verifyCodeCheck($secret, $code, $discrepancy = 1, $currentTimeSlice = null)
    {
        if ($currentTimeSlice === null) {
            $currentTimeSlice = floor(time() / 30);
        }
        if (strlen($code) != 6) {
            return false;
        }
        for ($i = -$discrepancy; $i <= $discrepancy; ++$i) {
            $calculatedCode = $this->getCode($secret, $currentTimeSlice + $i);
            if ($this->timingSafeEquals($calculatedCode, $code)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Create new secret.
     * 16 characters, randomly chosen from the allowed base32 characters.
     *
     * @param int $secretLength
     *
     * @return string
     */
    private function createSecret($secretLength = 16)
    {
        $validChars = $this->_getBase32LookupTable();

        // Valid secret lengths are 80 to 640 bits
        if ($secretLength < 16 || $secretLength > 128) {
            throw new \Exception('Bad secret length');
        }
        $secret = '';
        $rnd = false;
        if (function_exists('random_bytes')) {
            $rnd = random_bytes($secretLength);
        } elseif (function_exists('mcrypt_create_iv')) {
            $rnd = mcrypt_create_iv($secretLength, MCRYPT_DEV_URANDOM);
        } elseif (function_exists('openssl_random_pseudo_bytes')) {
            $rnd = openssl_random_pseudo_bytes($secretLength, $cryptoStrong);
            if (!$cryptoStrong) {
                $rnd = false;
            }
        }
        if ($rnd !== false) {
            for ($i = 0; $i < $secretLength; ++$i) {
                $secret .= $validChars[ord($rnd[$i]) & 31];
            }
        } else {
            throw new \Exception('No source of secure random');
        }

        $this->_secret = $secret;
        return $secret;
    }

    /**
     * Get array with all 32 characters for decoding from/encoding to base32.
     *
     * @return array
     */
    private function _getBase32LookupTable()
    {
        return array(
            'A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', //  7
            'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', // 15
            'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', // 23
            'Y', 'Z', '2', '3', '4', '5', '6', '7', // 31
            '=',  // padding char
        );
    }

    /**
     * decode base32.
     *
     * @param $secret
     *
     * @return bool|string
     */
    private function _base32Decode($secret)
    {
        if (empty($secret)) {
            return '';
        }

        $base32chars = $this->_getBase32LookupTable();
        $base32charsFlipped = array_flip($base32chars);

        $paddingCharCount = substr_count($secret, $base32chars[32]);
        $allowedValues = array(6, 4, 3, 1, 0);
        if (!in_array($paddingCharCount, $allowedValues)) {
            return false;
        }
        for ($i = 0; $i < 4; ++$i) {
            if ($paddingCharCount == $allowedValues[$i] &&
                substr($secret, -($allowedValues[$i])) != str_repeat($base32chars[32], $allowedValues[$i])) {
                return false;
            }
        }
        $secret = str_replace('=', '', $secret);
        $secret = str_split($secret);
        $binaryString = '';
        for ($i = 0; $i < count($secret); $i = $i + 8) {
            $x = '';
            if (!in_array($secret[$i], $base32chars)) {
                return false;
            }
            for ($j = 0; $j < 8; ++$j) {
                $x .= str_pad(base_convert(@$base32charsFlipped[@$secret[$i + $j]], 10, 2), 5, '0', STR_PAD_LEFT);
            }
            $eightBits = str_split($x, 8);
            for ($z = 0; $z < count($eightBits); ++$z) {
                $binaryString .= (($y = chr(base_convert($eightBits[$z], 2, 10))) || ord($y) == 48) ? $y : '';
            }
        }

        return $binaryString;
    }

    /**
     * A timing safe equals comparison
     * more info here: http://blog.ircmaxell.com/2014/11/its-all-about-time.html.
     *
     * @param string $safeString The internal (safe) value to be checked
     * @param string $userString The user submitted (unsafe) value
     *
     * @return bool True if the two strings are identical
     */
    private function timingSafeEquals($safeString, $userString)
    {
        if (function_exists('hash_equals')) {
            return hash_equals($safeString, $userString);
        }
        $safeLen = strlen($safeString);
        $userLen = strlen($userString);

        if ($userLen != $safeLen) {
            return false;
        }

        $result = 0;

        for ($i = 0; $i < $userLen; ++$i) {
            $result |= (ord($safeString[$i]) ^ ord($userString[$i]));
        }

        // They are only identical strings if $result is exactly 0...
        return $result === 0;
    }
}
