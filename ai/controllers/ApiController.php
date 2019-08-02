<?php

namespace ai\controllers;

use common\models\CenterRegistration;
use common\models\OtpLogs;
use common\models\caching\ModelCache;

use Yii;

/**
 * Description of ApiController
 *
 * @author Amit Handa
 */
class ApiController extends AppController
{

    public function actionGetState()
    {
        if (Yii::$app->request->isAjax) {
            $postData = Yii::$app->request->post();
            if (empty($postData['country'])) {
                throw new \components\exceptions\AppException('Invalid Args supplied !!');
            }
            $params = [
                'countryCode' => $postData['country']
            ];
            if (!empty($postData['showStudyCenter']) && $postData['showStudyCenter'] == 1) {
                $params ['isStudyCenterState'] = 1;
            }

            $states = \common\models\location\State::getStateDropdown($params);
            $str = '';
            if (!empty($states)) {
                $str .= "<option value=''>Select State/UT</option>";
                foreach ($states as $key => $state) {
                    $str .= "<option value='" . $key . "'>" . $state . "</option>";
                }
            }
            else {
                $str .= "<option value=''>Select State/UT</option>";
            }

            return $str;
        }
    }

    public function actionGetDistrict()
    {
        if (Yii::$app->request->isAjax) {
            $state = Yii::$app->request->post()['state'];
            if (empty($state)) {
                throw new \components\exceptions\AppException('state not found');
            }
            $params = [
                'stateCode' => $state
            ];
            $districts = \common\models\location\District::getDistrictDropdown($params);
            $str = '';
            if (!empty($districts)) {
                $str .= "<option value=''>Select District</option>";
                foreach ($districts as $key => $district) {
                    $str .= "<option value='" . $key . "'>" . $district . "</option>";
                }
            }
            else {
                $str .= "<option value=''>Select District</option>";
            }
        }
        return $str;
    }
    
    public function actionCheckStudentData()
    {
        if (Yii::$app->request->isAjax) {
            $postData = Yii::$app->request->post();
            if (empty($postData['email']) || empty($postData['mobile'])) {
                throw new \components\exceptions\AppException('Invalid Args !!');
            }
            $aiRecord = CenterRegistration::findByUsername($postData['email']);
            $mobileCount = CenterRegistration::findByMobileNo($postData['mobile'], [
                        'countOnly' => 1,
                        'resultCount' => 'all'
            ]);
            $data = [];
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            if (!empty($aiRecord)) {
                $data = [
                    'existEmail' => 1,
                    'mobileCount' => $mobileCount
                ];
                return $data;
            }
            return $data = [
                'existEmail' => 0,
                'mobileCount' => $mobileCount
            ];
        }
    }
    
    /**
     * send otp
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionSendOtp()
    {
        $postData = Yii::$app->request->post();

        if (empty($postData['mobile'])) {
            throw new \components\exceptions\AppException('Oops! Mobile number can not be empty.');
        }

        if (empty($postData['email'])) {
            throw new \components\exceptions\AppException('Oops! Email can not be empty.');
        }

        try {
            $sendOtp = $this->generateAndSendOtp($postData);
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException("While sending email or otp raise error.");
        }

        return \components\Helper::outputJsonResponse([
                    'status' => 1,
                    'modal' => $this->renderAjax('_otp_modal'),
                    'emailOtpId' => $sendOtp['emailOtpId'],
                    'mobileOtpId' => $sendOtp['mobileOtpId'],
                    'message' => 'Otp Send successfully to Email: ' . $postData['email'] . ' and Mobile: ' . $postData['mobile']
        ]);
    }
    
    /**
     * generate and send otp
     * @param type $params
     * @return type
     */
    private function generateAndSendOtp($params = [])
    {
        //Send OTP in email
        if (!empty($params['email'])) {
            $otpLogModel = OtpLogs::generateOtp(OtpLogs::EMAIL_OTP, $params['email']);
            Yii::$app->email->sendRegistrationOtpEmail($params['email'], 'Candidate', $otpLogModel->otp);
        }

        // Send OTP in mobile
        if (!empty($params['mobile'])) {
            $mobileOtpModel = OtpLogs::generateOtp(OtpLogs::MOBILE_OTP, $params['mobile']);
            \Yii::$app->sms->send($params['mobile'], ['otp' => $mobileOtpModel->otp]);
        }

        return [
            'status' => 1,
            'emailOtpId' => !empty($otpLogModel->id) ? $otpLogModel->id : 0,
            'mobileOtpId' => !empty($mobileOtpModel->id) ? $mobileOtpModel->id : 0
        ];
    }

    /**
     * validate-otp
     * @return int
     * @throws \components\exceptions\AppException
     */
    public function actionValidateOtp()
    {
        if (Yii::$app->request->isAjax) {
            $postData = Yii::$app->request->post();
            if (empty($postData)) {
                throw new \components\exceptions\AppException('Invalid Args supplied !!');
            }

            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            $data = [];
            if (!empty($postData['emailOtp'])) {
                $params = [
                    'id' => $postData['emailOtpId'],
                    'otp' => $postData['emailOtp'],
                    'type' => \common\models\OtpLogs::EMAIL_OTP,
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                    'isVerified' => \common\models\OtpLogs::NOT_VERIFIED
                ];
                $validateOtp = \common\models\OtpLogs::validateOtp($params);
                if ($validateOtp) {
                    $data['emailValidated'] = 1;
                }
                else {
                    $data['emailValidated'] = 0;
                }
            }

            if (!empty($postData['mobileOtp'])) {
                $params = [
                    'id' => $postData['mobileOtpId'],
                    'otp' => $postData['mobileOtp'],
                    'type' => \common\models\OtpLogs::MOBILE_OTP,
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                    'isVerified' => \common\models\OtpLogs::NOT_VERIFIED
                ];
                $validateOtp = \common\models\OtpLogs::validateOtp($params);
                if ($validateOtp) {
                    $data['mobileValidated'] = 1;
                }
                else {
                    $data['mobileValidated'] = 0;
                }
            }

            return $data;
        }
    }
    
    /**
     * resend-otp
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionReSendOtp()
    {
        if (Yii::$app->request->isAjax) {
            $postData = Yii::$app->request->post();
            if (empty($postData)) {
                throw new \components\exceptions\AppException('Invalid Args supplied !!');
            }

            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            $sendOtp = $this->generateAndSendOtp($postData);
            if ($sendOtp['status'] == 1) {
                return [
                    'status' => 1,
                    'emailOtpId' => $sendOtp['emailOtpId'],
                    'mobileOtpId' => $sendOtp['mobileOtpId'],
                    'message' => 'Otp Send successfully !!'
                ];
            }

            return [
                'status' => 0,
                'message' => 'Oops!! can\'t sent OTP right now. Please try after sometimes'
            ];
        }
    }
    
    /**
     * ai basic detail save
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionAddAiCenter()
    {
        if (Yii::$app->request->isAjax) {
            $postData = Yii::$app->request->post();
            if (empty($postData)) {
                throw new \components\exceptions\AppException('Invalid Args !!');
            }
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            $result = CenterRegistration::registerCenter($postData);
            if ($result == 0) {
                return [
                    'status' => $result,
                    'message' => 'Something Went wrong while saving the data'
                ];
            }
            if ($result == 1) {
                return [
                    'status' => $result,
                    'message' => 'This email is already registered. Please register by using a different email address'
                ];
            }
            if ($result == 2) {
                $this->setSuccessMessage('Login details sent to your registered email. Add others details now');
                return [
                    'status' => $result,
                    'message' => ''
                ];
            }

            if ($result == 3) {
                return [
                    'status' => $result,
                    'message' => 'AI Unique check failed. There is already a record exists with same Country, State, District.'
                ];
            }
        }
    }
    
    public function actionCenterRegistrationSaveDocument()
    {
        $postParams = Yii::$app->request->post();
        if (empty($postParams['mediaId']) || empty($postParams['centerRegistrationGuid']) || empty($postParams['type'])) {
            throw new \components\exceptions\AppException("Invalid request.");
        }

        $centerRegistration = CenterRegistration::findByGuid($postParams['centerRegistrationGuid']);
        if (empty($centerRegistration)) {
            throw new \components\exceptions\AppException("Oops! You are trying to access this applicant doesn't exist or deleted.");
        }

        $media = \common\models\Media::findById($postParams['mediaId']);
        if (empty($media)) {
            throw new \components\exceptions\AppException("Oops! You are trying to delete this document doesn't exist.");
        }
           
        $refDocument = '';
        $extraParams = [];
        $extraParams['type'] = $postParams['type'];
        
        try {
           $centerRegistrationDocument = new \common\models\CenterRegistrationDocument;
           $centerRegistrationDocument->saveDocument($centerRegistration['id'], $media['id'], $extraParams);
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException("Server raise error : " . $ex->getMessage());
        }
        
        return \yii\helpers\Json::encode([
            'success' => 1,
            'media' => $media,
            'docType' => \common\models\CenterRegistrationDocument::getDropdownTypeName($centerRegistrationDocument->type),
            'centerRegistrationDocumentId' => $centerRegistrationDocument->id
        ]);
    }
    
    /**
     * delete center-registration-document
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionDeleteDocument()
    {
        $postParams = Yii::$app->request->post();
        if (empty($postParams['id']) || empty($postParams['centerRegistrationGuid'])) {
            throw new \components\exceptions\AppException("Invalid request.");
        }

        $centerRegistration = CenterRegistration::findByGuid($postParams['centerRegistrationGuid']);
        if (empty($centerRegistration)) {
            throw new \components\exceptions\AppException("Oops! You are trying to access this applicant doesn't exist or deleted.");
        }

        $centerRegistrationDocument = \common\models\CenterRegistrationDocument::findById($postParams['id'],[
            'centerRegistrationId' =>$centerRegistration['id'],
            'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
        ]);
 
        if (empty($centerRegistrationDocument)) {
            throw new \components\exceptions\AppException("Oops! You are trying to access this document doesn't exist.");
        }

        try {
            $centerRegistrationDocument->delete();
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException("Server raise error : " . $ex->getMessage());
        }

        return \yii\helpers\Json::encode(['success' => 1]);
    }
    
    /**
     * get geo location
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionGetGeoLocation()
    {
        $postParams = Yii::$app->request->post();
        if (empty($postParams['pincode'])) {
            throw new \components\exceptions\AppException("Pincde required.");
        }
        
        $url = "https://maps.googleapis.com/maps/api/geocode/json?address=".urlencode($postParams['pincode'])."&key=".Yii::$app->params['google.api.key'];
        $details = file_get_contents($url);
        $result = \yii\helpers\Json::decode($details, true);
        
        if(!empty($result['error_message']))
        {
            throw new \components\exceptions\AppException($result['error_message']);
        }

        $lat = $result['results'][0]['geometry']['location']['lat'];
        $lng = $result['results'][0]['geometry']['location']['lng'];

        return \yii\helpers\Json::encode(['success' => 1, 'lat' => $lat, 'lng' => $lng]);
    }

}
