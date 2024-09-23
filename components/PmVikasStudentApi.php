<?php

namespace components;

use GuzzleHttp\Client;
use Yii;

use common\models\caching\ModelCache;
use common\models\LogStudentApi;

class PmVikasStudentApi
{ 
    private $apiUrl = 'https://api.url';// temp change when endpoint available 
    private $studentDataApi = 'GetStudent'; // temp change when endpoint available 
    private $accessToken = null;
    private $body = '';
    private $apiResp = ''; // decoded response 
    private $_studentModel;

    private $requestOptions = [];

    public function init($config = [])
    {
        $this->accessToken = (Yii::$app->params['pm.vikas.auth.key']) ? Yii::$app->params['pm.vikas.auth.key'] : 'TlNFSVQ5Mjg4NzY6d0NJUUF4ZTZnaHhkd2gzdVlnYQ==';
    }

    public function getStudents($options = [])
    {
        try {
            $this->requestOptions = \yii\helpers\ArrayHelper::merge([
                'headers' => $this->getApiHeaders(),
            ],$options);

            $client = new Client(['verify' => false]);
            
            $res = $client->request(
                'POST',
                $this->apiUrl . $this->studentDataApi,
                $this->requestOptions
            );

            $this->apiResp = $this->decodeResponse($res);
            if($this->logApiData()){

            }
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

    /**
     * Do any parsing/decoding of the response here  
     */
    private function decodeResponse($res)
    {
        $response = json_decode($res->getBody(), true); 
        return $response;
    }

    private function logApiData() {
        $logStudentApiModel = new LogStudentApi();
        $logStudentApiModel->type = LogStudentApi::TYPE_PM_VIKAS;
        $logStudentApiModel->source = LogStudentApi::SOURCE_PM_VIKAS_STUDENT_API;
        $logStudentApiModel->request = json_encode($this->body);
        $logStudentApiModel->response = json_encode($this->apiResp);
        return $logStudentApiModel->save() ? true : false;
    }

    private function getApiHeaders()
    {
        return [
            'Content-Type' => 'application/json',
            'Authorization' => 'Basic ' . trim($this->accessToken)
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
