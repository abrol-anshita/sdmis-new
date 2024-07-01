<?php

namespace frontend\controllers;

use common\models\base\Student;
use common\models\caching\ModelCache;
use Yii;
use yii\base\InvalidParamException;
use yii\web\BadRequestHttpException;
use components\Security;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

/**
 * Description of AuthController
 *
 * @author Pawan Kumar
 */
class AuthController extends AppController
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return \yii\helpers\ArrayHelper::merge(parent::behaviors(), [
            'access' => [
                'class' => \components\behaviors\AccessControl::className(),
                'only' => ['logout', 'change-password'],
                'rules' => [
                    [
                        'actions' => ['logout', 'change-password'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'common\components\captcha\CaptchaAction',
                'width' => 150,
                'height' => 70,
                //'padding' => 20,
                'fontFile' => Yii::getAlias('@webroot') . '/static/dist/deploy/times-new-roman.ttf',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return mixed
     */
    public function actionIndex()
    {
        return $this->render('index');
    }

    /**
     * Logs in a user.
     *
     * @return mixed
     */
    public function actionLogin()
    {
        $getParams = Yii::$app->request->get();
        if (!Yii::$app->student->isGuest && empty($getParams['otp'])) {
            return $this->goHome();
        }


        $model = new \frontend\models\LoginForm();
        if (!empty($getParams['otp']) && !empty($getParams['email'])) {
            $model->username = $getParams['email'];
            $model->otpToken = $getParams['otp'];
            if ((!\Yii::$app->student->isGuest && Yii::$app->student->identity->email == $model->username) || $model->loginWithOtp()) {
                \common\models\Student::updateAll(['otp_token' => NULL], 'id=:id', [':id' => \Yii::$app->student->id]);
                Yii::$app->session->set('student_logged_in_dashboard_notification', true);
                return $this->redirect(['home/dashboard']);
            }
        }

        if (Yii::$app->request->isPost) {
            $postParams = Yii::$app->request->post();
            
            $postParams['LoginForm']['username'] = Security::cryptoAesDecrypt($postParams['LoginForm']['username'], Yii::$app->params['hashKey']);
            $postParams['LoginForm']['password'] = Security::cryptoAesDecrypt($postParams['LoginForm']['password'], Yii::$app->params['hashKey']);

            // print_r($postParams);die;

            if ($model->load($postParams) && $model->login()) {
                // print_r(Yii::$app->student->identity);
                // die('sdfsf');
                Yii::$app->session->set('student_logged_in_dashboard_notification', true);
                return $this->redirect(['home/dashboard']);
            }
            $this->setErrorMessage(\components\Helper::convertModelErrorsToString($model->getErrors()));
        }

        $model->password = '';
        return $this->render('login', [
            'model' => $model,
        ]);
    }

    /**
     * Logs in a user via reference No or enrollment No.
     *
     * @return mixed
     */
    public function actionOtherLogin()
    {
        if (!Yii::$app->student->isGuest) {
            return $this->goHome();
        }


        $model = new \frontend\models\LoginForm();
        $model->scenario = \frontend\models\LoginForm::SCENARIO_OTHER_LOGIN;


        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if (empty($model->reference_no) && empty($model->enrollment_no)) {
                $this->setErrorMessage('Please select either Reference No or Enrollment No');
                return $this->refresh();
            }
            $result = $model->otherLogin();
            if (!$result) {
                $this->setErrorMessage('Unable to login. Please provide the correct information');
                return $this->refresh();
            }
            return $this->redirect(['home/dashboard']);
        }
        return $this->render('other-login', [
            'model' => $model,
        ]);
    }

    /**
     * Logs out the current user.
     *
     * @return mixed
     */
    public function actionLogout()
    {
        Yii::$app->student->logout();
        return $this->goHome();
    }

    /**
     * Requests password reset.
     *
     * @return mixed
     */
    public function actionRequestPasswordReset()
    {
        $model = new \frontend\models\PasswordResetRequestForm();
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($model->sendEmail()) {
                $this->setSuccessMessage('If you are registered with us, please check your registered email for further instructions.');
            } else {
                Yii::$app->session->setFlash('error', 'Sorry, we are unable to reset password for the provided email address.');
            }
            return $this->redirect('/auth/request-password-reset');
        }

        return $this->render('requestPasswordResetToken', [
            'model' => $model,
        ]);
    }

    /**
     * Resets password.
     *
     * @param string $token
     * @return mixed
     * @throws BadRequestHttpException
     */
    public function actionResetPassword($token)
    {
        try {
            $model = new \frontend\models\ResetPasswordForm($token);
        } catch (InvalidParamException $e) {
            throw new BadRequestHttpException($e->getMessage());
        }
        $postParams = Yii::$app->request->post();
            if (!empty($postParams['ResetPasswordForm']['password'])) {
                //print_r($postParams['ResetStudyCenterPassword']['password']);die;
                $postParams['ResetPasswordForm']['password'] = Security::cryptoAesDecrypt($postParams['ResetPasswordForm']['password'], Yii::$app->params['hashKey']);
                $postParams['ResetPasswordForm']['confirm_password'] = Security::cryptoAesDecrypt($postParams['ResetPasswordForm']['confirm_password'], Yii::$app->params['hashKey']);
            }     
        if ($model->load($postParams) && $model->validate() && $model->resetPassword()) {
            Yii::$app->session->setFlash('success', 'Your Password has been updated successfully.');
            return $this->redirect(['login']);
        }else {
               Yii::$app->session->setFlash('failed', 'System cannot be allowed to use last 3 password again');
            }
       
        return $this->render('resetPassword', [
            'model' => $model,
        ]);
    }

    public function actionChangePassword()
    {
        $model = new \frontend\models\ChangePasswordForm();
        $postParams = Yii::$app->request->post();
            if (!empty($postParams['ChangePasswordForm']['new_password'])) {
                //echo "<pre>";print_r($postParams);die;
                //$postParams['ChangePasswordForm']['current_password'] = Security::cryptoAesDecrypt($postParams['ChangePasswordForm']['current_password'], Yii::$app->params['hashKey']);
                $postParams['ChangePasswordForm']['new_password'] = Security::cryptoAesDecrypt($postParams['ChangePasswordForm']['new_password'], Yii::$app->params['hashKey']);
                $postParams['ChangePasswordForm']['confirm_new_password'] = Security::cryptoAesDecrypt($postParams['ChangePasswordForm']['confirm_new_password'], Yii::$app->params['hashKey']);
            }
        if ($postParams) {
            $model->load($postParams);
            if ($model->validate() && $model->resetPassword()) {
                Yii::$app->session->setFlash('success', 'Your Password has been changed successfully.');
                return $this->redirect(['/home/dashboard']);
            } else {
                $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
            }
        }
        return $this->render('_change-password', [
            'model' => $model,
        ]);
    }

    public function actionTest()
    {
        $path = Yii::getAlias('@frontend') . '/web/4706001176006.jpg';
        $result = Yii::$app->amazonImage->detectFace($path);
        print "<pre>";
        print_r($result);
        die;
    }

    public function actionImpersonate($guid, $studentguid = NULL, $streamCode = NULL)
    {
        if (empty($guid)) {
            throw new \components\exceptions\AppException("Invalid Request.");
        }

        $user = \common\models\User::findByGuid($guid);
        if (empty($user)) {
            throw new \components\exceptions\AppException("Oops! You trying to access user doesn't exists.");
        }

        $token = \common\models\User::setApiAuthToken($user['id']);

        Yii::$app->student->logout();
        if (!empty($studentguid)) {
            $model = \common\models\Student::findByGuid($studentguid, [
                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
            ]);
            if (empty($model)) {
                throw new \components\exceptions\AppException("Invalid Request.");
            }
            Yii::$app->student->login($model, 3600 * 60 * 60);
        }
        
        $userConnectionModel = \common\models\UserConnection::findByUserId($user['id']);
        if (isset($userConnectionModel)  && !empty($userConnectionModel)) {
            if (!empty($userConnectionModel['study_center_id'])) {
                $studyCenterModel = \common\models\StudyCenter::findById($userConnectionModel['study_center_id']);

                if($studyCenterModel['category'] != \common\models\StudyCenter::CATEGORY_OBE){
                    if (empty($streamCode)) {
                        $streamCode = \common\models\Stream::STREAM_1CODE;
                    }
                    $blockCode = \common\models\Block::getActiveBlock($streamCode);
            
                    if (empty($blockCode)) {
                        throw new \components\exceptions\AppException('No Active block found for stream 1');
                    }
                }
                if($studyCenterModel['category'] == \common\models\StudyCenter::CATEGORY_OBE){

                    if (empty($streamCode)) {
                        $streamCode = \common\models\Stream::STREAM_5CODE;
                    }
                    $blockCode = \common\models\Block::getActiveBlock($streamCode);
            
                    if (empty($blockCode)) {
                        throw new \components\exceptions\AppException('No Active block found for stream 1');
                    }

                }

                if ($studyCenterModel['study_center_type'] == \common\models\StudyCenter::TYPE_OOSC) {
                    if ($streamCode == \common\models\Stream::STREAM_5CODE) {
                        $redirectUrl = Yii::$app->params['domain'] . "/modules/obe-registration/verify-password?stream_code=$streamCode&block_code=$blockCode&special_category=" . \common\models\Student::SPECIAL_CATEGORY_OOSC . "&token=$token";
                    } else {
                        $redirectUrl = Yii::$app->params['domain'] . "/registration/verify-password?stream_code=$streamCode&block_code=$blockCode&special_category=" . \common\models\Student::SPECIAL_CATEGORY_OOSC . "&token=$token";
                    }

                    return $this->redirect($redirectUrl);
                } elseif ($studyCenterModel['study_center_type'] == \common\models\StudyCenter::TYPE_IS_CORRECTIONHOME) {
                    if ($streamCode == \common\models\Stream::STREAM_5CODE) {
                        $redirectUrl = Yii::$app->params['domain'] . "/modules/obe-registration/verify-password?stream_code=$streamCode&block_code=$blockCode&special_category=" . \common\models\Student::SPECIAL_CATEGORY_CORRECTION_HOME . "&token=$token";
                    } else {
                        $redirectUrl = Yii::$app->params['domain'] . "/registration/verify-password?stream_code=$streamCode&block_code=$blockCode&special_category=" . \common\models\Student::SPECIAL_CATEGORY_CORRECTION_HOME . "&token=$token";
                    }

                    return $this->redirect($redirectUrl);
                }elseif ($studyCenterModel['study_center_type'] == \common\models\StudyCenter::TYPE_AGNIVEER_ARMY) {
                    $redirectUrl = Yii::$app->params['domain'] . "/registration/index?stream_code=$streamCode&block_code=$blockCode&special_category=" . \common\models\Student::SPECIAL_CATEGORY_AGNIVEER_ID_ARMY . "&token=$token";
                    return $this->redirect($redirectUrl);
                }elseif ($studyCenterModel['study_center_type'] == \common\models\StudyCenter::TYPE_AGNIVEER_AIRFORCE) {
                    $redirectUrl = Yii::$app->params['domain'] . "/registration/index?stream_code=$streamCode&block_code=$blockCode&special_category=" . \common\models\Student::SPECIAL_CATEGORY_AGNIVEER_ID_AIRFORCE . "&token=$token";
                    return $this->redirect($redirectUrl);
                }elseif ($studyCenterModel['study_center_type'] == \common\models\StudyCenter::TYPE_AGNIVEER_NAVY) {
                    $redirectUrl = Yii::$app->params['domain'] . "/registration/index?stream_code=$streamCode&block_code=$blockCode&special_category=" . \common\models\Student::SPECIAL_CATEGORY_AGNIVEER_ID_NAVY . "&token=$token";
                    return $this->redirect($redirectUrl);
                }elseif ($studyCenterModel['study_center_type'] == \common\models\StudyCenter::TYPE_JAIN_SHWETABER) {
                    $redirectUrl = Yii::$app->params['domain'] . "/registration/index?stream_code=$streamCode&block_code=$blockCode&special_category=" . \common\models\Student::SPECIAL_CATEGORY_JAIN_SHWETAMBER . "&token=$token";
                    return $this->redirect($redirectUrl);
                }
                else {

                    if ($studyCenterModel['student_registration_enabled'] != 1) {
                        throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
                    }

                    if($studyCenterModel['category'] == \common\models\StudyCenter::CATEGORY_OBE){
                        $streamCode = \common\models\Stream::STREAM_5CODE;
                        $blockCode = \common\models\Block::getActiveBlock($streamCode);
                        $redirectUrl = Yii::$app->params['domain'] . "/modules/obe-registration/index?stream_code=$streamCode&block_code=$blockCode&token=$token";
                    }
                    else if(($studyCenterModel['study_center_type'] == \common\models\StudyCenter::TYPE_IS_SPQEM) || ($studyCenterModel['study_center_type'] == \common\models\StudyCenter::TYPE_IS_ITI)){
                        $redirectUrl = Yii::$app->params['domain'] . "/registration/select-type?stream_code=$streamCode&block_code=$blockCode&token=$token";
                    }
                    else{
                        $redirectUrl = Yii::$app->params['domain'] . "/registration/index?stream_code=$streamCode&block_code=$blockCode&token=$token";
                    }
                    
                    return $this->redirect($redirectUrl);
                }
            }
        }
    }

    public function actionEdmingleSsoLogin()
    {
        if (Yii::$app->student->isGuest) {
            throw new \components\exceptions\AppException("User is logged out");
        }
        // $studentModel = \common\models\Student::findById(2098607, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
        // print_r($studentModel);die;
        $studentModel = Yii::$app->student->identity;
        if (!$studentModel) {
            throw new \components\exceptions\AppException("Not a valid student ID");
        }
        if (empty($studentModel->enrollment_no)) {
            throw new \components\exceptions\AppException("Not a valid student");
        }
        try {
            $email = $studentModel->enrollment_no . "@nios.ac.in";
            // echo '<pre>'; print_r($studentModel);die;
            $enrolled =  \common\models\StudentEdmingle::find()->where(['student_id' => $studentModel->id, 'package_id' => \common\models\StudentEdmingle::getPackageIdByCourse($studentModel->course_code)])->exists();
            if (!$enrolled) {
                $edmingleApi = new \components\EdmingleApi;
                $edmingleApi->init();
                $existingStudent = $edmingleApi->searchStudent($email);
                // print_r($existingStudent);
                if ($existingStudent && is_array($existingStudent) && isset($existingStudent['student_id'])) {
                    $edmingleApi->setEdmingleId($existingStudent['student_id']);
                }
                // print_r($existingStudentId);die;
                $edmingleApi->registerStudent($studentModel->id);
            }
            
            $name = trim($studentModel->name);
            $parts = explode(" ", $name);
            // print_r($parts);
            $firstname = array_pop($parts);
            $lastname = implode(" ", $parts);
            
            $redirectUrl = Yii::$app->request->get('redirect_url');
            // print_r($_REQUEST);die;
            // echo $redirectUrl;die;
            $signer = Yii::$app->jwt->getSigner('HS256');
            $key = Yii::$app->jwt->getKey();
            $time = time();
            $token = Yii::$app->jwt->getBuilder()
                ->issuedBy(\Yii::$app->params['domain']) // Configures the issuer (iss claim)
                // ->permittedFor(\Yii::$app->params['domain']) // permitted for (aud)
                ->issuedAt($time) // Configures the time that the token was issue (iat claim)
                // ->canOnlyBeUsedAfter($time + 0) // Configures the time that the token can be used (nbf claim)
                ->expiresAt($time + 120) // Configures the expiration time of the token (exp claim)
                ->withClaim('first_name', $firstname)
                ->withClaim('last_name', $lastname)
                ->withClaim('email', $email)
                ->getToken($signer, $key); // Retrieves the generated token
            $strToken = (string) $token;
            // print_r($strToken);die;
            // $key = "3khQDzFdwKiVj4PoMGn16yC2xO7RUNsZ";
            // $payload = [
            //     "iss" => "http://frontend.sdmis.com",
            //     // "aud" => "http://example.com",
            //     "iat" => $time,
            //     "nbf" => $time + 0,
            //     "exp" => $time + 120,
            //     "first_name" => $studentModel->name,
            //     "last_name" => $studentModel->name,
            //     "email" => $studentModel->reference_no . "@nios.ac.in",
            // ];
            // $decoded = JWT::decode($strToken, new Key($key, 'HS256'));
            // echo '<pre>';
            // print_r($decoded); 
            //die;
            // $jwt = JWT::encode($payload, $key, 'HS256');
            // $strToken = (string) $jwt;

            header("Location: https://$redirectUrl?jwt=$strToken");
            exit;
        } catch (\Exception $e) {
            throw new \components\exceptions\AppException($e->getMessage());
        }
    }
}
