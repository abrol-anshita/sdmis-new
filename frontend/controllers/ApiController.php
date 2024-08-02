<?php

namespace frontend\controllers;

use Yii;
use common\models\OtpLogs;
use common\models\caching\ModelCache;
use components\Security;

/**
 * Description of ApiController
 *
 * @author Nitish Mallick
 */
class ApiController extends AppController
{
    public function actionGetStudyCenter()
    {
        $params = [];
        $regionalCode = Yii::$app->request->post('regionalCenterCode');
        if (!empty($regionalCode)) {
            $params['regionalCenterCode'] = $regionalCode;
        }

        $studyCenters = \common\models\StudyCenter::getStudyCenterDropdown($params);
        $template = $this->renderPartial('/common/api/_dropdown.php', ['dropdownArr' => $studyCenters, 'prompt' => 'Select Study Center']);
        return \components\Helper::outputJsonResponse(['success' => 1, 'template' => $template]);
    }

    public function actionGetSubject()
    {
        if (!Yii::$app->request->isAjax) {
            throw new \components\exceptions\AppException('Invalid Request.');
        }
        $params = [];
        $enccourseCode = Yii::$app->request->post('courseCode');
        $courseCode = Security::cryptoAesDecrypt($enccourseCode, Yii::$app->params['hashKey']);
        $subjects = \common\models\Subject::getSubjectDropdown($courseCode, [
            'tradeIsNull' => true,
        ]);
        $template = $this->renderPartial('/registration/partials/_dropdown.php', ['dropdownArr' => $subjects, 'prompt' => 'Select Subject']);
        return \components\Helper::outputJsonResponse(['success' => 1, 'template' => $template]);
    }
    public function actionGetLabSubject()
    {
        if (!Yii::$app->request->isAjax) {
            throw new \components\exceptions\AppException('Invalid Request.');
        }
        $params = [];
        $enccourseCode = Yii::$app->request->post('courseCode');
        $courseCode = Security::cryptoAesDecrypt($enccourseCode, Yii::$app->params['hashKey']);
        $subjects = \common\models\Subject::getSubjectDropdown($courseCode, [
            'tradeIsNull' => true,
            'isSecSrSecOnly'=>TRUE,
            'isPractical'=> 1
        ]);
        $template = $this->renderPartial('/registration/partials/_dropdown.php', ['dropdownArr' => $subjects, 'prompt' => 'Select Subject']);
        return \components\Helper::outputJsonResponse(['success' => 1, 'template' => $template]);
    }
    
    public function actionCropMediaModal($mediaId, $studentGuid)
    {
        if (empty($mediaId) || empty($studentGuid)) {
            throw new \components\exceptions\AppException("Invalid Request.");
        }

        $studentModel = \common\models\Student::findByGuid($studentGuid);
        if (empty($studentModel)) {
            throw new \components\exceptions\AppException("Invalid Request.");
        }

        $studentDocuments = \common\models\StudentDocument::findByStudentId($studentModel['id'], ['mediaId' => $mediaId]);
        if (empty($studentDocuments)) {
            throw new \components\exceptions\AppException("Invalid Request.");
        }

        $mediaModel = \common\models\Media::findById($mediaId);
        if ($mediaModel == null) {
            throw new \components\exceptions\AppException("Oops! You trying to access media doesn't exist or deleted.");
        }

        return $this->renderAjax('/registration/partials/_crop-image-modal.php', ['media' => $mediaModel]);
    }

    public function actionCropMedia()
    {
        $postParams = Yii::$app->request->post();

        if (empty($postParams['mediaId'])) {
            throw new \components\exceptions\AppException("Invalid Request.");
        }

        $mediaModel = \common\models\Media::findById($postParams['mediaId']);
        if ($mediaModel == null) {
            throw new \components\exceptions\AppException("Oops! You trying to access media doesn't exist or deleted.");
        }

        $x = (int) round((float) $postParams['x'], 0, PHP_ROUND_HALF_DOWN);
        $y = (int) round((float) $postParams['y'], 0, PHP_ROUND_HALF_DOWN);
        $width = (int) round((float) $postParams['width'], 0, PHP_ROUND_HALF_UP);
        $height = (int) round((float) $postParams['height'], 0, PHP_ROUND_HALF_UP);
        $rotate = (int) $postParams['rotate'];

        $x = $x < 0 ? 0 : $x;
        $y = $y < 0 ? 0 : $y;

        $cropOptions = [
            'width' => $width,
            'height' => $height,
            'x' => $x,
            'y' => $y,
            'rotate' => $rotate,
        ];

        $newMediaModel = new \common\models\Media;
        $mediaOptions = [
            'croppingOptions' => $cropOptions,
            'oldMediaId' => $mediaModel['id'],
            'downloadPrivateFile' => true,
        ];

        $response = ['success' => 0];
        $mediaIds = $newMediaModel->processRemoteFileAndCreateNewMedia($mediaModel['cdn_path'], $mediaOptions);
        if (isset($mediaIds['orig']) && !empty($mediaIds['orig'])) {
            $response = ['success' => 1, 'image' => Yii::$app->amazons3->getPrivateMediaUrl($mediaIds['cdnPath'])];
        }

        return \components\Helper::outputJsonResponse($response);
    }

    public function actionGetPostOffice($pincode)
    {

        $config = [
            "pincode" => $pincode,
        ];
        Yii::$app->postalPincode->init($config);
        $resp = Yii::$app->postalPincode->getPostOffice();
        if (isset($resp['Status']) && $resp['Status'] != 'Success') {
            throw new \components\exceptions\AppException("Oops! Error occurred while getting post office data: " . $resp['Message']);
        }
        // echo '<pre>';
        // print_r($resp);
        Yii::$app->session->set('postOfficeDetails', $resp['PostOffice']);
        // echo '<pre>'; print_r(Yii::$app->session->get('postOfficeData')); die;
        $template = $this->renderAjax('/api/_post-office-modal.php', ['postOfficeDetails' => $resp['PostOffice']]);
        return \components\Helper::outputJsonResponse(['success' => 1, 'template' => $template]);
    }

    public function actionSendSubjectExpertOtp()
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
                    'mobileOtp' => $sendOtp['mobileOtp'],
                    'message' => 'Otp Send successfully to Email: ' . $postData['email'] . ' and Mobile: ' . $postData['mobile']
        ]);
    }

    private function generateAndSendOtp($params = [])
    {
        //Send OTP in email
        if (!empty($params['email'])) {
            $otpLogModel = OtpLogs::generateOtp(OtpLogs::EMAIL_OTP, $params['email']);
            Yii::$app->email->sendRegistrationOtpEmail($params['email'], $params['name'], $otpLogModel->otp);
        }

        // Send OTP in mobile
        if (!empty($params['mobile'])) {
            $mobileOtpModel = OtpLogs::generateOtp(\common\models\OtpLogs::MOBILE_OTP, $params['mobile']);
            \Yii::$app->sms->send($params['mobile'], ['otp' => $mobileOtpModel->otp]);
        }

        return [
            'status' => 1,
            'emailOtpId' => !empty($otpLogModel->id) ? $otpLogModel->id : 0,
            'mobileOtpId' => !empty($mobileOtpModel->id) ? $mobileOtpModel->id : 0,
            'mobileOtp' => $mobileOtpModel->otp
        ];
    }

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

}
