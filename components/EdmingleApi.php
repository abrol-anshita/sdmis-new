<?php

namespace components;

use GuzzleHttp\Client;
use Yii;

use common\models\caching\ModelCache;
use common\models\StudentEdmingle;
use Exception;

/**
 * Description of DigiLocker
 *
 * @author Jasbeer Singh
 */
class EdmingleApi
{
    private $baseApiUrl = 'https://niosopen-api.edmingle.com/nuSource/api/v1/';
    private $api = 'registration/nios';
    private $loginApi = 'tutor/login';
    private $searchStudentApi = 'student/search';
    private $enrollStudentCourseApi = 'admission/walkin';
    private $apikey = '';
    private $body = '';
    private $edmingleId = 0;
    private $packageId = 0;
    private $_studentModel;

    public function init($config = [])
    {
        $apiUrl = $this->baseApiUrl . $this->loginApi;
        $options = [
            'multipart' => [
                [
                    'name' => 'JSONString',
                    // 'contents' => '{"username":"mr.nbhatia@gmail.com","password":"Admin@2201","persistent_login":true}'
                    'contents' => json_encode([
                        'username' => Yii::$app->params['edmingle']['adminUsername'],
                        'password' => Yii::$app->params['edmingle']['adminPswd'],
                        'persistent_login' => true
                    ])
                ]
            ]
        ];
        $data = $this->callEdmingleApi('POST', $apiUrl, $options);
        if (is_array($data) && isset($data['user']) && is_array($data['user']) && isset($data['user']['apikey'])) {
            $this->apikey = $data['user']['apikey'];
        }
    }

    public function searchStudent($email)
    {
        $apiUrl = $this->baseApiUrl . $this->searchStudentApi;
        $options = [
            'headers' => [
                'apikey' => $this->apikey,
                'ORGID' => Yii::$app->params['edmingle']['organizationId']
            ],
            'query' => [
                'institution_id' => Yii::$app->params['edmingle']['institutionId'],
                'student_email' => $email
            ]
        ];

        $data = $this->callEdmingleApi('GET', $apiUrl, $options);
        if (is_array($data) && isset($data['user_details']) && is_array($data['user_details']) && count($data['user_details']) > 0) {
            return $data['user_details'][0];
        }
        return false;
    }

    public function registerStudent($studentId)
    {
        if ($this->_getRegistrationBody($studentId)) {
            $apiUrl = $this->baseApiUrl . $this->enrollStudentCourseApi;
            $options = [
                'headers' => [
                    'apikey' => $this->apikey,
                    'ORGID' => Yii::$app->params['edmingle']['organizationId']
                ],
                'multipart' => [
                    [
                        'name' => 'JSONString',
                        'contents' => $this->body
                    ]
                ]
            ];
            $data = $this->callEdmingleApi('POST', $apiUrl, $options);
            if (is_array($data) && isset($data['code']) && in_array($data['code'], [200, 12001, 20003])) {
                if (isset($data['user']) && is_array($data['user']) && isset($data['user']['user_id'])) {
                    $this->edmingleId = $data['user']['user_id'];
                }
                $this->_saveResponse();
                return true;
            }
        }
        return false;
    }

    public function callEdmingleApi($method, $apiUrl, $options)
    {
        try {
            $client = new Client();
            $res = $client->request($method, $apiUrl, $options);
            return json_decode($res->getBody(), true);
        } catch (\GuzzleHttp\Exception\ClientException $e) {
            $resp = $e->getResponse()->getBody(true)->getContents();
            return json_decode($resp, true);
        } catch (\GuzzleHttp\Exception\ServerException $e) {
            $resp = $e->getResponse()->getBody(true)->getContents();
            return json_decode($resp, true);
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
        } catch (Exception $e) {
            $resp = ['status' => 400, 'message' => [$e->getMessage()]];
            return $resp;
        }
    }

    public function setEdmingleId($edmingleId)
    {
        $this->edmingleId = $edmingleId;
    }

    private function prepareBody($body)
    {
        // $this->_saveResponse($body);
        return $body;
    }

    private function _saveResponse()
    {
        $studentEdmingleModel = new StudentEdmingle();
        $studentEdmingleModel->student_id = $this->_studentModel->id;
        $studentEdmingleModel->edmingle_id = $this->edmingleId;
        $studentEdmingleModel->package_id = $this->packageId;
        $studentEdmingleModel->save();
    }

    private function getHeaders()
    {
        return [
            'accept' => 'application/json',
            'Content-Type' => 'application/json',
            'ApiKey' => 'OTN4JjZnKUguO3IjdWNbcCJ3SkM='
        ];
    }

    private function _getRegistrationBody($studentId)
    {
        $this->_studentModel = \common\models\Student::findById(
            $studentId,
            ['resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT]
        );

        if (!in_array($this->_studentModel->course_code, [\common\models\Course::SECONDARY, \common\models\Course::SENIOR_SECONDARY])) {
            return;
        }

        if ($this->_studentModel->pay_status != \common\models\Student::PAY_STATUS_PAID) {
            // return;
        }

        if (empty($this->_studentModel->enrollment_no)) {
            return;
        }

        $this->packageId = StudentEdmingle::getPackageIdByCourse($this->_studentModel->course_code);
        // var_dump($this->packageId);
        // die('sss');
        if (empty($this->body)) {
            $this->body =  [
                "package_id" => $this->packageId,
                "institution_id" => Yii::$app->params['edmingle']['institutionId'],
                // "user_id" => $userId,
                "student_name" => $this->_studentModel->name,
                "student_email" => $this->_studentModel->enrollment_no . "@nios.ac.in",
                "dob" => strtotime($this->_studentModel->date_of_birth),
                "student_mobile_number" => $this->_studentModel->mobile_no,
                "student_mobile_number_country_id" => 103,
                // "address" => "asdfsa asdf asfa ",
                // "city" => "Delhi",
                // "state" => 0,
                // "pincode" => "110085",
                "payment_scheme" => 1,
                "payment_mode" => 2,
                "promo_code_text" => "",
                "academic_year" => 5,
                "organization_id" => Yii::$app->params['edmingle']['organizationId'],
                "instalments" => [
                    [
                        "instalment_name" => "Full Fees",
                        "currency_symbol" => "₹",
                        "position" => 1,
                        "part_amount" => 0,
                        "part_date" => time(),
                        "part_formatted_date" => date('d/M/Y'),
                        "discount" => 0,
                        "final_amount" => 0,
                        "old_instalment" => 1,
                        "currency_id" => 49,
                        "enable_gst" => 0,
                        "igst_amount" => 0,
                        "cgst_amount" => 0,
                        "sgst_amount" => 0,
                        "cgst_per" => 0,
                        "sgst_per" => 0,
                        "igst_per" => 0
                    ]
                ],
                "fees_template_id" => 4225,
                "special_fees" => [],
                "class_ids" => [],
                "is_admission" => 1,
                "alt_contact_number" => "",
                "alt_contact_number_country_id" => 103,
                "courses_enrolled" => [],
                "date_of_admission" => time(),
                "gender" => (($this->_studentModel->gender == 'male') ? 1 : (($this->_studentModel->gender == 'female') ? 2 : 0)),
                "ed_background" => "",
                "document_name" => [],
                "place_of_supply" => "",
                "area" => "",
                "inventory_details" => [
                    "items" => []
                ],
                "custom_fields" => [],
                "organization_base_currency" => 49,
                "currency_id" => 49,
                "rate" => "1.00000",
                "adjustment_rate" => "0.00000",
                "num_of_decimals" => 2,
                "parent_contact_country_id" => 103,
                "force_add" => 0
            ];
            if (!empty($this->edmingleId)) {
                $this->body['user_id'] = $this->edmingleId;
            }
        }
        // print_r($this->body);die;
        $this->body = json_encode($this->body);
        return true;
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
