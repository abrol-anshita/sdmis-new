<?php

namespace components;

use common\models\ApiLog;
use common\models\caching\ModelCache;
use result\models\LogPlaResultApi;
use GuzzleHttp\Client;
use Yii;

/**
 * Description of AbcApi
 *
 * @author Jasbeer Singh
 */
class UllasApi extends \yii\base\Component
{
    // private $apiUrl = 'https://ts.sdms.nic.in/nadmin/api/v1/nios/learners/';
    // private $apiUrl = 'https://ts.sdms.nic.in/nilpapi/api/v1/nios/ack'; // dev
    private $apiUrl = 'https://ullas.education.gov.in/nilpapi/api/v1/nios/ack'; // live
    // private $XAuthorizationToken = '911dba590f7996acc66532e1908fabd6719f09a2e259317924980ca43c7d3edc';
    // private $XAuthorizationToken = 'DUfE6AMx5R17igB_OFwxteW6ZRV-yYwN'; // dev
    private $XAuthorizationToken = 'MOW1fHHRwyEi-RRRB88FYtxZw_6Swex6';
    private $allowedApi = ['discrepancyRecords' => 'discrepancy-records'];
    public $error = '';
    public $studentModel;
    
    private static $instance = null;

    public static function getInstance()
    {
        if (!self::$instance instanceof self) {
            self::$instance = new self;
        }
        return self::$instance;
    }

    public function init($config = [])
    {
        // $this->getToken();
    }

    private function callApi($method, $apiUrl, $headers, $body) 
    {
        $resp = '';
        try {
            $client = new Client();
            $res = null;
            if ($method == 'POST') {
                $options = array_merge(['headers' => $headers], $body);
                // echo '<pre>'; print_r($options);die;
                $res = $client->request('POST', $apiUrl, $options);
            } else {
                $res = $client->request('GET', $apiUrl, [
                        'headers' => $headers
                    ]
                );
            }
            
            // echo $res->getStatusCode();
            $respBody =  $res->getBody()->getContents();

            // var_dump(($respBody));
            $resp = $this->prepareBody($respBody);
        } catch (\GuzzleHttp\Exception\ClientException $e) {
            $resp = $e->getResponse()->getBody(true)->getContents();
            $resp = json_decode($resp, true);
        } catch(\GuzzleHttp\Exception\ServerException $e) {
            $resp = $e->getResponse()->getBody(true)->getContents();
            $resp = json_decode($resp, true);
        } catch(\GuzzleHttp\Exception\BadResponseException $e) {
            $resp = ['error' => 'Bad response', 'errorDescription' => $e->getResponse()->getBody(true)->getContents()];
        } catch(\GuzzleHttp\Exception\ConnectException $e) {
            $resp = ['error' => 'Connection exception', 'errorDescription' => 'some error establishing exception'];
        } catch(\GuzzleHttp\Exception\TooManyRedirectsException $e) {
            $resp = ['error' => 'Too many redirects', 'errorDescription' => ''];
        } catch(\GuzzleHttp\Exception\SeekException $e) {
            $resp = ['error' => 'Seek exception', 'errorDescription' => ''];
        } catch(\GuzzleHttp\Exception\RequestException $e) {
            $resp = ['error' => 'Bad request', 'errorDescription' => 'not a valid request'];
        } catch(\GuzzleHttp\Exception\InvalidArgumentException $e) {
            $resp = ['error' => 'Invalid argument exception', 'errorDescription' => 'Argument provided not valid'];
        }

        $newApiLog = new ApiLog();
        // if ($this->studentModel->id)
        //     $newApiLog->student_id = $this->studentModel->id;
        $newApiLog->type = ApiLog::TYPE_ULLAS;
        $newApiLog->endpoint = $apiUrl;
        $newApiLog->request = (is_array($body) ? json_encode($body) : $body);
        $newApiLog->response = json_encode($resp);
        if (!$newApiLog->save()) {
            // print_r($newApiLog->errors);
        }

        return $resp;
    }

    private function prepareBody($body) {        
        if (!$body) {
            return ['status' => false, 'error' => 'No Response Data', 'errorDescription' => ''];
        }
        $resp = json_decode($body, TRUE);
        if (!is_array($resp)) {
            return ['status' => false, 'error' => 'Invalid Reponse Data', 'errorDescription' => '', 'data' => $body];
        }
        return $resp;
    }

    public function acknowledgeRecords($params)
    {
        // echo '<pre>'; print_r($params);die;
        // $apiUrl = $this->apiUrl . $this->allowedApi['discrepancyRecords'];
        $apiUrl = $this->apiUrl;
        $headers = [
            // 'Content-Type' => 'application/json',
            'X-Authorization-Token' => $this->XAuthorizationToken
        ];
        
        $options = [
            'json' => $params
        ];
        
        $resp = $this->callApi('POST', $apiUrl, $headers, $options);
        // print_r($resp);
        if (is_array($resp)) {
            if (isset($resp['data']) && is_array($resp['data']) && count($resp['data']) > 0) {
                $invalidRecords = @$resp['data']['invalidRecords'] ?? [];
                $notFound = @$resp['data']['notFound'] ?? [];
                $updated = @$resp['data']['updated'] ?? [];
                $saveErrors = @$resp['data']['saveErrors'] ?? [];
                $approvedNicResultIds = [];
                foreach($updated as $row) {
                    if (isset($row['nic_result_id'])) {
                        if (isset($row['nios_status']) && $row['nios_status'] == LogPlaResultApi::STATUS_APPROVED) {
                            $approvedNicResultIds[] = $row['nic_result_id'];
                        } else {
                            $logPlaResultApiLog = LogPlaResultApi::findByNicResultId($row['nic_result_id'], [
                                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                                'orderBy' => ['id' => SORT_DESC]
                            ]);
                            // print_r($logPlaResultApiLog); die;
            
                            if (empty($logPlaResultApiLog)) {
                                $logPlaResultApiLog = new LogPlaResultApi();
                                $logPlaResultApiLog->nic_result_id = $row['nic_result_id'];
                            }
            
                            $logPlaResultApiLog->status = @$row['nios_status'];
                            $logPlaResultApiLog->is_processed = LogPlaResultApi::IS_PROCESSED;
                            // $logPlaResultApiLog->mhtno = @$row['mhtno'];
                            $logPlaResultApiLog->discrepancy_details = @$row['discrepancy_details'];
                            // $logPlaResultApiLog->nic_api_error = (string) @$row['errorMessage'];
                            $logPlaResultApiLog->save(true, ['mhtno', 'status', 'discrepancy_details', 'nic_api_error', 'is_processed']);
                        }
                    }
                }
                if (count($approvedNicResultIds) > 0) 
                {
                    LogPlaResultApi::updateAll(['is_processed' => LogPlaResultApi::IS_PROCESSED, 'status' => LogPlaResultApi::STATUS_APPROVED], ['in', 'nic_result_id', $approvedNicResultIds]);
                }
                foreach($saveErrors as $row) {
                    if (isset($row['record']) && isset($row['error'])) {
                        $logPlaResultApiLog = LogPlaResultApi::findByNicResultId($row['record']['nic_result_id'], [
                            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                            'orderBy' => ['id' => SORT_DESC]
                        ]);
        
                        if (empty($logPlaResultApiLog)) {
                            $logPlaResultApiLog = new LogPlaResultApi();
                            $logPlaResultApiLog->nic_result_id = $row['record']['nic_result_id'];
                        }
        
                        $logPlaResultApiLog->discrepancy_details = @$row['record']['discrepancy_details'];
                        $logPlaResultApiLog->nic_api_error =  json_encode(@$row['error']);
                        $logPlaResultApiLog->is_processed = LogPlaResultApi::IS_PROCESSED_FAILED;
                        $logPlaResultApiLog->save(true, ['discrepancy_details', 'nic_api_error', 'is_processed']);
                    }
                }

                foreach($invalidRecords as $row) {
                    if (isset($row['nic_result_id'])) {
                        $logPlaResultApiLog = LogPlaResultApi::findByNicResultId($row['nic_result_id'], [
                            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                            'orderBy' => ['id' => SORT_DESC]
                        ]);
        
                        if (empty($logPlaResultApiLog)) {
                            $logPlaResultApiLog = new LogPlaResultApi();
                            $logPlaResultApiLog->nic_result_id = $row['nic_result_id'];
                        }
        
                        $logPlaResultApiLog->discrepancy_details = @$row['discrepancy_details'];
                        $logPlaResultApiLog->nic_api_error =  @$row['error'];
                        $logPlaResultApiLog->is_processed = LogPlaResultApi::IS_PROCESSED_FAILED;
                        $logPlaResultApiLog->save(true, ['discrepancy_details', 'nic_api_error', 'is_processed']);
                    }
                }

                foreach($notFound as $row) {
                    if (isset($row['nic_result_id'])) {
                        $logPlaResultApiLog = LogPlaResultApi::findByNicResultId($row['nic_result_id'], [
                            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                            'orderBy' => ['id' => SORT_DESC]
                        ]);
        
                        if (empty($logPlaResultApiLog)) {
                            $logPlaResultApiLog = new LogPlaResultApi();
                            $logPlaResultApiLog->nic_result_id = $row['nic_result_id'];
                        }
        
                        $logPlaResultApiLog->discrepancy_details = @$row['discrepancy_details'];
                        $logPlaResultApiLog->nic_api_error =  'Record Not Found';
                        $logPlaResultApiLog->is_processed = LogPlaResultApi::IS_PROCESSED_FAILED;
                        $logPlaResultApiLog->save(true, ['discrepancy_details', 'nic_api_error', 'is_processed']);
                    }
                }

                return true;
            } elseif (isset($resp['message'])) {
                $this->error = $resp['message'];
            } elseif (isset($resp['status']) && !is_numeric($resp['status'])) {
                $this->error = $resp['status'];
            } elseif (isset($resp['error']) && !is_numeric($resp['error'])) {
                $this->error = $resp['error'];
            }
            
        } 
        return false;
    }
    
}
