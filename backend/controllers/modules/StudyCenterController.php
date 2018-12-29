<?php

namespace backend\controllers\modules;

use Yii;
use backend\controllers\common\StudentController;
use common\models\caching\ModelCache;
use common\models\OtpLogs;
use common\models\StudyCenter;

/**
 * Description of StudyCenterController
 *
 * @author Amit Handa
 */
class StudyCenterController extends StudentController
{
    
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasStudyCenterRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
        if ($userConnectionModel == NULL || empty($userConnectionModel['study_center_id'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $this->studyCenterId = $userConnectionModel['study_center_id'];
        return parent::beforeAction($action);
    }
    
    public function actionApproved()
    {
        $this->approved = TRUE;
        return parent::actionIndex();
    }
    
    /**
     * Dispatch Study Material
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionStudyMaterialDispatch()
    {
        $studyCenterModel = StudyCenter::findById($this->studyCenterId);
        if ((!isset($studyCenterModel['is_nodal']) || empty($studyCenterModel['is_nodal']))) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }
        
        $this->isNodal = $studyCenterModel['is_nodal'];
        return parent::actionIndex();
    }
    
    public function actionStudyCenterList()
    {
        try {
            
            $studyCenterModel = StudyCenter::findById($this->studyCenterId);
            if ((!isset($studyCenterModel['is_nodal']) || empty($studyCenterModel['is_nodal']))) {
                throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
            }
            
            $model = new \common\models\search\StudyCenterSearch;
            $model->id = $this->studyCenterId;
            $model->nodal_center_code = $studyCenterModel['nodal_center_code'];
            $dataProvider = $model->search(\Yii::$app->request->queryParams);
           
            return $this->render('study-center', [
                        'searchModel' => $model,
                        'dataProvider' => $dataProvider
            ]);
        }
        catch (\Exception $ex) { 
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
    
    /**
     * student count for pcp screen
     * @return type
     */
    public function actionPcpScheduleStudentCount()
    {
        $studyCenterModel = StudyCenter::findById($this->studyCenterId);
        
        $params = [
            'payStatus' => \common\models\Student::PAY_STATUS_PAID,
            'isNotNullRefNumber' => TRUE,
            'notExistingLearner' => TRUE,
            'academicYearCode' => \common\models\AcademicYear::ACADEMIC_YEAR_2018,
            'regionalCode' => $studyCenterModel['regional_center_code'],
            'streamCode' => \common\models\Stream::STREAM_1CODE,
            'blockCode' => [\common\models\Block::BLOCK_1CODE,\common\models\Block::BLOCK_2CODE],
            'studyCenterCode' => $studyCenterModel['code'],
        ];
        $totalStudents = \common\models\Student::getStudentsCountForPcp($params);
        
        return $this->render('pcp-student-count', [
            'totalStudents' => $totalStudents
        ]);
    }
    
    /**
     * Edit profile
     * @return type
     */
    public function actionEditProfile() {
        
        $userConnection = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
        
        if ($userConnection !== NULL) {
            $params['resultFormat'] = ModelCache::RETURN_TYPE_OBJECT;
            $model = StudyCenter::findById($userConnection['study_center_id'], $params);
        }

        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();

            if ($model->load($postData) && $model->save(false)) {
                $this->setSuccessMessage('Study center saved successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['modules/study-center/approved']));
            }
            
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        
        return $this->render('edit-profile', ['model' => $model]);
    }
    
    public function actionCheckStudyCenterData() {
        if (Yii::$app->request->isAjax) {
            $postData = Yii::$app->request->post();
            if (empty($postData['email']) || empty($postData['mobile'])) {
                throw new \components\exceptions\AppException('Invalid Args !!');
            }
            $email = \common\models\StudyCenter::findByEmail($postData['email'], ['isEmailVerified' => true]);
            $mobile = \common\models\StudyCenter::findByMobileNo($postData['mobile'], ['isMobileVerified' => true]);
            
            $data = [];
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return [
                'existEmail' => (!empty($email)) ? 1 :0,
                'existMobile' => (!empty($mobile)) ? 1 : 0
            ];
            
            
        }
    }
    
    public function actionSendOtp()
    {
        $postData = Yii::$app->request->post();
        if (empty($postData['name'])) {
            throw new \components\exceptions\AppException('Oops! Name can not be empty.');
        }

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
                    'modal' => $this->renderAjax('partials/_otp_modal'),
                    'emailOtpId' => $sendOtp['emailOtpId'],
                    'mobileOtpId' => $sendOtp['mobileOtpId'],
                    'message' => 'Otp Send successfully to Email: ' . $postData['email'] . ' and Mobile: ' . $postData['mobile']
        ]);
    }
    
    private function generateAndSendOtp($params = [])
    {
        //Send OTP in email
        $otpLogModel = OtpLogs::generateOtp(OtpLogs::EMAIL_OTP, $params['email']);
        Yii::$app->email->sendRegistrationOtpEmail($params['email'], $params['name'], $otpLogModel->otp);

        // Send OTP in mobile
        $mobileOtpModel = OtpLogs::generateOtp(\common\models\OtpLogs::MOBILE_OTP, $params['mobile']);
        $smsModel = new \components\Sms();
        $smsModel->type = \components\Sms::API_SMSBUSINESS;
        $smsModel->send($params['mobile'], $smsModel->__otpTemplate($mobileOtpModel->otp));

        return [
            'emailOtpId' => !empty($otpLogModel->id) ? $otpLogModel->id : 0,
            'mobileOtpId' => !empty($mobileOtpModel->id) ? $mobileOtpModel->id : 0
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
                } else {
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
    
    /**
     * batch summary
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionBatch()
    {
        try {
            $model = new \common\models\search\PcpBatchSearch;
            $dataProvider = $model->search(\Yii::$app->request->queryParams);
           
            return $this->render('batch', [
                'searchModel' => $model,
                'dataProvider' => $dataProvider
            ]);
        }
        catch (\Exception $ex) { 
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
    
    /**
     * Calendar
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionCalendar()
    {
        try {
            $model = new \common\models\search\PcpCalendarSearch;
            $dataProvider = $model->search(\Yii::$app->request->queryParams);
           
            return $this->render('calandar', [
                'searchModel' => $model,
                'dataProvider' => $dataProvider
            ]);
        }
        catch (\Exception $ex) { 
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
}
