<?php

namespace components;

use Yii;

/**
 * Description of Helper
 *
 * @author Pawan Kumar
 */
class Helper
{

    public static function DownloadRemoteFile($downloadFilePath, $saveFilePath)
    {
        try {

            $ch = curl_init($downloadFilePath);
            if (!$ch) {
                return false;
            }
            $fp = fopen($saveFilePath, 'wb');
            curl_setopt($ch, CURLOPT_FILE, $fp);
            curl_setopt($ch, CURLOPT_HEADER, 0);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
            curl_exec($ch);
            curl_close($ch);
            fclose($fp);

            return $saveFilePath;
        } catch (\Exception $ex) {
            throw $ex;
        }
    }

    /**
     * shorten string but not cut words
     * 
     * */
    public static function shortStr($str, $len, $cut = false, $ellipsis = false)
    {
        if (strlen($str) <= $len) {
            return $str;
        }
        $string = ($cut ? (($ellipsis) ? substr($str, 0, $len - 2) : substr($str, 0, $len)) : substr($str, 0, strrpos(substr($str, 0, $len), ' ')));
        if ($ellipsis) {
            $string .= "...";
        }
        return $string;
    }

    public static function GUIDv4($trim = true)
    {
        // Windows
        if (function_exists('com_create_guid') === true) {
            if ($trim === true)
                return trim(com_create_guid(), '{}');
            else
                return com_create_guid();
        }

        // OSX/Linux
        if (function_exists('openssl_random_pseudo_bytes') === true) {
            $data = openssl_random_pseudo_bytes(16);
            $data[6] = chr(ord($data[6]) & 0x0f | 0x40);    // set version to 0100
            $data[8] = chr(ord($data[8]) & 0x3f | 0x80);    // set bits 6-7 to 10
            return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
        }

        // Fallback (PHP 4.2+)
        mt_srand((float) microtime() * 10000);
        $charid = strtolower(md5(uniqid(rand(), true)));
        $hyphen = chr(45);                  // "-"
        $lbrace = $trim ? "" : chr(123);    // "{"
        $rbrace = $trim ? "" : chr(125);    // "}"
        $guidv4 = $lbrace .
            substr($charid, 0, 8) . $hyphen .
            substr($charid, 8, 4) . $hyphen .
            substr($charid, 12, 4) . $hyphen .
            substr($charid, 16, 4) . $hyphen .
            substr($charid, 20, 12) .
            $rbrace;
        return $guidv4;
    }

    public static function randomStringToken($length = 16)
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }
        return $randomString;
    }

    public static function getTimeElapsed($time)
    {
        $elapsedTime = time() - $time;

        if ($elapsedTime < 1) {
            return '0 seconds';
        }

        $timeCalArr = array(
            365 * 24 * 60 * 60 => 'year',
            30 * 24 * 60 * 60 => 'month',
            24 * 60 * 60 => 'day',
            60 * 60 => 'hour',
            60 => 'minute',
            1 => 'second'
        );

        $timeElapsedPluralArr = array(
            'year' => 'years',
            'month' => 'months',
            'day' => 'days',
            'hour' => 'hr',
            'minute' => 'min',
            'second' => 'sec'
        );

        foreach ($timeCalArr as $secs => $str) {
            $days = $elapsedTime / $secs;
            if ($days >= 1) {
                $roundFigureDays = round($days);
                return $roundFigureDays . ' ' . ($roundFigureDays > 1 ? $timeElapsedPluralArr[$str] : $str) . ' ago';
            }
        }
    }

    public static function outputJsonResponse($returnArr = [])
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        return $returnArr;
    }

    public static function convertModelErrorsToString($errors)
    {
        $errorStr = '';
        foreach ($errors as $attribute => $attributeErrors) {
            $errorStr .= implode(", ", $attributeErrors) . ". ";
        }

        $errorStr = str_replace(".,", ",", $errorStr);
        $errorStr = str_replace("..", ".", $errorStr);

        return rtrim($errorStr, ", ");
    }

    public static function extractZip($zip_file, $dir_extract)
    {
        $filesArr = [];

        $zip = new \ZipArchive();
        $res = $zip->open($zip_file);

        if ($res === TRUE) {
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $filesArr[] = $dir_extract . "/" . $zip->getNameIndex($i);
            }

            // extract the files
            $zip->extractTo($dir_extract);
            $zip->close();

            return $filesArr;
        } else {
            return FALSE;
        }
    }

    /**
     * Function to convert time to different timezone
     * 
     * @param type $dateTime
     * @param type $convertToTimezone
     * @param type $dateType
     * @param type $dateFromTimezone
     * @param type $disableStrToTime
     * @return type
     */
    public static function getTimezoneDateTime($dateTime, $convertToTimezone = 'UTC', $dateType = 'SHORT', $dateFromTimezone = 'UTC', $disableStrToTime = false)
    {
        try {
            $dateTimeString = ctype_digit($dateTime) ? '@' . $dateTime : (!$disableStrToTime ? '@' . strtotime($dateTime) : $dateTime);
            $dateObj = new \DateTime($dateTimeString, new \DateTimeZone($dateFromTimezone));
            $dateObj->setTimezone(new \DateTimeZone($convertToTimezone));

            if (is_array($dateType)) {
                $returnArray = [];
                foreach ($dateType as $key => $format) {
                    $returnArray[$key] = $dateObj->format($format);
                }

                return $returnArray;
            } else {
                switch ($dateType) {
                    case 'SHORT':
                        return $dateObj->format('M d Y');
                    case 'LONG':
                        return $dateObj->format('F d Y');
                    case 'META':
                        return $dateObj->format('Y-m-d');
                    default:
                        return $dateObj->format($dateType);
                }
            }
        } catch (\Exception $ex) {
            return $dateTime;
        }
    }

    /**
     * Convert a timestamp from $fromTimezone to $toTimezone
     * 
     * @param type $timestamp
     * @param type $format
     * @param type $toTimezone
     * @param type $fromTimezone
     * @return type
     */
    public static function convertNetworkTimeZone($timestamp, $format = 'd-m-Y H:i', $toTimezone = 'UTC', $fromTimezone = 'UTC')
    {
        try {
            return self::getTimezoneDateTime($timestamp, $toTimezone, $format, $fromTimezone);
        } catch (\Exception $ex) {
            return $timestamp;
        }
    }

    public static function getCurrentTimestamp($networkTimeZone = 'UTC', $returnFormat = 'U', $timestamp = null)
    {
        $dateObj = new \DateTime();
        $dateObj->setTimezone(new \DateTimeZone($networkTimeZone));
        if (!empty($timestamp)) {
            $dateObj->setTimestamp($timestamp);
        }
        return $dateObj->format($returnFormat);
    }

    public static function secondsToHHMMSS($seconds, $hideZeroHH = true)
    {
        $H = floor($seconds / 3600);
        $M = ($seconds / 60) % 60;
        $S = $seconds % 60;

        return ($hideZeroHH && $H) == 0 ? sprintf("%02d:%02d", $M, $S) : sprintf("%02d:%02d:%02d", $H, $M, $S);
        # 02:22:05
    }

    public static function cleanGuid($guid, $validation = FALSE)
    {
        if ($guid === NULL)
            return $guid;

        $guid = str_replace(' ', '', $guid); // Replaces all spaces with no spaces.
        $guid = preg_replace('/[^A-Za-z0-9\-]/', '', $guid); // Removes special chars.

        if ($validation) {
            // match Guid Format 00000000(8char)-0000 (4char) - 0000 (4char) - 0000 (4char)-000000000000 (12char)
            if (preg_match('/^[0-9A-Fa-f]{8}-[0-9A-Fa-f]{4}-[0-9A-Fa-f]{4}-[0-9A-Fa-f]{4}-[0-9A-Fa-f]{12}$/', $guid)) {
                return $guid;
            }
            return false;
        }

        return $guid;
    }

    public static function calculateDateDiff($startTimestamp, $endTimestamp)
    {
        $diff = abs($endTimestamp - $startTimestamp);
        $years = floor($diff / (365 * 60 * 60 * 24));
        $months = floor(($diff - $years * 365 * 60 * 60 * 24) / (30 * 60 * 60 * 24));
        $days = floor(($diff - $years * 365 * 60 * 60 * 24 - $months * 30 * 60 * 60 * 24) / (60 * 60 * 24));

        return [
            'years' => $years,
            'months' => $months,
            'days' => $days
        ];
    }

    public static function htmlEncode($content)
    {
        $txt = \yii\helpers\Html::encode($content);

        return $txt;
    }

    public static function getMonths($startMonth, $endMonth, $isSeprateMonthYear = TRUE)
    {
        $start = (new \DateTime($startMonth))->modify('first day of this month');
        $end = (new \DateTime($endMonth))->modify('first day of next month');
        $interval = \DateInterval::createFromDateString('1 month');
        $period = new \DatePeriod($start, $interval, $end);

        $list = [];
        foreach ($period as $dt) {
            if (!$isSeprateMonthYear) {
                $list[] = $dt->format("Y") . '-' . $dt->format("m");
            } else {
                $list[] = [
                    'month' => $dt->format("m"),
                    'year' => $dt->format("Y")
                ];
            }
        }
        return $list;
    }

    public static function httpGet($url)
    {
        $headers = array();

        $headers[] = 'Content-Type: text/plain';

        $curl = curl_init($url);

        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "GET");
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
        $response = curl_exec($curl);


        curl_close($curl);

        return $response;
    }

    public static function GetUserIp()
    {
        //Just get the headers if we can or else use the SERVER global
        if (function_exists('apache_request_headers')) {
            $headers = apache_request_headers();
        } else {
            $headers = $_SERVER;
        }

        //Get the forwarded IP if it exists
        if (array_key_exists('X-Forwarded-For', $headers) && filter_var($headers['X-Forwarded-For'], FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
            $the_ip = $headers['X-Forwarded-For'];
        } elseif (
            array_key_exists('HTTP_X_FORWARDED_FOR', $headers) && filter_var($headers['HTTP_X_FORWARDED_FOR'], FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)
        ) {
            $the_ip = $headers['HTTP_X_FORWARDED_FOR'];
        } else {
            $the_ip = filter_var($_SERVER['REMOTE_ADDR'], FILTER_VALIDATE_IP, FILTER_FLAG_IPV4);
        }

        return $the_ip;
    }

    public static function getArrayAsKeyVal($arr, $removeField = false)
    {
        $retArr = [];
        foreach ($arr as $val) {
            if ($removeField && $removeField == $val)
                continue;
            $retArr[$val] = $val;
        }

        return $retArr;
    }

    public static function getDaysDates($days, $format = 'Y-m-d')
    {
        $m = date("m");
        $de = date("d");
        $y = date("Y");
        $dateArray = array();
        for ($i = 0; $i <= $days - 1; $i++) {
            $dateArray[] = date($format, mktime(0, 0, 0, $m, ($de - $i), $y));
        }
        return array_reverse($dateArray);
    }

    public static function mask($str, $start = 0, $length = null)
    {
        if (empty($str)) {
            return $str;
        }
        $mask = preg_replace("/\S/", "*", $str);
        if (is_null($length)) {
            $mask = substr($mask, $start);
            $str = substr_replace($str, $mask, $start);
        } else {
            $mask = substr($mask, $start, $length);
            $str = substr_replace($str, $mask, $start, $length);
        }
        return $str;
    }

    public static function isJSON($string)
    {
        return is_string($string) && is_array(json_decode($string, true)) && (json_last_error() == JSON_ERROR_NONE) ? true : false;
    }

    public static function isUrlExist($url)
    {
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
        ));

        curl_exec($curl);
        $response = curl_getinfo($curl, CURLINFO_HTTP_CODE);

        curl_close($curl);

        return ($response == 200) ? TRUE : FALSE;
    }

    public static function convertParamsToString($params)
    {
        if (empty($params)) {
            return false;
        }
        $string = '';
        foreach ($params as $key => $value) {
            $string .= preg_replace('/\s+/', '', $value);
        }
        return $string;
    }

    public static function range($start = 0, $end, $leadingWithZero = 0)
    {
        $temp = [];
        $range = range($start, $end);
        foreach ($range as $number) {
            $temp[] = ($leadingWithZero > 0) ? sprintf("%0{$leadingWithZero}s", $number) : $number;
        }
        return $temp;
    }

    public static function getDaysBetweenTwoDates($startDate, $endDate)
    {
        $start = new \DateTime(date('Y-m-d H:i:s', strtotime($startDate)));
        $end = new \DateTime(date('Y-m-d H:i:s', strtotime($endDate)));
        $days = (int) $end->diff($start)->format("%a");
        return $days;
    }

    public static function emailMasking($email)
    {
        $maskEmail = '';
        if (!empty($email)) {      
            $splitEmail = explode('@', trim($email));
            $emailDomain = preg_replace('/\./', '[dot]', isset($splitEmail[1])?$splitEmail[1]:null, 1);
            $maskEmail = $splitEmail[0] . '[at]' . $emailDomain;
        }
        return $maskEmail;
    }

    public static function mobileMasking($mobileNo)
    {
        $maskMobileNo = '';
        if (!empty($mobileNo)) {      
            $splitMobile = substr( $mobileNo, 0, 2 ); 
            $asterisksNumber = str_repeat( '*', ( strlen( $mobileNo ) - 4 ) );
            $last2Number = substr( $mobileNo, -2 );

            $maskMobileNo = $splitMobile . $asterisksNumber. $last2Number;
        }
        return $maskMobileNo;
    }

    public static function passwordRegex($minlength = 8, $smallCharac = 'a-z', $minsmallCharaLen = 1, $bigCharac = 'A-Z', $minbigCharaLen = 1, $number = '\d', $minNumberLen = 1, $specialChara = '\W', $specialCharaLen = 1)
    {
        $startRegex = '/^\S*';
        $minimunLength = '(?=\S{' . $minlength . '})';
        $smallCharacter = '(?=\S*[' . $smallCharac . ']{' . $minsmallCharaLen . '})';
        $bigCharacter = '(?=\S*[' . $bigCharac . ']{' . $minbigCharaLen . '})';
        $number = '(?=\S*[' . $number . ']{' . $minNumberLen . '})';
        $specialCharacter = '(?=\S*[' . $specialChara . ']{' . $specialCharaLen . '})';
        $endRegex = '\S*$/';

        $finalRegex = $startRegex . $minimunLength . $smallCharacter . $bigCharacter . $number . $specialCharacter . $endRegex;
        return $finalRegex;
    }

    public static function checkUploadFileContent($filePath)
    {
        $contents = file_get_contents($filePath);
        if (strpos($contents, '<script>') !== false) {
            return false;
        }
        $mysqlParams = ['select', 'SELECT', 'drop', 'DROP', 'database', 'DATABASE', 'show', 'SHOW', 'tables', 'TABLES'];

        foreach ($mysqlParams as $params) {
            if (strpos($contents, $params) !== false) {
                return false;
            }
        }

        return true;
    }

    public static function getCurrencyRate()
    {
        $currencyData = file_get_contents(Yii::$app->params['currencyApiNew']);
        $currencyDataArr = \yii\helpers\Json::decode($currencyData);

        if (empty($currencyData) || empty($currencyDataArr['USD_INR'])) {
            return false;
        }

        return round($currencyDataArr['USD_INR'], 2);
    }

    public static function buildUrl($url, $params = [])
    {
        $temp[] = $url;
        if (!empty($params)) {
            foreach ($params as $key => $data) {
                if (!empty($data)) {
                    $temp[$key] = $data;
                }
            }
        }

        return \yii\helpers\Url::toRoute($temp);
    }

    public static function getUTCTimestampFormat($timestamp = '')
    {
        $timestamp = $timestamp ?? time();
        return date('Y-m-d', $timestamp) . 'T' . date('H:i:s') . '.000Z';
    }

    public static function integerToRoman($integer)
    {
        // Convert the integer into an integer (just to make sure)
        $integer = intval($integer);
        $result = '';

        // Create a lookup array that contains all of the Roman numerals.
        $lookup = array(
            'M' => 1000,
            'CM' => 900,
            'D' => 500,
            'CD' => 400,
            'C' => 100,
            'XC' => 90,
            'L' => 50,
            'XL' => 40,
            'X' => 10,
            'IX' => 9,
            'V' => 5,
            'IV' => 4,
            'I' => 1
        );

        foreach ($lookup as $roman => $value) {
            // Determine the number of matches
            $matches = intval($integer / $value);

            // Add the same number of characters to the string
            $result .= str_repeat($roman, $matches);

            // Set the integer to be the remainder of the integer and the value
            $integer = $integer % $value;
        }

        // The Roman numeral should be built, return it
        return $result;
    }

    public static function isDevlopmentApplication()
    {
        if (isset(Yii::$app->params['applicationEnv'] )&& Yii::$app->params['applicationEnv']  === "DEV") { 
            return TRUE;
        }

        return FALSE;
    }

    public static function converCamelCaseStringToHypenCase($str)
    {
        $str = lcfirst($str);
        return preg_replace_callback('/([A-Z])/', function ($word) {
            return '-'.strtolower($word[1]);
        }, $str);
    }

    public static function getAllClientIPs() {
        $ipaddress = [];
        if (isset($_SERVER['HTTP_CLIENT_IP']))
            $ipaddress[] = $_SERVER['HTTP_CLIENT_IP'];
        if(isset($_SERVER['HTTP_X_FORWARDED_FOR']))
            $ipaddress[] = $_SERVER['HTTP_X_FORWARDED_FOR'];
        if(isset($_SERVER['HTTP_X_FORWARDED']))
            $ipaddress[] = $_SERVER['HTTP_X_FORWARDED'];
        if(isset($_SERVER['HTTP_FORWARDED_FOR']))
            $ipaddress[] = $_SERVER['HTTP_FORWARDED_FOR'];
        if(isset($_SERVER['HTTP_FORWARDED']))
            $ipaddress[] = $_SERVER['HTTP_FORWARDED'];
        if(isset($_SERVER['REMOTE_ADDR']))
            $ipaddress[] = $_SERVER['REMOTE_ADDR'];
        
        $ipaddress = implode(',', $ipaddress);
        return $ipaddress;
    }

    public static function buildModelData($modelData, $groupByColumn)
    {
        $returnData = [];
        foreach ($modelData as $data) {
            if(empty($data[$groupByColumn])) continue;
            $returnData[$data[$groupByColumn]] = $data;
        }
        return $returnData;
    }

    /**
     * Debug print backtrace and die.
     * NOTE: for testing purpose only
     */
    public static function track($exit = true)
    {
        echo "<pre>";
        debug_print_backtrace();
        if($exit){
            die;
        } 
    }

    public static function repairBrokenJson($input) {
        // Step 1: Match keys with broken JSON as string value
        $pattern = '/"([^"]+)":"({.*})"/U'; // lazy match to catch inner JSON-looking strings

        $fixed = preg_replace_callback($pattern, function ($matches) {
            $key = $matches[1];
            $val = $matches[2];

            // Escape quotes inside the inner value
            $escapedVal = addcslashes($val, '"\\'); // escape " and \

            return "\"$key\":\"$escapedVal\"";
        }, $input);

        // Step 2: Try decoding now
        $data = json_decode($fixed, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            echo "JSON Decode Error: " . json_last_error_msg() . "\n";
            return null;
        }

        // Step 3: Try decoding any string value that is itself JSON
        foreach ($data as $key => $val) {
            if (is_string($val) && (str_starts_with($val, '{') || str_starts_with($val, '['))) {
                $inner = json_decode($val, true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    $data[$key] = $inner;
                }
            }
        }

        return $data;
    }

}
