<?php

namespace components;

use GuzzleHttp\Client;
use Yii;

use common\models\caching\ModelCache;

/**
 * Description of DigiLocker
 *
 * @author Jasbeer Singh
 */
class TejasviniApi
{
    private $apiUrl = 'https://uattejaswini.jharkhand.gov.in/';
    private $authTokenApi = 'oauth/token';
    private $studentListApi = 'api/v1/nios/allApplication';
    private $studentResponseApi = 'api/v1/nios/responseResult';
    private $accessToken = null;
    private $body = '';
    private $_studentModel;

    public function init($config = [])
    {
        return $this->generateToken();
    }

    public function generateToken()
    {
        try {

            $this->_getTokenBody();
            if (!$this->body) {
                $resp = ['status' => 400, 'errors' => ['Argument provided not valid']];
                return $resp;
            }
            $client = new Client(['verify' => false]);
            $res = $client->request(
                'POST',
                $this->apiUrl . $this->authTokenApi,
                [
                    'headers' => $this->getTokenHeaders(),
                    // 'body' => $this->body,
                    // 'body' => "grant_type=password&username=niosadmin&password=Tej%401234"
                    'form_params' => $this->body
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
            $resp = json_decode($res->getBody(), true);
            if (is_array($resp) && isset($resp['access_token'])) {
                $this->accessToken = $resp;
                return ['status' => 200, 'message' => $resp];
            }

            return ['status' => 500, 'message' => 'Response invalid'];
        } catch (\GuzzleHttp\Exception\ClientException $e) {
            $resp = $e->getResponse()->getBody(true)->getContents();
            return $this->prepareBody(json_decode($resp, true));
        } catch (\GuzzleHttp\Exception\ServerException $e) {
            $resp = $e->getResponse()->getBody(true)->getContents();
            return $this->prepareBody(json_decode($resp, true));
        } catch (\GuzzleHttp\Exception\BadResponseException $e) {
            $resp = ['status' => 406, 'message' => [$e->getResponse()->getBody(true)->getContents()]];
            return $resp;
        } catch (\GuzzleHttp\Exception\ConnectException $e) {
            $resp = ['status' => 504, 'message' => ['some error establishing connection']];
            return $resp;
        } catch (\GuzzleHttp\Exception\TooManyRedirectsException $e) {
            $resp = ['status' => 429, 'message' => ['Too many redirects']];
            return $resp;
        } catch (\GuzzleHttp\Exception\SeekException $e) {
            $resp = ['status' => 'Seek exception', 'message' => ['']];
            return $resp;
        } catch (\GuzzleHttp\Exception\RequestException $e) {
            $resp = ['status' => 400, 'message' => ['not a valid request']];
            return $resp;
        } catch (\GuzzleHttp\Exception\InvalidArgumentException $e) {
            $resp = ['status' => 400, 'message' => ['Argument provided not valid']];
            return $resp;
        }
    }

    public function getAllStudentData()
    {
        try {
            // print_r($this->getApiHeaders());die;
            $client = new Client(['verify' => false]);
            $res = $client->request(
                'GET',
                $this->apiUrl . $this->studentListApi,
                [
                    'headers' => $this->getApiHeaders()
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
            return json_decode($res->getBody(), true);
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

    public function postStudentData($jsonDataArr = [])
    {
        try {

            if (count($jsonDataArr) == 0) {
                return 'Empty data';
            }
            $client = new Client(['verify' => false]);
            $res = $client->request(
                'PUT',
                $this->apiUrl . $this->studentResponseApi,
                [
                    'headers' => [
                        'Content-Type' => 'application/json',
                    ],
                    // 'body' => $this->body,
                    // 'body' => "grant_type=password&username=niosadmin&password=Tej%401234"
                    'json' => $jsonDataArr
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
            return $res->getBody()->getContents();
        } catch (\GuzzleHttp\Exception\ClientException $e) {
            return $e->getResponse()->getBody(true)->getContents();
        } catch (\GuzzleHttp\Exception\ServerException $e) {
            return $e->getResponse()->getBody(true)->getContents();
        } catch (\GuzzleHttp\Exception\BadResponseException $e) {
            return $e->getResponse()->getBody(true)->getContents();
        } catch (\GuzzleHttp\Exception\ConnectException $e) {
            return 'some error establishing connection';
        } catch (\GuzzleHttp\Exception\TooManyRedirectsException $e) {
            return 'Too many redirects';
        } catch (\GuzzleHttp\Exception\SeekException $e) {
            return 'Seek exception : ' . $e->getMessage();
        } catch (\GuzzleHttp\Exception\RequestException $e) {
            return 'not a valid request' . $e->getMessage();
        } catch (\GuzzleHttp\Exception\InvalidArgumentException $e) {
            return 'Argument provided not valid' . $e->getMessage();
        }
    }

    private function prepareBody($body)
    {
        // $this->_saveResponse($body);
        return $body;
    }

    private function _saveResponse($body)
    {
        $bleapStudentLogModel = new \common\models\BleapStudentLog();
        $bleapStudentLogModel->student_id = $this->_studentModel->id;
        $bleapStudentLogModel->type = \common\models\BleapStudentLog::TYPE_PUSH;
        $bleapStudentLogModel->source = \common\models\BleapStudentLog::SOURCE_BLEAP;
        $bleapStudentLogModel->request = json_encode($this->body);
        $bleapStudentLogModel->response = json_encode($body);
        $bleapStudentLogModel->save();

        if (is_array($body) && isset($body['data']) && !empty($body['data'])) {
            $this->_studentModel->bleap_email = $body['data'];
        }
        $this->_studentModel->save(true, ['bleap_email']);
    }

    private function getApiHeaders()
    {
        return [
            // 'accept' => 'application/json',
            'Authorization' => ucfirst($this->accessToken['token_type']) . ' ' . $this->accessToken['access_token']
        ];
    }

    private function getTokenHeaders()
    {
        return [
            // 'accept' => 'application/json',
            'Content-Type' => 'application/x-www-form-urlencoded',
            'Authorization' => 'Basic Y2xpZW50aWQ6Y2xpZW50c2VjcmV0'
        ];
    }

    private function _getTokenBody()
    {

        if (empty($this->body)) {
            $this->body = [
                'grant_type' => 'password',
                'username' => 'niosadmin',
                'password' => 'Tej@1234'
            ];
        }

        // $this->body = json_encode($this->body);
        return $this->body;
    }

    private function _getSubjects($subArr)
    {
        // $subArr = json_decode($subjects, true);
        $respArr = [];
        if (is_array($subArr)) {
            foreach ($subArr as $subjectCode) {
                $respArr[] = ['name' => $subjectCode];
            }
        }
        return $respArr;
    }
}
