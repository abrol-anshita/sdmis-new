<?php

namespace components;

use GuzzleHttp\Client;
use Yii;

use common\models\caching\ModelCache;
use common\models\LogStudentApi;

/**
 * Description of DigiLocker
 *
 * @author Jasbeer Singh
 */
class ITIStudentApi
{
    // private $apiUrl = 'http://164.100.68.244:8082/MIS/API/NIC/';
    private $apiUrl = 'https://api.ncvtmis.gov.in/MIS/API/NIC/';
    private $studentDetailApi = 'GetTrainees';
    private $accessToken = null;
    private $body = '';
    private $apiResp = '';
    private $_studentModel;

    public function init($config = [])
    {
        // return $this->generateToken();
    }    

    public function getTrainees($registrationNo)
    {
        try {
            // print_r($this->getApiHeaders());die;
            $client = new Client(['verify' => false]);
            
            $res = $client->request(
                'POST',
                $this->apiUrl . $this->studentDetailApi,
                [
                    'headers' => $this->getApiHeaders(),
                    'json' => $this->_getBody($registrationNo)
                ]
            );
            // echo $res->getStatusCode();
            // echo $res->getHeader('content-type')[0]; die('ssss');

            // return [
            //     'Name' => 'Jasbeer Singh',
            //     'Email' => 'insphere.jasbeer@gmail.com',
            //     'Phone' => '9650960192',
            //     'EnrollmentNo' => '1232142134',
            //     'ReferenceNo' => 'ref123456',
            //     'Category' => 'General',
            // ];
            $this->apiResp = json_decode($res->getBody(), true); 
            $this->logApiData();
            return $this->apiResp;
        } catch (\GuzzleHttp\Exception\ClientException $e) {
            return $e->getResponse()->getBody(true)->getContents();
        } catch (\GuzzleHttp\Exception\ServerException $e) {
            return $e->getResponse()->getBody(true)->getContents();
        } catch (\GuzzleHttp\Exception\BadResponseException $e) {
            return ['status' => 406, 'message' => [$e->getResponse()->getBody(true)->getContents()]];
        } catch (\GuzzleHttp\Exception\ConnectException $e) {
            return ['status' => 504, 'message' => ['some error establishing connection']];
        } catch (\GuzzleHttp\Exception\TooManyRedirectsException $e) {
            return ['status' => 429, 'message' => ['Too many redirects']];
        } catch (\GuzzleHttp\Exception\SeekException $e) {
            return ['status' => 'Seek exception', 'message' => ['']];
        } catch (\GuzzleHttp\Exception\RequestException $e) {
            return ['status' => 400, 'message' => ['not a valid request']];
        } catch (\GuzzleHttp\Exception\InvalidArgumentException $e) {
            return ['status' => 400, 'message' => ['Argument provided not valid']];
        }
    }

    private function logApiData() {
        $logStudentApiModel = new LogStudentApi();
        $logStudentApiModel->type = LogStudentApi::TYPE_STUDENT_ITI;
        $logStudentApiModel->source = LogStudentApi::SOURCE_ITI_API;
        $logStudentApiModel->request = json_encode($this->body);
        $logStudentApiModel->response = json_encode($this->apiResp);
        $logStudentApiModel->save();
    }

    private function getApiHeaders()
    {
        return [
            // 'accept' => 'application/json',
            'Content-Type' => 'application/json',
            'Authorization' => 'Basic TlNFSVQ5Mjg4NzY6d0NJUUF4ZTZnaHhkd2gzdVlnYQ=='
        ];
    }

    private function _getBody($registrationNo)
    {

        if (empty($this->body)) {
            $this->body = [
                'RollNo' => '',
                'AdmissionRequestNumber' => $registrationNo,
                'Date' => ''
            ];
        }

        // $this->body = json_encode($this->body);
        return $this->body;
    }
  
}
