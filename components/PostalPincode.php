<?php

namespace components;

use GuzzleHttp\Client;
use Yii;

/**
 * Description of DigiLocker
 *
 * @author Jasbeer Singh
 */
class PostalPincode extends \yii\base\Component
{
    private $apiUrl = 'https://api.postalpincode.in/';    
    private $api = 'pincode';
    private $pincode = '';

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
        $this->apiUrl = $config['apiUrl'] ?? $this->apiUrl;
        $this->api = $config['api'] ?? $this->api;
        $this->pincode = $config['pincode'] ?? '';
        // keep hard coded now
        // $this->mobile = $config['mobile'] ?? '';
        // $this->email = $config['email'] ?? '';
    }

    public function getPostOffice()
    {
        // echo '<pre>';print_r($this);die;
        // echo '<pre>';print_r($this->_getBody());die;
        try {
            // echo $this->apiUrl . $this->api . '/' . $this->pincode;
            $client = new Client();
            $res = $client->request('GET', $this->apiUrl . $this->api . '/' . $this->pincode
                , [
                    'headers' => $this->getHeaders(),
                //     // 'body' => json_encode($this->_getBody()),
                ]
            );
            // echo $res->getStatusCode();           
            // echo $res->getHeader('content-type')[0];
            
            return $this->prepareBody(json_decode($res->getBody(), true));

        } catch (\GuzzleHttp\Exception\ClientException $e) {
            $resp = $e->getResponse()->getBody(true)->getContents();
            return $this->prepareBody(json_decode($resp, true));
        } catch(\GuzzleHttp\Exception\ServerException $e) {
            $resp = $e->getResponse()->getBody(true)->getContents();
            return $this->prepareBody(json_decode($resp, true));
        } catch(\GuzzleHttp\Exception\BadResponseException $e) {
            $resp = ['Status' => 'Bad response', 'Message' => $e->getResponse()->getBody(true)->getContents()];
            return $resp;
        } catch(\GuzzleHttp\Exception\ConnectException $e) {
            $resp = ['Status' => 'Connection exception', 'Message' => 'some error establishing exception'];
            return $resp;
        } catch(\GuzzleHttp\Exception\TooManyRedirectsException $e) {
            $resp = ['Status' => 'Too many redirects', 'Message' => ''];
            return $resp;
        } catch(\GuzzleHttp\Exception\SeekException $e) {
            $resp = ['Status' => 'Seek exception', 'Message' => ''];
            return $resp;
        } catch(\GuzzleHttp\Exception\RequestException $e) {
            $resp = ['Status' => 'Bad request', 'Message' => 'not a valid request'];
            return $resp;
        } catch(\GuzzleHttp\Exception\InvalidArgumentException $e) {
            $resp = ['Status' => 'Invalid argument exception', 'Message' => 'Argument provided not valid'];
            return $resp;
        }
    }

    private function prepareBody($body) {        
        if (!is_array($body) || !count($body) || !isset($body[0]['Status']) || !isset($body[0]['Message'])) {
            return ['Status' => 'Bad response', 'Message' => 'not a valid response'];
        }
        return $body[0];
    }

    private function getHeaders()
    {
        return [
            'accept' => 'application/json',
            // 'Content-Type' => 'application/json'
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
