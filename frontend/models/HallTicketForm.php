<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace frontend\models;
use components\exceptions\AppException;

use Yii;
/**
 * Description of HallTicketForm
 *
 * @author Pawan
 */
class HallTicketForm extends \yii\base\Model
{

    public $roll_number;
    public $type;
    public $regional_center_code;
    //public $academic_year_code;
    //public $block_code;

    const TYPE_THEORY = 1;
    const TYPE_PRACTICAL = 2;
    const TYPE_FA = 3;

    public $enablePracticalHallTicket = TRUE;
    public $enableTheroyHallTicket = TRUE;
    
    const HALL_TICKET_URL = "https://examsapi.nios.ac.in/v1/student/index";
    //const HALL_TICKET_URL = "http://dev.exam-portal-api.com/v1/student/index";
    const FA_HALL_TICKET_URL = "https://examsapi.nios.ac.in/v1/student/fa-hall-ticket";
   // const FA_HALL_TICKET_URL = "http://dev.exam-portal-api.com/v1/student/fa-hall-ticket";
    const CENTER_DATA_URL = "https://examsapi.nios.ac.in/v1/exam-center/get";

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['roll_number', 'type'], 'required'],
            [['type', 'regional_center_code'], 'integer'],
        ];
    }
    
    public function attributeLabels()
    {
        return [
            'roll_number' => 'Enrollment Number',
            'type' => 'Hall Ticket Type'
        ];
    }
    
    public function search()
    {
        if ($this->type == self::TYPE_THEORY) {
            $queryData = $this->actionGetData(self::HALL_TICKET_URL, [
                'enrollmentNo' => $this->roll_number,
                'type' => $this->type,
               // 'examYear' => $this->academic_year_code,
              //  'examBlock' => $this->block_code
            ]);
            if(empty($queryData)){
                return false;
            }
            $queryData = \yii\helpers\Json::decode($queryData);
            return $queryData['data'];
        }
        else {
            $queryData = $this->actionGetData(self::HALL_TICKET_URL, [
                'enrollmentNo' => $this->roll_number,
                'type' => $this->type,
             //   'examYear' => $this->academic_year_code,
              //  'examBlock' => $this->block_code
            ]);
            if(empty($queryData)){
                return false;
            }
            $queryData = \yii\helpers\Json::decode($queryData);
            return $queryData['data'];
        }
    }

    public function faSearch()
    {
        if ($this->type == self::TYPE_FA) {
            $queryData = $this->actionGetFaData(self::FA_HALL_TICKET_URL, [
                'enrollmentNo' => $this->roll_number,
                'type' => $this->type,
                'examYear' => '2025',
                'examBlock' => '11',
            ]);
            if(empty($queryData)){
                return false;
            }
            $queryData = \yii\helpers\Json::decode($queryData);
            
            return $queryData['data'];
        }
    }
    
    public static function findStudentPhoto($rollNumber)
    {
        $studentModel = \common\models\Student::findByEnrollment($rollNumber);
       
        // Added temporary
        if($studentModel['regional_code'] ==105 || $studentModel['district_code'] == 912409  ){
                    throw new AppException("Hall Ticket is Closed");
        }
        if ($studentModel !== NULL) {
            $params = [
                'selectCols' => ['media.cdn_path'],
                'type' => \common\models\StudentDocument::PHOTO,
                'joinMedia' => 'innerJoin',
            ];
            $documentModel = \common\models\StudentDocument::findByStudentId($studentModel['id'], $params);
            if($documentModel !== NULL) {
                return Yii::$app->amazons3->getPrivateMediaUrl($documentModel['cdn_path']);
            }
        }
       
        return FALSE;
    }

    private function __findTheoryModel()
    {
        $model = \common\models\TheoryHallTicket::find()
                ->where('ROLLNO_N = :rollNumber', [':rollNumber' => $this->roll_number])
                ->asArray()
                ->one();
        if ($model === NULL) {
            return FALSE;
        }
        return $model;
    }

    private function __findPracticalModel()
    {
        $model = \common\models\PracticalHallTicket::find()
                ->where('ROLLNO_N = :rollNumber', [':rollNumber' => $this->roll_number])
                ->asArray()
                ->one();
        if ($model === NULL) {
            return FALSE;
        }
        return $model;
    }
    
    public function actionGetData($url, $params = [])
    {
        $curl = curl_init();
        $data =  array(
            "enrollmentNo"=> $params['enrollmentNo'], 
            "type" => $params['type']);
       
        $data = \yii\helpers\Json::encode($data);
        
        curl_setopt_array($curl, array(
          CURLOPT_URL => $url,
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_SSL_VERIFYHOST => false,
          CURLOPT_SSL_VERIFYPEER => false,
          CURLOPT_ENCODING => "",
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 30,
          CURLOPT_HTTPHEADER => array("Content-Type: application/json"),
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => "POST",
          CURLOPT_POSTFIELDS => $data
          //CURLOPT_POSTFIELDS => "enrollmentNo={$params['enrollmentNo']}&type={$params['type']}}",
        ));

        $response = curl_exec($curl);
        //print_r($response);exit;
        $err = curl_error($curl);

        curl_close($curl);

        if ($err) {
          echo "cURL Error #:" . $err;
        } else {
            if(!empty($response)){
                return $response;
            }
            return false;
        }
    }
    
    public function getCenterData()
    {
        $curl = curl_init();

        curl_setopt_array($curl, array(
          CURLOPT_URL => self::CENTER_DATA_URL,
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_SSL_VERIFYHOST => false,
          CURLOPT_SSL_VERIFYPEER => false,
          CURLOPT_ENCODING => "",
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 30,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => "POST",
          CURLOPT_POSTFIELDS => "enrollment=".$this->roll_number."&regionalCentreCode=".$this->regional_center_code,
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);

        if ($err) {
          echo "cURL Error #:" . $err;
        } else {
            if(!empty($response)){
                $queryData = \yii\helpers\Json::decode($response);
                return $queryData['data'];
            }
            return false;
        }
    }

    public function actionGetFaData($url, $params = [])
    {
        $curl = curl_init();
        $data =  array(
                "enrollmentNo"=> $params['enrollmentNo'], 
                "type" => $params['type'], 
                "examYear" => $params['examYear'], 
                "examBlock" => $params['examBlock']);
           
        $data = \yii\helpers\Json::encode($data);
        
        curl_setopt_array($curl, array(
          CURLOPT_URL => $url,
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_SSL_VERIFYHOST => false,
          CURLOPT_SSL_VERIFYPEER => false,
          CURLOPT_ENCODING => "",
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 30,
          CURLOPT_HTTPHEADER => array("Content-Type: application/json"),
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => "POST",
          CURLOPT_POSTFIELDS => $data
         // CURLOPT_POSTFIELDS => "enrollmentNo={$params['enrollmentNo']}&type={$params['type']}&examYear={$params['examYear']}&examBlock={$params['examBlock']}",
        ));


        $response = curl_exec($curl);
       // print_r($response);exit;
        $err = curl_error($curl);

        curl_close($curl);

        if ($err) {
          echo "cURL Error #:" . $err;
        } else {
            if(!empty($response)){
                return $response;
            }
            return false;
        }
    }
    
}
