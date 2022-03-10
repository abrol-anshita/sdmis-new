<?php

namespace api\modules\student\controllers;

use common\models\caching\ModelCache;
use components\exceptions\AppException;
use api\modules\v1\models\LoginForm;
use Yii;
use yii\helpers\ArrayHelper;
use common\models\OtpLogs;
use common\models\Student;

class AuthController extends BaseApiController
{

    public function beforeAction($action)
    {        
        $noAuthenticationActions = [
            'login', 'other-login', 'get-media', 'forgot-password', 'verify-otp', 'reset-password'
        ];
        if (in_array($action->id, $noAuthenticationActions)) {
            $this->roleDetails = FALSE;
            $this->basicAuthorization = false;
        }
        return parent::beforeAction($action);
    }

    public function actionLogin()
    {

        if (!Yii::$app->request->isPost) {
            return $this->failedResponse('ERR001', 'Not a valid post request');
        }

        $requestedParams = \Yii::$app->request->post();

        if (!isset($requestedParams['username']) || empty($requestedParams['username'])) {
            return $this->failedResponse('ERR002', 'Not a valid username');
        }

        if (!isset($requestedParams['password']) || empty($requestedParams['password'])) {
            return $this->failedResponse('ERR003', 'Not a valid password');
        }
        // print_r($requestedParams);die;
        $model = new LoginForm;
        $model->username = $requestedParams['username'];
        $model->password = $requestedParams['password'];
        $student = $model->login();

        if (!$student) {
            return $this->failedResponse('ERR004', 'Invalid Credentials');
        }
        if ($student) {
            $stream = \common\models\Stream::getStreamName($student->stream_code);

            $studentAddress = \common\models\StudentAddress::findByStudentId($student->id, ['type' => \common\models\StudentAddress::TYPE_PERMANENT]);
            $address = $studentAddress['house_number'] . ', ' . $studentAddress['street'] . ', ' . $studentAddress['village'];
            $option = ['type' => \common\models\StudentDocument::PHOTO];
            $photo = \common\models\StudentDocument::getStudentPhotoForAttendance($this->model->id, $option);

            return $this->successReponse(
                $this->statusCode,
                [
                    'authToken' => $student->auth_key,
                    'student_id' => $student->id,
                    'name' => $student->name,
                    'address' => $address,
                    'reference_no' => $student->reference_no,
                    'enrollment_no' => $student->enrollment_no,
                    'email' => $student->email,
                    'mobile' => $student->mobile_no,
                    'stream' => $stream,
                    'block' => \common\models\Block::getNameByCode($student->block_code),
                    'course_code' => \common\models\Course::getNameByCode($student->course_code),
                    'application_status' => Student::getApplicationStatusNameById(\yii\helpers\ArrayHelper::toArray($student)),
                    'photo' => $photo
                ],
                'Login successfully'
            );
        }

        return $this->failedResponse('ERR217');
    }

    public function actionOtherLogin()
    {
        if (!Yii::$app->request->isPost) {
            return $this->failedResponse('ERR001');
        }

        $requestedParams = \Yii::$app->request->post();

        if (!isset($requestedParams['enrollment_no']) && empty($requestedParams['reference_no'])) {
            return $this->failedResponse('ERR005');
        }

        if (!isset($requestedParams['date_of_birth'])) {
            return $this->failedResponse('ERR006');
        }

        $model = new LoginForm;
        $model->enrollment_no = isset($requestedParams['enrollment_no']) && !empty($requestedParams['enrollment_no']) ? $requestedParams['enrollment_no'] : '';
        $model->reference_no =  isset($requestedParams['reference_no']) && !empty($requestedParams['reference_no']) ? $requestedParams['reference_no'] : '';
        $model->date_of_birth =  $requestedParams['date_of_birth'];
        $student = $model->otherLogin();

        if (!$student) {
            return $this->failedResponse('ERR004', ['message' => 'Invalid Credentials']);
        }

        if ($student) {
            $stream = \common\models\Stream::getStreamName($student['stream_code']);

            $studentAddress = \common\models\StudentAddress::findByStudentId($student->id, ['type' => \common\models\StudentAddress::TYPE_PERMANENT]);
            $address = $studentAddress['house_number'] . ', ' . $studentAddress['street'] . ', ' . $studentAddress['village'];

            return $this->successReponse(
                $this->statusCode,
                [
                    'authToken' => $student->auth_key,
                    'student_id' => $student->id,
                    'name' => $student->name,
                    'address' => $address,
                    'reference_no' => $student->reference_no,
                    'enrollment_no' => $student->enrollment_no,
                    'email' => $student->email,
                    'mobile' => $student->mobile_no,
                    'stream' => $stream,
                    'block' => $student->block_code,
                    'course_code' => $student->course_code
                ],
                'Login successfully'
            );
        }

        return $this->failedResponse('ERR217');
    }

    public function actionForgotPassword()
    {
        $username = Yii::$app->request->post('username');
        if (!$username) {
            return $this->failedResponse('ERR217', 'Not valid username');
        }
        $student = Student::findOne([
            'is_active' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
            'email' => $username
        ]);

        if (!$student) {
            return $this->failedResponse('ERR217', 'Not valid username');
        }

        $mobile = $student->mobile_no ?? '';
        if (!$mobile) {
            return $this->failedResponse('ERR218', 'Not valid mobile');
        }

        if (!Student::isPasswordResetTokenValid($student->password_reset_token)) {
            $student->generatePasswordResetToken();
            if ($student->save()) {
                $mobileOtpModel = OtpLogs::generateOtp(OtpLogs::MOBILE_OTP, $mobile);
                \Yii::$app->sms->send($mobile, ['otp' => $mobileOtpModel->otp]);
                return $this->successReponse(
                    $this->statusCode,
                    [
                        'password_reset_token' => $student->password_reset_token,
                        'mobile' => $mobile,
                        'otp_id' => $mobileOtpModel->id,
                        'otp' => $mobileOtpModel->otp // to be removed
                    ],
                    'OTP sent successfully'
                );
            } else {
                return $this->failedResponse('ERR219', 'There is some error in sending otp');        
            }
        }
        return $this->failedResponse('ERR220', 'OTP sent already');
        
    }

    public function actionVerifyOtp()
    {
        // print_r(Yii::$app->request->post());die;
        $username = Yii::$app->request->post('username');
        $otp_id = Yii::$app->request->post('otp_id');
        $otp = Yii::$app->request->post('otp');

        $student = Student::findOne([
            'is_active' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
            'email' => $username
        ]);

        if (!$student) {
            return $this->failedResponse('ERR217', 'Not valid username');
        }

        if (!Student::isPasswordResetTokenValid($student->password_reset_token)) {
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
            return $this->successReponse(
                $this->statusCode,
                [
                    'password_reset_token' => $student->password_reset_token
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

        if (!$password_reset_token) {
            return $this->failedResponse('ERR217', 'Not valid username');
        }

        $student = Student::findOne([
            'is_active' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
            'password_reset_token' => $password_reset_token
        ]);

        if (!$student) {
            return $this->failedResponse('ERR217', 'Not valid username');
        }

        if (!Student::isPasswordResetTokenValid($student->password_reset_token)) {
            return $this->failedResponse('ERR221', 'Password reset token expired');
        }
        
        $model = new \frontend\models\ResetPasswordForm($student->password_reset_token);
        $model->password = $password;
        $model->confirm_password = $password;

        if ($model->validate() && $model->resetPassword()) {
            return $this->successReponse(
                $this->statusCode,
                [
                    'message' => 'Password reset successfully'
                ]
            );
        }

        return $this->failedResponse('ERR223', 'There is some while updating password');        
    }
}
