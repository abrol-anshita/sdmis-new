<?php

namespace api\modules\pcp\controllers;

use Yii;
use api\modules\pcp\models\LoginForm;
use common\models\OtpLogs;
use common\models\caching\ModelCache;
use common\models\UserInstallation;
use common\models\StudyCenter;
use common\models\User;
use common\models\LogUserActivity;


class AuthController extends BaseApiController
{

    public function beforeAction($action)
    {
        $noAuthenticationActions = [
            'login', 'other-login', 'get-media',
        ];
        if (in_array($action->id, $noAuthenticationActions)) {
            $this->roleDetails = false;
            $this->basicAuthorization = false;
        }
        return parent::beforeAction($action);
    }

    public function actionLogin()
    {

        if (!Yii::$app->request->isPost) {
            return $this->failedResponse('ERR001');
        }

        $requestedParams = \Yii::$app->request->post();

        if (!isset($requestedParams['username']) || empty($requestedParams['username'])) {
            return $this->failedResponse('ERR002');
        }

        if (!isset($requestedParams['password']) || empty($requestedParams['password'])) {
            return $this->failedResponse('ERR003');
        }
        $model = new LoginForm;
        $model->username = $requestedParams['username'];
        $model->password = $requestedParams['password'];
        $user = $model->login();
        // print_r($user);die;

        if (!$user) {
            return $this->failedResponse('ERR004', ['message' => 'Invalid Credentials']);
        }

        if (!empty($requestedParams['fcm_id'])) {
            // (new UserInstallation())->saveUserInstallation(['userId' => $user->id, 'fcmId' => $requestedParams['fcm_id']]);
        }

        $userConnectionModel = \common\models\UserConnection::findByUserId($user->id);

        if (!$userConnectionModel || !$userConnectionModel['study_center_id']) {
            return $this->failedResponse('ERR004', ['message' => 'Invalid AI user']);
        }

        $studyCenterModel = StudyCenter::findById($userConnectionModel['study_center_id']);
        // print_r($studyCenterModel);die;

        if ($user) {
            $response = [
                'authToken' => $user->auth_key,
                'code' => $studyCenterModel['code'],
                'name' => $studyCenterModel['name'],
                'pincode' => $studyCenterModel['pincode'] ?? null
            ];
            return $this->successReponse(
                $this->statusCode,
                $response,
                'Login successfully'
            );
        }

        return $this->failedResponse('ERR217');
    }

    /**
     * @desciption : app version 
     */
    public function actionVersion()
    {
        if (!Yii::$app->request->isPost) {
            return $this->failedResponse('ERR001', 'Not valid Post request');
        }

        $platform = \Yii::$app->request->post('platform');

        if (!isset($platform) || empty($platform)) {
            return $this->failedResponse('ERR063', 'Platform cannot be empty');
        }

        $data = [
            'is_undermaintenance' => \Yii::$app->params['app.undermaintenance'],
            'message' => \Yii::$app->params['app.message'],
        ];
        if ($platform == '1') {
            $data['android_current_version'] = \Yii::$app->params['android.current.version'];
        } else if ($platform == '2') {
            $data['ios_current_version'] = \Yii::$app->params['ios.current.version'];
        }
        $data['last_sync'] = \Yii::$app->params['last.sync'];
        return $this->successResponse($this->statusCode, $data);
    }

    /**
     * @author Amit Handa <insphere.amit@gmail.com>author
     * @desciption : Login service for user 
     */
    public function actionForgotPassword()
    {
        if (!Yii::$app->request->isPost) {
            return $this->failedResponse('ERR001');
        }

        $requestedParams = \Yii::$app->request->post();

        if (!isset($requestedParams['email']) || !isset($requestedParams['fcm_id'])) {
            return $this->failedResponse('ERR013', 'Mobile or FCM ID blank');
        }

        if (!isset($requestedParams['email']) && empty($requestedParams['mobile'])) {
            return $this->failedResponse('ERR019', 'Mobile is empty');
        }

        if (empty($requestedParams['fcm_id'])) {
            return $this->failedResponse('ERR012', 'FCM ID is emptyS');
        }

        // prevent brute force attack 
        $cachePrams = ['prevent' => $requestedParams['fcm_id'], 'cacheTime' => \common\models\caching\ModelCache::CACHE_FOR_1DAY];
        $count = $this->preventBruteForce($cachePrams);
        if ($count > $this->allowLimit) {
            return $this->failedResponse('ERR219', 'Your account is temporarily locked. Please try again later.');
        }

        if (!filter_var($requestedParams['email'], FILTER_VALIDATE_EMAIL)) {
            return $this->failedResponse('ERR035', 'Invalid mobile');
        }

        $user = NULL;
        $user = User::findByEmail($requestedParams['email'],[
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);
        if ($user !== NULL) {
            // if ($user->is_mobile_verified == Member::IS_NOT_MOBILE_VERIFIED) {
            //     $this->auditTrail(['member_id' => $user->id, 'status' => LogUserActivity::FAILED, 'type' => LogUserActivity::USER_LOGIN]);
            //     return $this->failedResponse('ERR096', 'Mole no not verified');
            // }

            // for login history
            if (LogUserActivity::MAX_ATTEMPTS == $user->failed_attempt && \common\models\OtpLogs::getDate($user->failed_timestamp, LogUserActivity::ACCOUNT_LOCKING_MINUTES) > date("Y-m-d H:i:s")) {
                $this->auditTrail(['user_id' => $user->id, 'status' => LogUserActivity::FAILED, 'type' => LogUserActivity::USER_LOGIN]);
                return $this->failedResponse('ERR061', 'Max login attempts exceeded');
            }

            //Send Message to Member 
            $mobileOtpModel = OtpLogs::generateOtp(OtpLogs::MOBILE_OTP, $user->mobile);
            \Yii::$app->sms->sendOtp($user->mobile, ['otp' => $mobileOtpModel->otp]);
            return $this->successResponse($this->statusCode, [
                'otp' => $mobileOtpModel->otp,
                'otp_id' =>  !empty($mobileOtpModel->id) ? $mobileOtpModel->id : 0,
                'otp_type' => OtpLogs::EMAIL_OTP,
                'message' => Yii::t('app', 'otp.sent', ['mobile' => substr($user->mobile, -4)])
            ]);
        }

        // set cache for brute force attack
        // (new \common\models\caching\ActionCache($cachePrams))->set(($count+1));
        return $this->failedResponse('ERR217');
    }

    /**
     * @author Amit Handa <insphere.amit@gmail.com>
     * @desciption : Verify Otp
     */
    public function actionOtpVerify()
    {
        if (!Yii::$app->request->isPost) {
            return $this->failedResponse('ERR001');
        }

        $requestedParams = \Yii::$app->request->post();

        if (!isset($requestedParams['otp']) || !isset($requestedParams['email']) || !isset($requestedParams['otp_id'])) {
            return $this->failedResponse('ERR013', 'Mobile or OTP Empty or OTP ID Empty');
        }

        // prevent brute force attack 

       $cachePrams = ['prevent' => $requestedParams['mobile'], 'cacheTime' => ModelCache::CACHE_300_SECS];

        $count = $this->preventBruteForce($cachePrams);
        if ($count > $this->allowLimit) {
            return $this->failedResponse('ERR219', 'Your account is temporarily locked. Please try again later.');
        }

        if (empty($requestedParams['email'])) {
            return $this->failedResponse('ERR019', 'Mobile No cannot be empty');
        }

        if (empty($requestedParams['otp'])) {
            return $this->failedResponse('ERR005', 'OTP cannot be empty');
        }

        if (empty($requestedParams['otp_id'])) {
            return $this->failedResponse('ERR032', 'OTP ID cannot be empty');
        }


        $response = [];
        $transaction = \Yii::$app->db->beginTransaction();
        try {

            $logOtpModel = \common\models\OtpLogs::findByOtpIdAndOtp(['id' => $requestedParams['otp_id'], 'otp' => $requestedParams['otp'], 'sentTo' => $requestedParams['mobile'], 'isVerified' => \common\models\OtpLogs::NOT_VERIFIED, 'resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);

            if ($logOtpModel === NULL) {
                // set cache for brute force attack
                (new \common\models\caching\ActionCache($cachePrams))->set(($count + 1));
                return $this->failedResponse('ERR033', 'OTP Error');
            }

            $params = [
                'id' => $requestedParams['otp_id'],
                'otp' => $requestedParams['otp'],
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                'isVerified' => \common\models\OtpLogs::NOT_VERIFIED
            ];

            if (!\common\models\OtpLogs::validateOtp($params)) {
                // set cache for brute force attack
                (new \common\models\caching\ActionCache($cachePrams))->set(($count + 1));
                return $this->failedResponse('ERR006', 'Otp Validation failed');
            }

            $response = [];
            $userModel = User::findByEmail($requestedParams['email'], ['applicationStatus' => User::STATUS_ACTIVE,  'resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
            if ($userModel === NULL) {
                $this->auditTrail(['member_id' => '', 'status' => LogUserActivity::FAILED, 'type' => LogUserActivity::USER_LOGIN]);
                return $this->failedResponse('ERR218', 'Member Details not found');
            }

            /* save fcmId into LogAppInstall */
            //                $appModel = new \common\models\LogAppInstall();
            //                $appModel->saveLogAppInstall($userModel->id, ['fcmId' => $requestedParams['fcm_id']]);

            //Update otp
            // $userModel->is_mobile_verified = User::IS_MOBILE_VERIFIED;
            $userModel->verification_token = \Yii::$app->security->generateRandomString(32);
            $userModel->save(true, ['verification_token', 'is_mobile_verified']);

            $response = [
                'mobile' => $userModel->mobile,
                'name' => $userModel->name,
                'verification_token' => $userModel->verification_token,
            ];

            $this->auditTrail(['user_id' => $userModel->id, 'status' => LogUserActivity::SUCCESS, 'type' => LogUserActivity::USER_LOGIN]);
            $userModel->last_login = time();
            $userModel->save(true, ['last_login']);

            $transaction->commit();
        } catch (\Exception $ex) {
            echo $ex->getMessage();
            $transaction->rollBack();
            return $this->failedResponse('ERR035');
        }

        return $this->successResponse($this->statusCode, $response);
    }

    public function actionResendOtp()
    {
        if (!Yii::$app->request->isPost) {
            return $this->failedResponse('ERR001');
        }

        $requestedParams = \Yii::$app->request->post();

        if (!isset($requestedParams['otp_type']) || !isset($requestedParams['mobile'])) {
            return $this->failedResponse('ERR013', 'Mobile or OTP Empty');
        }

        if (empty($requestedParams['mobile'])) {
            return $this->failedResponse('ERR019', 'Mobile Empty');
        }

        if (empty($requestedParams['otp_type'])) {
            return $this->failedResponse('ERR018', 'OTP Type Empty');
        }

        $response = [];
        $transaction = \Yii::$app->db->beginTransaction();
        try {

            if ($requestedParams['otp_type'] == OtpLogs::LOGIN) {

                $userModel = User::findByEmail($requestedParams['email'], ['status' => User::STATUS_ACTIVE, 'isDeleted' => ModelCache::IS_DELETED_NO, 'resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);

                if ($userModel === NULL) {
                    return $this->failedResponse('ERR217');
                }

                $data = [
                    'email' => isset($userModel->email) ? $userModel->email : '',
                    'mobile' => (int) $requestedParams['mobile'],
                    'name' => isset($userModel->name) ? $userModel->name : 'Candidate',
                    'otpType' => $requestedParams['otp_type'],
                    'userId' => isset($userModel->id) ? $userModel->id : ''
                ];
            } else if ($requestedParams['otp_type'] == OtpLogs::SIGNUP) {
                $data = [
                    'mobile' => (int) $requestedParams['mobile'],
                    'otpType' => $requestedParams['otp_type']
                ];
            }

            //Send Message to Applicant 

            $hook = new \components\communication\Hook($data);
            $hook->process(MstMessageHook::VERIFY_MOBILE);

            $response = [
                'otp' => $hook->_otpLogModel->otp,
                'otp_id' => $hook->_otpLogModel->id,
                'otp_type' => $hook->_otpLogModel->otp_type,
            ];

            $transaction->commit();
        } catch (\Exception $ex) {
            $transaction->rollBack();
            return $this->failedResponse('ERR035', $ex->getMessage());
        }

        return $this->successResponse($this->statusCode, $response);
    }

    /**
     * Logout User
     */
    public function actionLogout()
    {
        $this->model->removeVerificationToken();
        $this->model->save(true, ['verification_token']);
        $this->auditTrail(['member_id' => $this->model->id, 'status' => LogUserActivity::SUCCESS, 'type' => LogUserActivity::USER_LOGOUT]);
        return $this->successResponse($this->statusCode);
    }
}
