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
class BleapApi
{
    private $apiUrl = 'https://bleapforniosapi.azurewebsites.net/api/';
    private $api = 'registration/nios';
    private $apiAuthToken = '';
    private $body = '';
    private $_studentModel;

    public function init($config = [])
    {
        $this->apiUrl = $config['apiUrl'] ?? $this->apiUrl;
        $this->api = $config['api'] ?? $this->api;
        // keep hard coded now
        // $this->mobile = $config['mobile'] ?? '';
        // $this->email = $config['email'] ?? '';
    }

    public function registerStudent($studentId, $transactionId = NULL)
    {
        try {

            $this->_getRegistrationBody($studentId, $transactionId);
            if (!$this->body) {
                $resp = ['status' => 400, 'errors' => ['Argument provided not valid']];
                return $resp;
            }
            $client = new Client();
            $res = $client->request('POST', $this->apiUrl . $this->api
                , [
                    'headers' => $this->getHeaders(),
                    'body' => $this->body,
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

            return $this->prepareBody(json_decode($res->getBody(), true));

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

    private function prepareBody($body)
    {   
        $this->_saveResponse($body);
        return $body;
    }

    private function _saveResponse($body) {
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

    private function getHeaders()
    {
        return [
            'accept' => 'application/json',
            'Content-Type' => 'application/json',
            'ApiKey' => 'OTN4JjZnKUguO3IjdWNbcCJ3SkM='
        ];
    }

    private function _getRegistrationBody($studentId, $transactionId = NULL)
    {
        $this->_studentModel = \common\models\Student::findById($studentId,
        ['resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT]);

        if (!in_array($this->_studentModel->course_code, [\common\models\Course::SECONDARY, \common\models\Course::SENIOR_SECONDARY])) {
            // throw new \components\exceptions\AppException('Invalid course');
            return;
        }

        if ($this->_studentModel->pay_status != \common\models\Student::PAY_STATUS_PAID) {
            // throw new \components\exceptions\AppException('Please pay fee first');
            return;
        }

        if (empty($this->_studentModel->reference_no) && empty($this->_studentModel->enrollment_no)) {
            // throw new \components\exceptions\AppException('Invalid reference no/ enrollment no');
            return;
        }

        $subjectModels = \common\models\StudentSubject::findByStudentId($studentId,
                ['resultCount' => ModelCache::RETURN_ALL]);
        $subjects = [];
        if(!empty($subjectModels)){
            foreach($subjectModels as $key => $val){
                $subjects[] = $val['subject_code'];
            }
        }   
        
        if (empty($this->body)) {
           $this->body = [
               'name' => $this->_studentModel->name,
               'enrollmentNo' => $this->_studentModel->enrollment_no,
               'referenceId' => $this->_studentModel->reference_no,
               'rCCode' => $this->_studentModel->regional_code,
               'grade' => \common\models\Course::getBleapCourseNameByCode($this->_studentModel->course_code),
               'subjects' => $this->_getSubjects($subjects)
            ];
        }

        if ($transactionId) {
            $transactionModel = \common\models\Transaction::findById($transactionId);
            $this->body['paymentDetails'] = [
                'sourceTxnId' => $transactionModel['transaction_id'],            
                'pGTxnId' => $transactionModel['gateway_id'],
                'amount' => $transactionModel['amount'],
                'txnDate' => date('Y-m-d', $transactionModel['created_on']),
            ];
        }   
        
        $this->body = json_encode($this->body);
        return $this->body;
    }

    private function _getSubjects($subArr) {
        // $subArr = json_decode($subjects, true);
        $respArr = [];
        if (is_array($subArr)) {
            foreach($subArr as $subjectCode) {
                $respArr[] = ['name' => $subjectCode];
            }
        }
        return $respArr;
    }
}
