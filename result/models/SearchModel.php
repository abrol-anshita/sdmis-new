<?php

namespace result\models;

class SearchModel extends \yii\base\Model
{

    const TYPE_ONDEMAND = 1;
    const TYPE_PUBLIC_EXAM = 2;
    const TYPE_RW_LETTER = 3;

    public $roll_number;
    public $type;
    public $captcha;
    public $robottoken;

    public function rules()
    {
        return [
            [['roll_number',], 'required'],
            [['roll_number'], 'string', 'max' => 12],
            [['captcha'], 'captcha', 
                'captchaAction' => \yii\helpers\Url::toRoute('home/captcha'),
                'message' => 'The captcha code is incorrect.'],
            [['type', 'robottoken'], 'safe']
        ];
    }

    public static function getPhoto($enrollmentNo)
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://sdmisapi.nios.ac.in/service/v1/script/get-student-photo");
        curl_setopt($ch, CURLOPT_POST, 1); // set post data to true
        curl_setopt($ch, CURLOPT_POSTFIELDS, "enrollment_no=" . $enrollmentNo);   // post data
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $json = curl_exec($ch);
        curl_close($ch);
        $result = \yii\helpers\Json::decode($json);
        if (!empty($result)) {
            return $result['data']['photo'];
        }
        return 'https://voc.nios.ac.in/static/dist/images/avatar.png';
    }

    public static function getCourseName($enrollmentNo)
    {
        $courseCode = 0;
        if(strlen($enrollmentNo) == 9){
            $courseCode = $enrollmentNo[5];
        }elseif(strlen($enrollmentNo) == 11){
            $code = substr($enrollmentNo, 0, 2);
            if($code == '90' || $code == '91' || $code == '92' || $code == '93'){
                $courseCode = $enrollmentNo[5];
            }else{
                $courseCode = $enrollmentNo[7];
            }
            
        }elseif(strlen($enrollmentNo) == 12){
            $code = substr($enrollmentNo, 0, 2);
            if($code == '90' || $code == '92' || $code == '93'){
                $courseCode = $enrollmentNo[6];
            }else{
                $courseCode = $enrollmentNo[8];
            }
        }
        
        if($courseCode == 3){
            return 'Senior Secondary';
        }elseif ($courseCode == 2) {
            return 'Secondary';
        }else{
            return ' ';
        }
    }

}
