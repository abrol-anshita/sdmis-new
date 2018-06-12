<?php

namespace frontend\controllers;

use Yii;
use frontend\models\RegistrationForm;
use common\models\caching\ModelCache;

/**
 * Description of RegistrationController
 *
 * @author Pawan Kumar
 */
class RegistrationController extends AppController {

    public function actionHome() {
        if (Yii::$app->request->post()) {
            $data = Yii::$app->request->post();
            if (!empty($data['stream'])) {
                Yii::$app->session->set('stream_code', $data['stream']);
            }
            if (!empty($data['block'])) {
                Yii::$app->session->set('block_code', $data['block']);
            }
            return $this->redirect(['index']);
        }
        return $this->render('home');
    }

    public function actionIndex() {
        if (!empty(Yii::$app->student->identity->guid)) {
            throw new \components\exceptions\AppException('You are not allowed to perform this action');
        }
        if (empty(Yii::$app->session->get('stream_code'))) {
            return $this->redirect(['home']);
        }
        $states = \common\models\location\State::getStateDropdown();

        $courses = \common\models\Course::getCoursesList();
        $model = new \frontend\models\RegistrationForm;
        if (!empty(Yii::$app->session->get('course_code')) || !empty(Yii::$app->session->get('state_code'))) {
            $model->loadStateData();
        }
        $model->stream_code = Yii::$app->session->get('stream_code');
        $model->block_code = Yii::$app->session->get('block_code');
        $model->scenario = RegistrationForm::SCENARIO_FIRST_STEP;
        if (Yii::$app->request->isPost) {
            $model->load(Yii::$app->request->post());
            if ($model->validate()) {
                if (Yii::$app->session->get('stream_code') != 3) {
                    $model->existing_learner = 0;
                    $model->enrolment_no = '';
                }
                Yii::$app->session->set('state_code', $model->state_code);
                Yii::$app->session->set('identity_type', $model->identity_type);
                Yii::$app->session->set('identity_no', $model->identity_no);
                Yii::$app->session->set('course_code', $model->course_code);
                Yii::$app->session->set('existing_learner', $model->existing_learner);
                Yii::$app->session->set('enrolment_no', $model->enrolment_no);
                Yii::$app->session->set('filled_state', 1);
                return $this->redirect(['basic-detail']);
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        return $this->render('index', ['model' => $model, 'states' => $states]);
    }

    public function actionBasicDetail() {
        if (empty(Yii::$app->session->get('stream_code'))) {
            return $this->redirect(['home']);
        }
        if (empty(Yii::$app->session->get('course_code')) || empty(Yii::$app->session->get('state_code'))) {
            return $this->redirect(['index']);
        }
        $model = new \frontend\models\RegistrationForm;
        if (!empty(Yii::$app->student->identity->guid)) {
            $model->loadBasicDetails();
        } else {
            $model->permanent_state = Yii::$app->session->get('state_code');
            $model->stream_code = Yii::$app->session->get('stream_code');
            $model->block_code = Yii::$app->session->get('block_code');
            $model->state_code = Yii::$app->session->get('state_code');
            $model->identity_type = Yii::$app->session->get('identity_type');
            $model->identity_no = Yii::$app->session->get('identity_no');
            $model->course_code = Yii::$app->session->get('course_code');
            $model->existing_learner = Yii::$app->session->get('existing_learner');
            $model->enrolment_no = Yii::$app->session->get('enrolment_no');
        }
        $model->scenario = RegistrationForm::SCENARIO_SECOND_STEP;
        if (Yii::$app->request->isPost) {
            $model->load(Yii::$app->request->post());
            if ($model->validate()) {
                $model->postBasicDetails();
                Yii::$app->session->set('filled_basic', 1);
                return $this->redirect(['optional-detail']);
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        return $this->render('_basic-detail', ['model' => $model, 'courseCode' => Yii::$app->session->get('course_code')]);
    }

    public function actionOptionalDetail() {
        if (empty(Yii::$app->student->identity->guid)) {
            return $this->redirect(['/auth/login']);
        }
        $StudentGuid = Yii::$app->student->identity->guid;
        if (empty($StudentGuid)) {
            return $this->redirect(['/auth/login']);
        }
        $model = new \frontend\models\RegistrationForm;
        if (!empty($StudentGuid)) {
            $model->loadOptionalDetail($StudentGuid);
        }
        $model->scenario = RegistrationForm::SCENARIO_THIRD_STEP;
        if (Yii::$app->request->isPost) {
            $model->load(Yii::$app->request->post());
            if ($model->validate()) {
                $model->postOptionalDetail();
                Yii::$app->session->set('filled_optional', 1);
                return $this->redirect(['subject']);
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }

        return $this->render('_optional-detail', ['model' => $model]);
    }

    public function actionSubject() {
        if (empty(Yii::$app->student->identity->guid)) {
            return $this->redirect(['/auth/login']);
        }
        $StudentGuid = Yii::$app->student->identity->guid;
        if (empty($StudentGuid)) {
            return $this->redirect(['optional-detail']);
        }
        $model = new \frontend\models\RegistrationForm;
        if (!empty($StudentGuid)) {
            $model->loadSubjectDetail($StudentGuid);
        }
        $StudentDetail = RegistrationForm::getStudentDetail($StudentGuid);
        $model->scenario = RegistrationForm::SCENARIO_FOURTH_STEP;
        if (Yii::$app->request->isPost) {
            $model->load(Yii::$app->request->post());
            if ($model->validate() && $model->validateSubject()) {
                $model->postSubjectDetail();
                Yii::$app->session->set('filled_subject', 1);
                return $this->redirect(['exam-center']);
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        return $this->render('_subject', ['model' => $model, 'StudentDetail' => $StudentDetail]);
    }

    public function actionExamCenter() {
        if (empty(Yii::$app->student->identity->guid)) {
            return $this->redirect(['/auth/login']);
        }
        $StudentGuid = Yii::$app->student->identity->guid;
        if (empty($StudentGuid)) {
            return $this->redirect(['basic-detail']);
        }
        $model = new \frontend\models\RegistrationForm;
        if (!empty($StudentGuid)) {
            $model->loadOptionalDetail($StudentGuid);
        }
        $model->scenario = RegistrationForm::SCENARIO_THIRD_STEP;
        return $this->render('_exam-center');
    }

    public function actionReview() {
        if (empty(Yii::$app->student->identity->guid)) {
            return $this->redirect(['/auth/login']);
        }
        return $this->render('_review');
    }

    public function actionStudyCenter() {
        if (empty(Yii::$app->student->identity->guid)) {
            return $this->redirect(['/auth/login']);
        }
        return $this->render('_study-center');
    }

    public function actionGetDistrict() {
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
            } else {
                $str .= "<option value=''>Select District</option>";
            }
        }
        return $str;
    }

    public function actionSendOtp() {
        if (Yii::$app->request->isAjax) {
            $postData = Yii::$app->request->post();
            if (empty($postData['name']) || empty($postData['mobile']) || empty($postData['email'])) {
                throw new \components\exceptions\AppException('Invalid Args supplied !!');
            }

            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            $sendOtp = $this->generateAndSendOtp($postData);
            if ($sendOtp['status'] == 1) {
                return [
                    'status' => 1,
                    'modal' => $this->renderAjax('partials/_otp_modal'),
                    'emailOtpId' => $sendOtp['emailOtpId'],
                    'mobileOtpId' => $sendOtp['mobileOtpId'],
                    'message' => 'Otp Send successfully to Email: ' . $postData['email'] . ' and Mobile: ' . $postData['mobile']
                ];
            }

            return [
                'status' => 0,
                'message' => 'Oops!! can\'t sent OTP right now. Please try after sometimes'
            ];
        }
    }

    private function generateAndSendOtp($params = []) {
        if (array_key_exists('email', $params) && !empty($params['email'])) {
            $emailOtpId = \common\models\OtpLogs::generateOtp(\common\models\OtpLogs::EMAIL_OTP);
            //send email
        }
        if (array_key_exists('mobile', $params) && !empty($params['mobile'])) {
            $mobileOtpId = \common\models\OtpLogs::generateOtp(\common\models\OtpLogs::MOBILE_OTP);
            //send sms
        }



        //Send email
        //Send SMS

        return [
            'status' => 1,
            'emailOtpId' => !empty($emailOtpId) ? $emailOtpId : 0,
            'mobileOtpId' => !empty($mobileOtpId) ? $mobileOtpId : 0
        ];
    }

    public function actionValidateOtp() {
        if (Yii::$app->request->isAjax) {
            $postData = Yii::$app->request->post();
            if (empty($postData)) {
                throw new \components\exceptions\AppException('Invalid Args supplied !!');
            }

            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            $data = [];
            if (!empty($postData['emailOtp']) && !empty($postData['emailOtpId'])) {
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
                } else {
                    $data['emailValidated'] = 0;
                }
            }

            if (!empty($postData['mobileOtp']) && !empty($postData['mobileOtpId'])) {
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
                } else {
                    $data['mobileValidated'] = 0;
                }
            }

            return $data;
        }
    }

    public function actionReSendOtp() {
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

    public function actionGetBoardDetail() {
        if (Yii::$app->request->isAjax) {
            $postData = Yii::$app->request->post();
            if (empty($postData['board'])) {
                throw new \components\exceptions\AppException('Invalid Args supplied !!');
            }

            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            $boardDetail = \common\models\Board::findByCode($postData['board']);
            if (!empty($boardDetail)) {
                return [
                    'status' => 1,
                    'boardDetail' => $boardDetail
                ];
            }

            return [
                'status' => 0
            ];
        }
    }

}
