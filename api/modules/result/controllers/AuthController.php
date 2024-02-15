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
            'login', 'version', 'forgot-password', 'verify-otp', 'reset-password', 'resend-otp'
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
            return $this->successResponse(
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

        if (!isset($requestedParams['ai_code']) || !isset($requestedParams['fcm_id'])) {
            return $this->failedResponse('ERR013', 'AI code or FCM ID blank');
        }

        if (!isset($requestedParams['ai_code']) && empty($requestedParams['ai_code'])) {
            return $this->failedResponse('ERR019', 'AI Code is empty');
        }

        if (empty($requestedParams['fcm_id'])) {
            return $this->failedResponse('ERR012', 'FCM ID is empty');
        }

        // prevent brute force attack 
        $cachePrams = ['prevent' => $requestedParams['fcm_id'], 'cacheTime' => \common\models\caching\ModelCache::CACHE_FOR_1DAY];
        // $count = $this->preventBruteForce($cachePrams);
        // if ($count > $this->allowLimit) {
        //     return $this->failedResponse('ERR219', 'Your account is temporarily locked. Please try again later.');
        // }

        // if (!preg_match('/^[6-9]\d{9}$/', $requestedParams['mobile'])) {
        //     return $this->failedResponse('ERR035', 'Invalid mobile');
        // }

        $studyCenterModel = StudyCenter::findByCode($requestedParams['ai_code']);
        // print_r($studyCenterModel);die;
        if (!$studyCenterModel) {
            return $this->failedResponse('ERR021', 'AI code is not valid');
        }
        $userConnectionModel = \common\models\UserConnection::findByStudyCenterId($studyCenterModel['id']);

        if (!$userConnectionModel || !$userConnectionModel['user_id']) {
            return $this->failedResponse('ERR022', ['message' => 'Invalid AI user']);
        }

        $user = NULL;
        // $searchtype = User::SEARCH_BY_USERNAME;
        // if (filter_var($requestedParams['username'], FILTER_VALIDATE_EMAIL)) {
        //     $searchtype = User::SEARCH_BY_EMAIL;
        // }
        
        $user = User::findById($userConnectionModel['user_id'], [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if ($user !== NULL && !User::isPasswordResetTokenValid($user->password_reset_token)) {
            $user->generatePasswordResetToken();
            if ($user->save()) {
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
                \Yii::$app->sms->send($user->mobile, ['otp' => $mobileOtpModel->otp]);
                return $this->successResponse($this->statusCode, [
                    'password_reset_token' => $user->password_reset_token,
                    'mobile' => $user->mobile,
                    'otp' => $mobileOtpModel->otp,
                    'otp_id' =>  !empty($mobileOtpModel->id) ? $mobileOtpModel->id : 0,
                    'otp_type' => OtpLogs::MOBILE_OTP,
                    'message' => Yii::t('app', 'otp.sent', ['mobile' => substr($user->mobile, -4)])
                ]);
            } else {
                return $this->failedResponse('ERR219', 'There is some error in sending otp');        
            }
        }

        // set cache for brute force attack
        // (new \common\models\caching\ActionCache($cachePrams))->set(($count+1));
        return $this->failedResponse('ERR217');
    }

    public function actionVerifyOtp()
    {
        // print_r(Yii::$app->request->post());die;
        $password_reset_token = Yii::$app->request->post('password_reset_token');
        $otp_id = Yii::$app->request->post('otp_id');
        $otp = Yii::$app->request->post('otp');

        $user = User::findOne([
            // 'is_active' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
            'password_reset_token' => $password_reset_token
        ]);

        if (!$user) {
            return $this->failedResponse('ERR217', 'Not valid username');
        }

        if (!User::isPasswordResetTokenValid($user->password_reset_token)) {
            return $this->failedResponse('ERR221', 'Password reset token expired');
        }
        
        $params = [
            'id' => $otp_id,
            'otp' => $otp,
            'type' => OtpLogs::MOBILE_OTP,
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
            'isVerified' => OtpLogs::NOT_VERIFIED
        ];
        
        $validateOtp = OtpLogs::validateOtp($params);

        if ($validateOtp) {
            return $this->successResponse(
                $this->statusCode,
                [
                    'password_reset_token' => $user->password_reset_token
                ],
                'OTP verified successfully'
            );
        }

        return $this->failedResponse('ERR222', 'OTP is not valid');     
    }

    public function actionResetPassword()
    {
        $password_reset_token = Yii::$app->request->post('password_reset_token');
        $password = Yii::$app->request->post('password');
        $confirm_password = Yii::$app->request->post('confirm_password');
        // echo $password_reset_token;die;
        if (!$password_reset_token) {
            return $this->failedResponse('ERR217', 'Not valid username');
        }

        $user = User::findOne([
            // 'is_active' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
            'password_reset_token' => $password_reset_token
        ]);

        if (!$user) {
            return $this->failedResponse('ERR217', 'Not valid username');
        }

        if (!User::isPasswordResetTokenValid($user->password_reset_token)) {
            return $this->failedResponse('ERR221', 'Password reset token expired');
        }
        
        $model = new \backend\models\ResetPasswordForm($user->password_reset_token);
        $model->password = $password;
        $model->confirm_password = $confirm_password;
        
        if ($model->validate() && $model->resetPassword()) {
            // echo 'HERESS';die;
            return $this->successResponse(
                $this->statusCode,
                [
                    'message' => 'Password reset successfully'
                ]
            );
        }

        return $this->failedResponse('ERR223', 'There is some while updating password');        
    }

    public function actionResendOtp()
    {
        
        if (!Yii::$app->request->isPost) {
            return $this->failedResponse('ERR001');
        }

        $requestedParams = \Yii::$app->request->post();

        if (!isset($requestedParams['password_reset_token']) || !isset($requestedParams['mobile'])) {
            // return $this->failedResponse('ERR013', 'Mobile or OTP Empty');
        }

        if (empty($requestedParams['mobile'])) {
            // return $this->failedResponse('ERR019', 'Mobile Empty');
        }

        if (empty($requestedParams['password_reset_token'])) {
            return $this->failedResponse('ERR018', 'password_reset_token Empty');
        }

        $user = User::findOne([
            // 'is_active' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
            'password_reset_token' => $requestedParams['password_reset_token']
        ]);
        if (!User::isPasswordResetTokenValid($user->password_reset_token)) {
            return $this->failedResponse('ERR221', 'Password reset token expired');
        }

        $transaction = \Yii::$app->db->beginTransaction();
        try {
            
            $mobileOtpModel = OtpLogs::generateOtp(OtpLogs::MOBILE_OTP, $user->mobile);
             \Yii::$app->sms->send($user->mobile, ['otp' => $mobileOtpModel->otp]);
            $transaction->commit();

            return $this->successResponse($this->statusCode, [
                'password_reset_token' => $user->password_reset_token,
                'otp' => $mobileOtpModel->otp,
                'otp_id' =>  !empty($mobileOtpModel->id) ? $mobileOtpModel->id : 0,
                'otp_type' => OtpLogs::MOBILE_OTP,
                'message' => Yii::t('app', 'otp.sent', ['mobile' => substr($user->mobile, -4)])
            ]);

        } catch (\Exception $ex) {
            $transaction->rollBack();
            return $this->failedResponse('ERR035', $ex->getMessage());
        }
    }

    /**
     * Logout User
     */
    public function actionLogout()
    {
        $this->userModel->removeAuthKey();
        $this->userModel->save(true, ['auth_key']);
        $this->auditTrail(['status' => LogUserActivity::SUCCESS, 'type' => LogUserActivity::USER_LOGOUT]);
        return $this->successResponse($this->statusCode, ['message' => 'User logged out successfully.']);
    }

    protected function auditTrail($params)
    {
        $loginModel = new LogUserActivity();
        $loginModel->type = LogUserActivity::USER_LOGOUT;
        if ($this->userModel) {
            $loginModel->user_id = $this->userModel->id;
        }
        $loginModel->ip_address = \components\Helper::GetUserIp();
        $loginModel->device_type = LogUserActivity::getDeviceType();
        $loginModel->useragent = Yii::$app->mobileDetect->getUserAgent();
        $loginModel->status = $params['status'];
        $loginModel->save();
    }
}
