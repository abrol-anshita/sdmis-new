<?php

namespace ai\controllers;

use Yii;
use yii\bootstrap\ActiveForm;
use common\models\CenterRegistration;
use common\models\OtpLogs;
use common\models\caching\ModelCache;

/**
 * Description of HomeController
 *
 * @author Amit Handa
 */
class RegistrationController extends AdminController
{
    public function behaviors()
    {
        $controllerBehaviors = [
            'ajax' => [
                'class' => \components\filters\AjaxFilter::className(),
                'only' => [
                    'get-state', 'get-district', 'send-otp', 'validate-otp', 're-send-otp'
                ]
            ],
            'access' => [
                'class' => \components\behaviors\AccessControl::className(),
                'only' => ['accreditation-form'],
                'rules' => [
                    [
                        'actions' => ['accreditation-form'],
                        'allow' => true,
                        'roles' => ['?'],
                    ],
                    [
                        'actions' => ['accreditation-form'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];

        return \yii\helpers\ArrayHelper::merge($controllerBehaviors, parent::behaviors());
    }
    
    public function actionIndex()
    {
        return $this->render('index');
    }
    
    public function actionAccreditationForm()
    {
        $model = new \ai\models\form\RegistrationForm;
        
        $model->center_type = CenterRegistration::CENTER_TYPE_STUDY;
        if (Yii::$app->request->isPost) {
            $model->load(Yii::$app->request->post());
            if ($model->validate() && $model->save()) {
                $this->setSuccessMessage('Registration Successfully! Thank you');
                return $this->redirect(['accreditation-form']);
            }
            $this->setErrorMessage(\components\Helper::convertModelErrorsToString($model->getErrors()));
        }
        return $this->render('accreditation-form', [
            'model' => $model
        ]);
    }
    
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
            //$sendOtp = $this->generateAndSendOtp($postData);
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException("While sending email or otp raise error.");
        }

        return \components\Helper::outputJsonResponse([
                    'status' => 1,
                    'modal' => $this->renderAjax('partials/_otp_modal'),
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
}
