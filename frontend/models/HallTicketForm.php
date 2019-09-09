<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace frontend\models;

/**
 * Description of HallTicketForm
 *
 * @author Pawan
 */
class HallTicketForm extends \yii\base\Model
{

    public $roll_number;
    public $type;

    const TYPE_THEORY = 1;
    const TYPE_PRACTICAL = 2;

    public $enablePracticalHallTicket = TRUE;
    public $enableTheroyHallTicket = TRUE;
    
    const HALL_TICKET_URL = "https://examsapi.nios.ac.in/v1/student/index";

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['roll_number', 'type'], 'required'],
            [['type'], 'integer'],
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

            $studentModel = $this->__findTheoryModel();

            $modelAQ = \common\models\TheoryHallTicket::find()
                    ->select(['theory_hall_ticket.*', 'hall_ticket_center.*'])
                    ->where('ROLLNO_N = :rollNumber', [':rollNumber' => $this->roll_number]);
            if ($studentModel['COURSE_CODE'] == \common\models\Course::SECONDARY) {
                $modelAQ->innerJoin('hall_ticket_center', 'hall_ticket_center.CENT_NOX = theory_hall_ticket.CENT_NO');
            }
            else {
                $modelAQ->innerJoin('hall_ticket_center', 'hall_ticket_center.CENT_NOXII = theory_hall_ticket.CENT_NO');
            }
            return $modelAQ->asArray()->one();
        }
        else {
            $queryData = $this->actionGetData(self::HALL_TICKET_URL, [
                'enrollmentNo' => $this->roll_number,
                'type' => $this->type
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
        if ($studentModel !== NULL) {
            $params = [
                'selectCols' => ['media.cdn_path'],
                'type' => \common\models\StudentDocument::PHOTO,
                'joinMedia' => 'innerJoin',
            ];
            $documentModel = \common\models\StudentDocument::findByStudentId($studentModel['id'], $params);
            if($documentModel !== NULL) {
                return $documentModel['cdn_path'];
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

        curl_setopt_array($curl, array(
          CURLOPT_URL => $url,
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_SSL_VERIFYHOST => false,
          CURLOPT_SSL_VERIFYPEER => false,
          CURLOPT_ENCODING => "",
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 30,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => "POST",
          CURLOPT_POSTFIELDS => "enrollmentNo={$params['enrollmentNo']}&type={$params['type']}",
        ));

        $response = curl_exec($curl);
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
