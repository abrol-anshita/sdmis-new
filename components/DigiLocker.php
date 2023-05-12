<?php

namespace components;

use GuzzleHttp\Client;
use Yii;

/**
 * Description of DigiLocker
 *
 * @author Jasbeer Singh
 */
class DigiLocker extends \yii\base\Component
{
    private $apiUrl = 'https://apisetu.gov.in/certificate/v3/';
    private $cliendId = 'in.ac.nios';
    private $apikey = '6dce771acc80e843e7c3ae377e0da0';
    private $api = 'sscer';
    private $board = 'cbse';
    private $alloweApi = ['sscer', 'hscer'];
    private $txnId = '';
    private $format = 'xml';
    private $consentId = '';
    private $year = '';
    private $rollno = '';
    private $FullName = '';
    private $body = '';
    private $idType;
    private $idNumber;
    private $mobile = '9650960192';
    private $email = 'insphere.jasbeer@gmail.com';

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
        $this->txnId = $config['txnId'] ?? \components\Helper::GUIDv4();
        $this->consentId = $config['consentId'] ?? \components\Helper::GUIDv4();
        $this->apiUrl = $config['apiUrl'] ?? $this->apiUrl;
        $this->cliendId = $config['cliendId'] ?? $this->cliendId;
        $this->apikey = $config['apikey'] ?? $this->apikey;
        $this->board = $config['board'] ?? $this->board;
        $this->api = $config['api'] ?? $this->api;
        $this->format = $config['format'] ?? $this->format;
        $this->year = $config['year'] ?? '';
        $this->rollno = $config['rollno'] ?? '';
        $this->FullName = $config['FullName'] ?? '';
        $this->idType = $config['idType'] ?? '';
        $this->idNumber = $config['idNumber'] ?? '';
        // keep hard coded now
        // $this->mobile = $config['mobile'] ?? '';
        // $this->email = $config['email'] ?? '';
    }

    public function getDigiLockerData()
    {
        // echo '<pre>';print_r($this);die;
        // echo '<pre>';print_r($this->_getBody());die;
        try {
            $client = new Client();
            $res = $client->request('POST', 'https://apisetu.gov.in/certificate/v3/' . $this->board . '/' . $this->api
                , [
                    'headers' => $this->getHeaders(),
                    'body' => json_encode($this->_getBody()),
                ]
            );
            // echo $res->getStatusCode();
            $body =  $res->getBody();
            return $this->prepareBody($body);
        } catch (\GuzzleHttp\Exception\ClientException $e) {
            $resp = $e->getResponse()->getBody(true)->getContents();
            return json_decode($resp, true);
        } catch(\GuzzleHttp\Exception\ServerException $e) {
            $resp = $e->getResponse()->getBody(true)->getContents();
            return json_decode($resp, true);
        } catch(\GuzzleHttp\Exception\BadResponseException $e) {
            $resp = ['error' => 'Bad response', 'errorDescription' => $e->getResponse()->getBody(true)->getContents()];
            return $resp;
        } catch(\GuzzleHttp\Exception\ConnectException $e) {
            $resp = ['error' => 'Connection exception', 'errorDescription' => 'some error establishing exception'];
            return $resp;
        } catch(\GuzzleHttp\Exception\TooManyRedirectsException $e) {
            $resp = ['error' => 'Too many redirects', 'errorDescription' => ''];
            return $resp;
        } catch(\GuzzleHttp\Exception\SeekException $e) {
            $resp = ['error' => 'Seek exception', 'errorDescription' => ''];
            return $resp;
        } catch(\GuzzleHttp\Exception\RequestException $e) {
            $resp = ['error' => 'Bad request', 'errorDescription' => 'not a valid request'];
            return $resp;
        } catch(\GuzzleHttp\Exception\InvalidArgumentException $e) {
            $resp = ['error' => 'Invalid argument exception', 'errorDescription' => 'Argument provided not valid'];
            return $resp;
        }
    }

    private function prepareBody($body) {        
        if ($this->format == 'xml') {
            // $data = ['person' => [], ['performance']];
            $xmlObj = simplexml_load_string($body);
            if (!is_object($xmlObj)) {
                return false;
            }
            $json = json_encode($xmlObj);
            return json_decode($json, TRUE);
            // foreach($xmlObj->IssuedTo->Person->attributes() as $key=>$valObject) {
            //     $data[$key] = (string) $valObject;
            // }
            // $data['Photo'] = '';
            // if (isset($xmlObj->IssuedTo->Person->Photo)) {
            //     foreach($xmlObj->IssuedTo->Person->Photo->attributes() as $pk => $pv) {
            //         // $data['Photo'][$pk] = (string) $pv;
            //     }
            //     $data['Photo'] = (string) $xmlObj->IssuedTo->Person->Photo;
            // }            
            // return $data;
        }
        return $body;
    }

    private function getHeaders()
    {
        return [
            'accept' => 'application/xml',
            'Content-Type' => 'application/json',
            'X-APISETU-CLIENTID' => $this->cliendId,
            'X-APISETU-APIKEY' => $this->apikey,
        ];
    }

    private function _getBody()
    {
        if (empty($this->body)) {
            $this->_setBody();
        }
        return $this->body;
    }
    private function _setBody()
    {
        $this->body = [
            "txnId" => $this->txnId,
            "format" => $this->format,
            "certificateParameters" => $this->getCertificateParameters(),
            "consentArtifact" => $this->getConsentArtifact(),
        ];
    }
    private function getCertificateParameters()
    {
        return [
            "year" => $this->year,
            "rollno" => $this->rollno,
            "FullName" => $this->FullName,
        ];
    }
    private function getConsentArtifact()
    {
        return [
            "consent" => $this->getConsent(),
            "signature" => $this->getSignature(),
        ];
    }

    private function getConsent()
    {
        return [
            "consentId" => $this->consentId,
            "timestamp" => \components\Helper::getUTCTimestampFormat(time()),
            "dataConsumer" => [
                "id" => "string",
            ],
            "dataProvider" => [
                "id" => "string",
            ],
            "purpose" => [
                "description" => "Data Verification using DigiLocker",
            ],
            "user" => $this->getConsentUser(),
            "data" => [
                "id" => "string",
            ],
            "permission" => $this->getConsentPermission(),
        ];
    }
    private function getConsentUser()
    {
        return [
            "idType" => $this->idType,
            "idNumber" => $this->idNumber,
            "mobile" => $this->mobile,
            "email" => $this->email,
        ];
    }
    private function getConsentPermission()
    {
        return [
            "access" => "string",
            "dateRange" => [
                "from" => \components\Helper::getUTCTimestampFormat(time()),
                "to" => \components\Helper::getUTCTimestampFormat(time()),
            ],
            "frequency" => [
                "unit" => "",
                "value" => 0,
                "repeats" => 0,
            ],
        ];
    }
    private function getSignature()
    {
        return ["signature" => "string"];
    }
}
