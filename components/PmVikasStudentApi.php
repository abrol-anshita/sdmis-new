<?php

namespace components;

use GuzzleHttp\Client;
use Yii;

use common\models\caching\ModelCache;
use common\models\LogStudentApi;
use common\models\LogStudyCenterApi;

class PmVikasStudentApi
{ 
    private $apiUrl = 'https://api.url';// temp change when endpoint available 
    private $studentDataApi = 'GetCandidates'; // temp change when endpoint available 
    private $studyCenterDataApi = 'GetTrainingPartner'; // temp change when endpoint available 
    private $accessToken = null;
    private $body = '';
    private $apiResp = ''; // decoded response 
    private $_studentModel;

    private $studentRequestOptions = [];
    private $studyCenterRequestOptions = [];
    private $isPost = false;

    public function init($config = [])
    {
        $this->accessToken = (Yii::$app->params['pm.vikas.auth.key']) ? Yii::$app->params['pm.vikas.auth.key'] : 'TlNFSVQ5Mjg4NzY6d0NJUUF4ZTZnaHhkd2gzdVlnYQ==';
    }

    public function getStudents($options = [])
    {
        try {
            $this->studentRequestOptions = \yii\helpers\ArrayHelper::merge([
                'headers' => $this->getDefaultApiHeaders(),
            ],$options);

            $client = new Client(['verify' => false]);
            
            $res = $client->request(
                'POST',
                $this->apiUrl . $this->studentDataApi,
                $this->studentRequestOptions
            );

            $this->apiResp = $this->decodeResponse($res);
            if($this->logApiData('LogStudentApi', LogStudentApi::SOURCE_PM_VIKAS_STUDENT_API)){
                // process after save if any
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

    // public function addStudentsData($postData)
    // {
    //     try {
    //         $this->apiResp = $postData;
    //         if($this->logApiData('LogStudentApi', LogStudentApi::SOURCE_PM_VIKAS_STUDENT_API)){
    //             // saving data to the Log Student Profile table for processing later
    //             \common\models\LogStudentProfile::savePmVikasData( $postData );
    //         }
    //         return true;
    //     } catch (\Exception $e) {
    //         return ['status' => 500, 'message' => [$e->getMessage()]];
    //     }
    // }

    public function getStudyCenters($options = [])
    {
        try {
            $this->studyCenterRequestOptions = \yii\helpers\ArrayHelper::merge([
                'headers' => $this->getDefaultApiHeaders(),
            ],$options);

            $client = new Client(['verify' => false]);
            
            $res = $client->request(
                'POST',
                $this->apiUrl . $this->studyCenterDataApi,
                $this->studyCenterRequestOptions
            );

            $this->apiResp = $this->decodeResponse($res,'studyCenter');
            if($this->logApiData('LogStudyCenterApi',LogStudyCenterApi::SOURCE_PM_VIKAS_STUDY_CENTER_API)){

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
    private function decodeResponse($res, $api = 'student')
    {
        if($api  == 'student'){
            // any particular decoding when called from student api
        } else if($api  == 'studyCenter'){
            // any particular decoding when called from study center api
        }
        $response = json_decode($res->getBody(), true); 
        return $response;
    }

    private function logApiData($class = 'LogStudentApi', $source) {
        $model = new $class();
        if($class == 'LogStudentApi'){
            $model->type = LogStudentApi::TYPE_PM_VIKAS;
        }
        $model->source = $source;
        $model->request = json_encode($this->body);
        $model->response = json_encode($this->apiResp);

        return $model->save() ? true : false;
    }

    private function getDefaultApiHeaders()
    {
        return [
            'Content-Type' => 'application/json',
            'Authorization' => 'Basic ' . trim($this->accessToken)
        ];
    }
  
}
