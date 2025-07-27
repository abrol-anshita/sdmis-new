<?php

namespace backend\controllers;

use Yii;
use backend\models\LoginForm;
use common\models\caching\ModelCache;
use common\models\Student;
use components\Security;
use common\models\User;
use common\models\Regional;
use common\models\AuthItem;
use components\exceptions\AppException;

/**
 * Description of AuthController
 * 
 * @author Pawan Kumar
 */
class AuthController extends AdminController
{

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => \yii\filters\AccessControl::className(),
                'only' => ['logout','test-info'],
                'rules' => [
                    [
                        'actions' => ['logout','test-info'],
                        'allow' => true,
                        'roles' => ['@'],
                        /*'matchCallback' => function($rule, $action) {
                            // check session hijacking prevention
                            if (!\common\models\User::checkSessionHijackingPreventions(User::BACKEND_LOGIN_KEY, User::BACKEND_FIXATION_COOKIE, User::BACKEND_SESSION_VALUE)) {
                                Yii::$app->user->logout();
                                return false;
                            }
                            return true;
                        }*/
                    ],
                ],
            ],
        ];
    }

    public function actionTestInfo(){
        phpinfo();exit;
    }

    // /**
    //  * {@inheritdoc}
    //  */
    // public function actions()
    // {
    //     return [
    //         'captcha' => [
    //             'class' => 'common\components\captcha\CaptchaAction',
    //             'width' => 150,
    //             'height' => 70,
    //             //'padding' => 20,
    //             'fontFile' => Yii::getAlias('@webroot') . '/static/dist/deploy/times-new-roman.ttf',
    //             'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
    //         ],
    //     ];
    // }

    /**
     * Login action.
     *
     * @return string
     */
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->redirect(\yii\helpers\Url::toRoute('home/index'));
        }

        $model = new LoginForm;
        if (Yii::$app->request->isPost) {
            $postParams = Yii::$app->request->post();
            $postParams['LoginForm']['username'] = Security::cryptoAesDecrypt($postParams['LoginForm']['username'], Yii::$app->params['hashKey']);
            $postParams['LoginForm']['password'] = Security::cryptoAesDecrypt($postParams['LoginForm']['password'], Yii::$app->params['hashKey']);

            if ($model->load($postParams) && $model->login()) {
                if (Yii::$app->user->hasExaminerRole()) {
                    return $this->redirect(\yii\helpers\Url::toRoute(['modules/examiner/index']));
                }
                if (Yii::$app->user->hasExamCenterRole()) {
                    return $this->redirect(\yii\helpers\Url::toRoute(['modules/exam-center/index']));
                }
                if (Yii::$app->user->hasCSCWalletMisRole()) {
                    return $this->redirect(\yii\helpers\Url::toRoute(['modules/csc-wallet/index']));
                }
                if (Yii::$app->user->hasProjectManagerRole()) {
                    return $this->redirect(\yii\helpers\Url::toRoute(['modules/project-manager/index']));
                }
                if (Yii::$app->user->hasStudyCenterRole()) {
                    Yii::$app->session->set('ai_logged_in_dashboard_notification', true);
                    //Yii::$app->session->set('ai_geo_block_enter', true);   
                }
                return $this->redirect(\Yii::$app->homeUrl);
            }
            $this->setErrorMessage(\components\Helper::convertModelErrorsToString($model->getErrors()));
        }

        \Yii::$app->view->params['bodyClass'] = 'login__Class';

        return $this->render('login', [
            'model' => $model,
        ]);
    }

    /**
     * SSO Login action.
     *
     * @return string
     */
    public function actionSsoLogin()
    {
        if (!Yii::$app->user->isGuest) {
            \Yii::$app->user->logout();
        }
        $getParams = Yii::$app->request->get();
        if (empty($getParams['code'])) {
            throw new \components\exceptions\AppException("Code can not be empty.");
        }
        if (empty($getParams['otp'])) {
            throw new \components\exceptions\AppException("OTP can not be empty.");
        }

        $studyCentreModel = \common\models\StudyCenter::findByCode($getParams['code']);
        if (empty($studyCentreModel)) {
            throw new \components\exceptions\AppException("No study centre found with the code {$getParams['code']}.");
        }

        $userConnectionModel = \common\models\UserConnection::findByStudyCenterId($studyCentreModel['id']);
        if (empty($userConnectionModel)) {
            throw new \components\exceptions\AppException("No user connection found with the code {$getParams['code']}.");
        }

        $user = User::findById($userConnectionModel['user_id'], [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if (Yii::$app->user->login($user, 1800)) {
            \common\models\User::updateAll(['sso_token' => $getParams['otp']], 'id=:id', [':id' => $user->id]);
            return $this->redirect(['home/index']);
        }
    }

    /**
     * Logout action.
     *
     * @return string
     */
    public function actionLogout()
    {
        \Yii::$app->session->remove('niosAdmin');
        \Yii::$app->user->logout();

        return $this->goHome();
    }

    public function actionAutooLogin()
    {
        $user = User::findById(2, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
        \Yii::$app->session->set('__niosVoc', true);
        return (new LoginForm())->loginWithUserModel($user);
        // return Yii::$app->user->login($user, true ? 1800 : 1800);
    }

    /**
     * Requests password reset.
     *
     * @return mixed
     */
    public function actionRequestPasswordReset()
    {
        $model = new \backend\models\PasswordResetRequestForm();
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($model->sendEmail()) {
                $this->setSuccessMessage('If you are registered with us, please check your registered email for further instructions.');
            } else {
                Yii::$app->session->setFlash('error', 'Sorry, we are unable to reset password for the provided email address.');
            }
            return $this->redirect('/auth/request-password-reset');
        }
        \Yii::$app->view->params['bodyClass'] = 'login__Class';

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
            $model = new \backend\models\ResetPasswordForm($token);
        } catch (InvalidParamException $e) {
            throw new BadRequestHttpException($e->getMessage());
        }

        if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->resetPassword()) {
            Yii::$app->session->setFlash('success', 'Your Password has been updated successfully.');
            return $this->redirect(['login']);
        }

        \Yii::$app->view->params['bodyClass'] = 'login__Class';

        return $this->render('resetPassword', [
            'model' => $model,
        ]);
    }

    public function actionRcWiseReport()
    {
        if ((!Yii::$app->user->isGuest) && !Yii::$app->user->can(AuthItem::RC_WISE_REPORT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
       // throw new \components\exceptions\AppException('this report is closed for now');
        $this->layout = "public-report";

        $queryParams = Yii::$app->request->queryParams;
        $params = [];

        if (isset($queryParams['stream']) && !empty($queryParams['stream'])) {
            if ($queryParams['stream'] == \common\models\Stream::STREAM_3CODE) {
                $params['inStreamCode'] = [
                    \common\models\Stream::STREAM_3CODE,
                    \common\models\Stream::STREAM_4CODE
                ];
            } else {
                $params['streamCode'] = $queryParams['stream'];
                if ($params['streamCode'] == 11) {
                    $params['streamCode'] = \common\models\Stream::STREAM_1CODE;
                    $params['blockCode'] = \common\models\Block::BLOCK_1CODE;
                }
                // Stream 1 Block 2
                if ($params['streamCode'] == 12) {
                    $params['streamCode'] = \common\models\Stream::STREAM_1CODE;
                    $params['blockCode'] = \common\models\Block::BLOCK_2CODE;
                }
            }
        }

        if (isset($queryParams['course']) && !empty($queryParams['course'])) {
            $params['courseCode'] = $queryParams['course'];
        }

        if (isset($queryParams['isSpecialCategory']) && !empty($queryParams['isSpecialCategory'])) {
            $params['isSpecialCategory'] = $queryParams['isSpecialCategory'];
        }

        if (isset($queryParams['academicYearCode']) && !empty($queryParams['academicYearCode'])) {
            $params['academicYearCode'] = $queryParams['academicYearCode'];
        }

        if (isset($queryParams['gender']) && !empty($queryParams['gender'])) {
            $params['gender'] = $queryParams['gender'];
        }

        if (isset($queryParams['disabilityType']) && !empty($queryParams['disabilityType'])) {
            $params['disabilityType'] = $queryParams['disabilityType'];
        }

        if (isset($queryParams['socialClass']) && !empty($queryParams['socialClass'])) {
            $params['socialClass'] = $queryParams['socialClass'];
        }

        if (isset($queryParams['existingLearner']) && !empty($queryParams['existingLearner'])) {
            $params['existingLearner'] = ($queryParams['existingLearner'] == 2) ? \common\models\Student::IS_EXISTING_LEARNER_NO : $queryParams['existingLearner'];
        }

        if (isset($queryParams['column']) && !empty($queryParams['column'])) {
            $params['orderBy'] = $queryParams['column'];
            $params['orderDirection'] = ($queryParams['order'] == 'SORT_ASC') ? SORT_ASC : SORT_DESC;
        } else {
            $params['orderBy'] = ['approved_percentage' => SORT_ASC];
        }
        $params['forceCache'] = true;
        $params['cacheTime'] = \common\components\caching\base\Cache::CACHE_FOR_1HR;
        $records = \common\models\Student::getStudentGroupByRegion($params);

        unset($params['orderBy']);
        // student count regional not allocated
        $params['isNullRegional'] = TRUE;
        $nonAllocated = \common\models\Student::getTotalStudents($params);

        return $this->render('rc-wise-report.php', [
            'records' => $records,
            'nonAllocated' => $nonAllocated
        ]);
    }

    public function actionScWiseDrilDownReport($regionalCode)
    {
        if ((!Yii::$app->user->isGuest) &&  (!Yii::$app->user->can(AuthItem::SC_WISE_DRIL_DOWN_REPORT))) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        //        throw new \components\exceptions\AppException('this report is closed for now');
        $this->layout = "public-report";

        $queryParams = Yii::$app->request->queryParams;
        $params = [];
        if(empty($regionalCode)){
            throw new \components\exceptions\AppException('Regional Code is Required');
        }
        if (isset($queryParams['stream']) && !empty($queryParams['stream'])) {
            if ($queryParams['stream'] == \common\models\Stream::STREAM_3CODE) {
                $params['inStreamCode'] = [
                    \common\models\Stream::STREAM_3CODE,
                    \common\models\Stream::STREAM_4CODE
                ];
            } else {
                $params['streamCode'] = $queryParams['stream'];
                if ($params['streamCode'] == 11) {
                    $params['streamCode'] = \common\models\Stream::STREAM_1CODE;
                    $params['blockCode'] = \common\models\Block::BLOCK_1CODE;
                }
                // Stream 1 Block 2
                if ($params['streamCode'] == 12) {
                    $params['streamCode'] = \common\models\Stream::STREAM_1CODE;
                    $params['blockCode'] = \common\models\Block::BLOCK_2CODE;
                }
            }
        }

        if (isset($regionalCode) && !empty($regionalCode)) {
            $params['regionalCode'] = $regionalCode;
        }

        if (isset($queryParams['academicYearCode']) && !empty($queryParams['academicYearCode'])) {
            $params['academicYearCode'] = $queryParams['academicYearCode'];
        }

        if (isset($queryParams['isSpecialCategory']) && !empty($queryParams['isSpecialCategory'])) {
            $params['isSpecialCategory'] = $queryParams['isSpecialCategory'];
        }

        if (isset($queryParams['column']) && !empty($queryParams['column'])) {
            $params['orderBy'] = $queryParams['column'];
            $params['orderDirection'] = ($queryParams['order'] == 'SORT_ASC') ? SORT_ASC : SORT_DESC;
        } else {
            $params['orderBy'] = ['study_center.name' => SORT_ASC];
        }

        $params['applicationStatus'] = Student::APPLICATION_STATUS_APPROVED;
        $params['payStatus'] = Student::PAY_STATUS_PAID;

        $params['forceCache'] = true;
        $params['cacheTime'] = \common\components\caching\base\Cache::CACHE_FOR_1HR;
        $records = \common\models\Student::getApprovedStudentGroupByStudyCenter($params);
        
        return $this->render('sc-wise-dril-down-report.php', [
            'records' => $records,
            'regionalCode' => $regionalCode,
        ]);
    }

    /**
     * Study Center wise counter reports
     * @return type
     */
    public function actionStudyCenterWiseReport()
    {
        if (!Yii::$app->user->can(AuthItem::STUDY_CENTER_WISE_REPORT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        //        throw new \components\exceptions\AppException('this report is closed for now');
        $this->layout = 'public-report';

        $queryParams = Yii::$app->request->queryParams;
        $params = [];

        if (isset($queryParams['stream']) && !empty($queryParams['stream'])) {
            $params['streamCode'] = $queryParams['stream'];
        } else {
            $params['inStreamCode'] = [
                \common\models\Stream::STREAM_1CODE,
                \common\models\Stream::STREAM_2CODE
            ];
        }
        if (isset($queryParams['course']) && !empty($queryParams['course'])) {
            $params['courseCode'] = $queryParams['course'];
        }
        if (isset($queryParams['regional']) && !empty($queryParams['regional'])) {
            $params['regionalCodeStudent'] = $queryParams['regional'];
        }

        $records = \common\models\Student::getStudentGroupByStudyCenter($params);

        // student count regional not allocated
        $params['isNullStudyCenter'] = TRUE;
        $params['forceCache'] = true;
        $params['cacheTime'] = \common\components\caching\base\Cache::CACHE_FOR_1HR;
        $nonAllocated = \common\models\Student::getTotalStudents($params);
        return $this->render('sc-wise-report.php', [
            'records' => $records,
            'queryParams' => $queryParams,
            'nonAllocated' => $nonAllocated
        ]);
    }

    public function actionRcWiseExaminationFeeReport()
    {
        if (!Yii::$app->user->can(AuthItem::RC_WISE_EXAMINATION_FEE_REPORT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        //        throw new \components\exceptions\AppException('this report is closed for now');
        $this->layout = false;
        $queryParams = Yii::$app->request->queryParams;

        $records = $activeExamBlock = [];
        if (empty($queryParams)) {
            $activeExamBlock = \common\models\BlockDate::getActiveExamBlock(\common\models\Stream::STREAM_1CODE);
            $records = $this->__commonRcWiseFeeActiveReport($activeExamBlock);
        } else {
            $records = $this->__commonRcWiseFeeReport($queryParams);
        }

        return $this->render('rc-wise-examination-fee-report.php', [
            'records' => $records,
            'activeExamBlock' => $activeExamBlock
        ]);
    }

    public function actionRcWiseExaminationReport()
    {      
        //        if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasSubAdminRole()) {
        //            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        //        }

        $this->layout = false;
        $queryParams = Yii::$app->request->queryParams;

        $records = $activeExamBlock = [];
        if (empty($queryParams)) {
            $activeExamBlock = \common\models\BlockDate::getActiveExamBlock(\common\models\Stream::STREAM_1CODE);
            if(isset($activeExamBlock) && !empty($activeExamBlock)){
            $records = $this->__commonRcWiseActiveReport($activeExamBlock);
            }
        } else {
            $records = $this->__commonRcWiseReport($queryParams);
        }

        return $this->render('rc-wise-examination-fee-report.php', [
            'records' => $records,
            'activeExamBlock' => $activeExamBlock
        ]);
    }

    private function __commonRcWiseFeeActiveReport($activeExamBlock)
    {
        $currentAccountHead = \common\models\AccountHead::getPublicExamAccountHeadData([]);

        $params = [];
        $params['type'] = 'current';
        $params['studentExamSubjectYear'] = $activeExamBlock['academicYearCode'];
        $params['studentExamSubjectBlock'] = $activeExamBlock['blockCode'];
        $params['studentFeeAcademicYear'] = date('Y');
        $params['studentFeeAccountSubHead'] = $currentAccountHead['accountSubHead'];

        $params['StudentFeeModule'] = \common\models\StudentFee::MODULE_EXAM_FEE;
        $params['StudentFeeStatus'] = \common\models\StudentFee::STATUS_PAID;
        return \common\models\Student::getStudentFeeGroupByRegion($params);
    }

    private function __commonRcWiseFeeReport($queryParams = [])
    {
        $params = [];

        $params['type'] = isset($queryParams['type']) ? $queryParams['type'] : 'current';
        if (isset($queryParams['course']) && !empty($queryParams['course'])) {
            $params['courseCode'] = $queryParams['course'];
        }

        if (isset($queryParams['regionalCode']) && !empty($queryParams['regionalCode'])) {
            $params['regionalCode'] = $queryParams['regionalCode'];
        }

        if (isset($queryParams['academicYearCode']) && !empty($queryParams['academicYearCode'])) {
            $params['studentExamSubjectYear'] = $queryParams['academicYearCode'];
        }

        if (isset($queryParams['blockCode']) && !empty($queryParams['blockCode'])) {
            $params['studentExamSubjectBlock'] = $queryParams['blockCode'];
        }

        if ($queryParams['blockCode'] == \common\models\Block::BLOCK_1CODE)
            $params['studentFeeAcademicYear'] = ($queryParams['academicYearCode'] - 1);
        else {
            $params['studentFeeAcademicYear'] = $queryParams['academicYearCode'];
        }

        if (isset($queryParams['column']) && !empty($queryParams['column'])) {
            $params['orderBy'] = $queryParams['column'];
            $params['orderDirection'] = ($queryParams['order'] == 'SORT_ASC') ? SORT_ASC : SORT_DESC;
        } else {
            $params['orderBy'] = ['regional_code' => SORT_ASC];
        }

        $getAccountHead = [];
        if ($queryParams['blockCode'] == \common\models\Block::BLOCK_1CODE)
            $getAccountHead = \common\models\AccountHead::getPublicExamAccountHeadData([], ['publicBlock' => \common\models\Block::BLOCK_2CODE]);
        else {
            $getAccountHead = \common\models\AccountHead::getPublicExamAccountHeadData([], ['publicBlock' => \common\models\Block::BLOCK_1CODE]);
        }

        $params['studentFeeAccountSubHead'] = $getAccountHead['accountSubHead'];
        $params['StudentFeeModule'] = \common\models\StudentFee::MODULE_EXAM_FEE;
        $params['StudentFeeStatus'] = \common\models\StudentFee::STATUS_PAID;
        return \common\models\Student::getStudentFeeGroupByRegion($params);
    }

    private function __commonRcWiseActiveReport($activeExamBlock)
    {
       // echo "<pre>";print_r($activeExamBlock);exit;
        $currentAccountHead = \common\models\AccountHead::getPublicExamAccountHeadData([]);

        $params = [];
        $params['type'] = 'current';
        $params['studentExamSubjectYear'] = $activeExamBlock['academicYearCode'];
        $params['studentExamSubjectBlock'] = $activeExamBlock['blockCode'];
        return \common\models\Student::getStudentExamSubjectGroupByRegion($params);
    }

    private function __commonRcWiseReport($queryParams = [])
    {
        $params = [];

        $params['type'] = isset($queryParams['type']) ? $queryParams['type'] : 'current';
        if (isset($queryParams['course']) && !empty($queryParams['course'])) {
            $params['courseCode'] = $queryParams['course'];
        }

        if (isset($queryParams['regionalCode']) && !empty($queryParams['regionalCode'])) {
            $params['regionalCode'] = $queryParams['regionalCode'];
        }

        if (isset($queryParams['academicYearCode']) && !empty($queryParams['academicYearCode'])) {
            $params['joinStudentExamSubject'] = 'innerJoin';
            $params['studentExamSubjectYear'] = $queryParams['academicYearCode'];
        }

        if (isset($queryParams['blockCode']) && !empty($queryParams['blockCode'])) {
            $params['joinStudentExamSubject'] = 'innerJoin';
            $params['studentExamSubjectBlock'] = $queryParams['blockCode'];
        }

        if (isset($queryParams['countryName']) && !empty($queryParams['countryName'])) {
            $params['countryName'] = $queryParams['countryName'];
        }

        if (isset($queryParams['regionalStateName']) && !empty($queryParams['regionalStateName'])) {
            $params['regionalStateName'] = $queryParams['regionalStateName'];
        }

        if (isset($queryParams['regionalDistrictName']) && !empty($queryParams['regionalDistrictName'])) {
            $params['regionalDistrictName'] = $queryParams['regionalDistrictName'];
        }

        if (isset($queryParams['column']) && !empty($queryParams['column'])) {
            $params['orderBy'] = $queryParams['column'];
            $params['orderDirection'] = ($queryParams['order'] == 'SORT_ASC') ? SORT_ASC : SORT_DESC;
        } else {
            $params['orderBy'] = ['regional_code' => SORT_ASC];
        }

        return \common\models\Student::getStudentExamSubjectGroupByRegion($params);
    }

    /**
     * script for pending study-center-user
     */
    public function actionAddStudyCenterUser()
    {
        $successCount = 0;
        $messages = [];
        $query = "select id, code, name, email   from study_center where category = 1 and is_deleted = 0 and id not in(select study_center_id from user_connection inner join user on user.id = user_connection.user_id where role_id = 12);";
        $studyCenters = Yii::$app->db->createCommand($query)->queryAll();

        foreach ($studyCenters as $key => $studyCenter) {
            $userConnectionExist = \common\models\UserConnection::find()
                ->where(['study_center_id' => $studyCenter['id']])
                ->asArray()
                ->one();

            if (!empty($userConnectionExist)) {
                continue;
            }

            $email = $studyCenter['email'];
            if (!$this->validEmail($email)) {
                $email = 'ai' . strtolower($studyCenter['code']) . '@nios.ac.in';
            }

            $emailExist = \common\models\User::findByEmail($email, [
                'countOnly' => true
            ]);

            if ($emailExist > 0) {
                $email = 'ai' . strtolower($studyCenter['code']) . '@nios.ac.in';
            }

            $model = new \frontend\modules\admin\models\UserForm;
            $model->username = 'ai' . strtolower($studyCenter['code']);
            $model->firstname = (!empty($studyCenter['name'])) ? $studyCenter['name'] : 'N/A';
            $model->lastname = 'N/A';
            $model->email = $email;
            $model->status = \common\models\caching\ModelCache::IS_ACTIVE_YES;
            $model->password = 'ai' . $studyCenter['id'] . '@2019';
            $model->verifypassword = $model->password;
            $model->role_id = \common\models\Role::ROLE_STUDYCENTER;
            $model->study_center_id = $studyCenter['id'];

            if ($model->validate() && $model->save()) {
                $successCount++;
            } else {
                $messages[] = \components\Helper::convertModelErrorsToString($model->errors);
            }
        }
        echo "{$successCount} public study center users added <br/>";
        foreach ($messages as $message) {
            echo $message . '<br/>';
        }
        exit();
    }

    private function validEmail($email)
    {
        return (!preg_match("/^([a-z0-9\+_\-]+)(\.[a-z0-9\+_\-]+)*@([a-z0-9\-]+\.)+[a-z]{2,6}$/ix", $email)) ? FALSE : TRUE;
    }

    /**
     * student count for pcp screen
     * @return type
     */
    public function actionPcpBatch()
    {
        ini_set('memory_limit', '1024M');
        //        throw new \components\exceptions\AppException('this report is closed for now');
        $this->layout = 'public-report';

        $queryParams = Yii::$app->request->queryParams;

        $params = $records = [];
        foreach ($queryParams as $key => $value) {
            if (!empty($queryParams[$key])) {
                $params[$key] = $value;
            }
        }

        $pcpBatchModel = [];
        if (isset($params['studyCenterId']) && !empty($params['studyCenterId'])) {
            if (isset($params['regionalCenterCode'])) {
                $params['joinStudyCenter'] = 'innerJoin';
            }
            if (isset($params['blockCode'])) {
                $params['joinWithStudent'] = 'innerJoin';
            }

            $pcpBatchModel = \common\models\PcpBatch::getStudentsCountForPcpBatch($params);
        }

        return $this->render('pcp-batch', [
            'pcpBatchModel' => $pcpBatchModel
        ]);
    }

    /**
     * student count for pcp screen
     * @return type
     */
    public function actionNonFunctional($type)
    {
        $this->layout = 'public-report';
        $queryParams = Yii::$app->request->queryParams;

        if($type == '1'){
            $params = [];
            
            if (isset($queryParams['regionalCenterCode']) && !empty($queryParams['regionalCenterCode'])) {
                $params['regionalCenterCode'] = $queryParams['regionalCenterCode'];
            }

            if (isset($queryParams['code']) && !empty($queryParams['code'])) {
                $params['code'] = $queryParams['code'];
            }

            if (isset($queryParams['stateCode']) && !empty($queryParams['stateCode'])) {
                $params['stateCode'] = $queryParams['stateCode'];
            }
    
            if (isset($queryParams['districtCode']) && !empty($queryParams['districtCode'])) {
                $params['districtCode'] = $queryParams['districtCode'];
            }

            $params['forceCache'] = true;
            $params['cacheTime'] = \common\components\caching\base\Cache::CACHE_FOR_1HR;

            $recordCountParams = $params;
            $recordCountParams['countOnly'] = true;
            $recordCountAll = \common\models\StudyCenter::getNonFunctionalAI($recordCountParams);
            $pages = new \yii\data\Pagination(['totalCount' => $recordCountAll, 'pageSize' => \Yii::$app->params['paginationLimit']]);

            $params['offset'] = $pages->offset;
            $params['limit'] = $pages->limit;

            $nonFunctionalList = \common\models\StudyCenter::getNonFunctionalAI($params);
            return $this->render('non-functional-ai', [
                'nonFunctionalList' => $nonFunctionalList,
                'pages' =>  $pages
            ]);

        }else{

            $params = [];
            if (isset($queryParams['regionalCenterCode']) && !empty($queryParams['regionalCenterCode'])) {
                $params['regionalCenterCode'] = $queryParams['regionalCenterCode'];
            }

            if (isset($queryParams['code']) && !empty($queryParams['code'])) {
                $params['code'] = $queryParams['code'];
            }

            if (isset($queryParams['stateCode']) && !empty($queryParams['stateCode'])) {
                $params['stateCode'] = $queryParams['stateCode'];
            }
    
            if (isset($queryParams['districtCode']) && !empty($queryParams['districtCode'])) {
                $params['districtCode'] = $queryParams['districtCode'];
            }

            $params['forceCache'] = true;
            $params['cacheTime'] = \common\components\caching\base\Cache::CACHE_FOR_1HR;

            $recordCountParams = $params;
            $recordCountParams['countOnly'] = true;
            $recordCountAll = \common\models\StudyCenter::getPaidRenewalFeeAI($recordCountParams);
            $pages = new \yii\data\Pagination(['totalCount' => $recordCountAll, 'pageSize' => \Yii::$app->params['paginationLimit']]);

            $params['offset'] = $pages->offset;
            $params['limit'] = $pages->limit;

            $nonFunctionalList = \common\models\StudyCenter::getPaidRenewalFeeAI($params);
            return $this->render('paid-ai', [
                'nonFunctionalList' => $nonFunctionalList,
                'pages' =>  $pages
            ]);

        }
    }

    public function actionExportCsvPaidAi()
    {
        ini_set("memory_limit", "-1");
        set_time_limit(0);
        try {
            
            $queryParams = Yii::$app->request->queryParams;
            
            $params = [];
            if (isset($queryParams['regionalCenterCode']) && !empty($queryParams['regionalCenterCode'])) {
                $params['regionalCenterCode'] = $queryParams['regionalCenterCode'];
            }

            if (isset($queryParams['code']) && !empty($queryParams['code'])) {
                $params['code'] = $queryParams['code'];
            }

            if (isset($queryParams['stateCode']) && !empty($queryParams['stateCode'])) {
                $params['stateCode'] = $queryParams['stateCode'];
            }
    
            if (isset($queryParams['districtCode']) && !empty($queryParams['districtCode'])) {
                $params['districtCode'] = $queryParams['districtCode'];
            }
            
            $nonFunctionalList = \common\models\StudyCenter::getPaidRenewalFeeAI($params);
            $filename = "List_Of_AI_Renewal_Fee_Paid" . time() . ".csv";
            $headerFields = [
                0 => 'RC Code/NAME',
                1 => 'AI CODE',
                2 => 'AI NAME',
                3 => 'STATE',
                4 => 'DISTRICT',
                5 => 'AMOUNT PAID',
                6 => 'DATE OF PAYMENT'
            ];
           
            $output = "";
            for ($f = 0; $f < count($headerFields); $f++) {
                $output .= '"' . $headerFields[$f] . '",';
            }

            $output .= "\r\n";
            if (!empty($nonFunctionalList)) {
               
                foreach ($nonFunctionalList as $data) {
                    $output .= '"' . $data['regional_center_code'] .'-'. Regional::getName($data['regional_center_code']) . '",';
                    $output .= '"' . $data['code'] . '",';
                    $output .= '"' . $data['name'] . '",';
                    $output .= '"' . \common\models\location\State::getName($data['state_code']) . '",';
                    $output .= '"' . \common\models\location\District::getName($data['district_code']) . '",';
                    $output .= '"' . $data['total_fee'] . '",';
                    $output .= '"' . \components\Helper::convertNetworkTimeZone($data['otherCreatedOn'], 'd F Y', Yii::$app->timeZone, 'UTC') . '",';
                    $output .= "\r\n";
                }
            }
           
            header('Content-type: text/csv');
            header('Content-Disposition: attachment; filename=' . $filename);
            echo $output;
            Yii::$app->end();
        } catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    public function actionNonFunctionalRenewal($code)
    {
        $this->layout = 'public-report';
        $scParams['resultFormat'] = ModelCache::RETURN_TYPE_OBJECT;
        $studyCenterModel = \common\models\StudyCenter::findByCode($code, $scParams);
        $isRequired = $studyCenterModel->renewal_required;
        $isForeignAI = false;
        if (
            $studyCenterModel->regional_center_code == \common\models\Regional::REGION_CODE_FOREIGN &&
            $studyCenterModel->country_code != \common\models\location\Country::INDIA_COUNTRY
        ) {
            $isForeignAI = true;
        }
        if (!$isRequired) {
            throw new \components\exceptions\AppException("Oops! You are not eligible for this action");
        }

        $url = 'home/eservices';
        
        $valid = time() + (5 * 60); //5 min
        $token = md5(Yii::$app->security->generateRandomString(32)) . '_' . $valid;
        $secObj = Security::encrypt(Yii::$app->params['hashKeySSO'], $token);
        $token = $secObj->getData();
        // $token = urlencode($token);
        $token = strtr($token, '+/=', '._-');
        $secObj = Security::encrypt(Yii::$app->params['hashKeySSO'], $studyCenterModel->code);
        $code = $secObj->getData();
        // $code = urlencode($code);
        $code = strtr($code, '+/=', '._-');
        $redirectUrl =  Yii::$app->params['examDomain'] . '/auth/sso-login?otp=' . $token.'&code='.$code.'&url='.$url;
        
        return $this->redirect($redirectUrl);

        // \common\models\OtherFee::processAfterSuccessfullPayment();exit;
        // $model = new \backend\models\RenewalForm;

        // if (Yii::$app->request->isPost && $model->load(Yii::$app->request->post()) && $model->validate()) {
        //     $postParams = Yii::$app->request->post();
        //     $model->load(Yii::$app->request->post());
        //     if ($model->validate()) {
        //         $referenceId = $studyCenterModel->id;
        //         $params = [];
        //         $renewalFees = \common\models\OtherFee::calculateRenewalFees($isForeignAI);
        //         $otherFeeId = \common\models\OtherFee::addRenewalFees($renewalFees, $studyCenterModel->id);
        //         $params['other_fee_id'] = $otherFeeId;
        //         $params['no_of_units'] = 1;
        //         $params['payment_method'] = $postParams['paymentMethod'];
        //         $params['fees'] = $renewalFees['totalFees'];
        //         $params['study_center_id'] = $studyCenterModel['id'];
        //         //$params['fees'] = 1;
        //         $this->setSession($params);
        //         return $this->redirect(['/payment/payu-payment']);
        //     } else {
        //         $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        //     }

        //     $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        // }
        // \Yii::$app->view->params['bodyClass'] = 'login__Class';
        // return $this->render('non-functional-renewal-form', [
        //     'model' => $model,
        //     'code' => $code,
        //     'aiName' => $studyCenterModel->name,
        //     'isForeignAI' => $isForeignAI
        // ]);
    }

    public function actionNonFunctionalRenewalReceipt($code)
    {
        $this->layout = false;
        $scParams['resultFormat'] = ModelCache::RETURN_TYPE_OBJECT;
        $studyCenterModel = \common\models\StudyCenter::findByCode($code, $scParams);
        $isRequired = $studyCenterModel->renewal_required;
        if (!$isRequired) {
            throw new \components\exceptions\AppException("Oops! You are not eligible for this action");
        }

        $url = 'home/eservice-history';
        
        $valid = time() + (5 * 60); //5 min
        $token = md5(Yii::$app->security->generateRandomString(32)) . '_' . $valid;
        $secObj = Security::encrypt(Yii::$app->params['hashKeySSO'], $token);
        $token = $secObj->getData();
        // $token = urlencode($token);
        $token = strtr($token, '+/=', '._-');
        $secObj = Security::encrypt(Yii::$app->params['hashKeySSO'], $studyCenterModel->code);
        $code = $secObj->getData();
        // $code = urlencode($code);
        $code = strtr($code, '+/=', '._-');
        $redirectUrl =  Yii::$app->params['examDomain'] . '/auth/sso-login?otp=' . $token.'&code='.$code.'&url='.$url;
        
        return $this->redirect($redirectUrl);

        // $otherTmaFee = \common\models\OtherFee::getRenewalFeesByReferenceId($studyCenterModel->id);
        // if (empty($otherTmaFee)) {
        //     $this->setErrorMessage('No Renewal fee found.');
        //     return $this->refresh();
        // }

        // $transaction = \common\models\OtherTransaction::findByReferenceId($studyCenterModel->id, [
        //     'otherFeeId' => $otherTmaFee['id'],
        //     'payStatus' => \common\models\OtherTransaction::TYPE_STATUS_PAID,
        // ]);

        // return $this->render('@common/views/receipt/renewal-payment-receipt.php', [
        //     'receipt' => true,
        //     'paymentDetails' => $transaction,
        //     'studyCenterModel' => $studyCenterModel
        // ]);
    }

    private function setSession($params)
    {
        if (!Yii::$app->session->getIsActive()) {
            Yii::$app->session->open();
        }
        Yii::$app->session['renewalFeeParams'] = $params;
        Yii::$app->session->close();
    }

    public function actionEserviceReport()
    {
       // throw new \components\exceptions\AppException('this report is closed for now');
        $this->layout = 'public-report';
        $model = new \common\models\report\StudentReports;
        $records = $model->searchEservice(Yii::$app->request->queryParams);

        return $this->render('_eservice-report', [
            'model' => $model,
            'records' => $records
        ]);
    }
    
    public function actionResultCorrectionStatusWiseReport()
    {
        ini_set("memory_limit", "-1");
        set_time_limit(0);
        $this->layout = 'public-report';
        $queryParams = Yii::$app->request->queryParams; 
        $model = new \common\models\report\StudentReports;
        $params['forceCache'] = true;
        $params['cacheTime'] = \common\components\caching\base\Cache::CACHE_FOR_1HR;
        $records = $model->searchResultCorrectionStatus($params,$queryParams);
        return $this->render('_result-correction-status-wise-report', [
            'records' => $records,
            'model' => $model
        ]);
    }
    public function actionResultCorrectionRegionalWiseReport()
    {
        ini_set("memory_limit", "-1");
        set_time_limit(0);
        $this->layout = 'public-report';
        $queryParams = Yii::$app->request->queryParams; 
        $model = new \common\models\report\StudentReports;
        $params['forceCache'] = true;
        $params['cacheTime'] = \common\components\caching\base\Cache::CACHE_FOR_1HR;
        $records = $model->searchResultCorrectionRegionalCentre($params,$queryParams);
        return $this->render('_result-correction-regional-wise-report', [
            'records' => $records,
            'model' => $model    
        ]);
    }
    public function actionResultCorrectionUserWiseReport()
    {
        ini_set("memory_limit", "-1");
        set_time_limit(0);
        //$this->layout = 'public-report';
        $queryParams = Yii::$app->request->queryParams; 
        
        $model = new \common\models\report\StudentReports;
        $params['forceCache'] = true;
        $params['cacheTime'] = \common\components\caching\base\Cache::CACHE_FOR_1HR;
        
        $recordCountParams = $params;
        $recordCountParams['countOnly'] = true;
        $recordCountAll = $model->searchResultCorrectionUser($recordCountParams,$queryParams);
        $pages = new \yii\data\Pagination(['totalCount' => $recordCountAll, 'pageSize' => \Yii::$app->params['paginationLimit']]);

        $params['offset'] = $pages->offset;
        $params['limit'] = $pages->limit;
    
        $records = $model->searchResultCorrectionUser($params,$queryParams);
        
        return $this->render('_result-correction-user-wise-report', [
            'records' => $records,
            'model' => $model,
            'pages' =>  $pages
        ]);
        
    }

    /**
     * student count for pcp screen
     * @return type
     */
    public function actionStudyCentreList()
    {
        $this->layout = 'public-report';

        $studyCenterList = \common\models\StudyCenter::getStudyCenterList();

        return $this->render('study-centre-list', [
            'model' => $studyCenterList
        ]);
    }

    public function actionGenerateReferenceNo()
    {
        ini_set("memory_limit", "-1");
        set_time_limit(0);
        $students = Student::find()
            ->select('id')
            ->where(['pay_status' => 1, 'existing_learner' => 0])
            ->andWhere('reference_no IS NULL')
            ->andWhere('regional_code is NOT NULL')
          //  ->andWhere(['mobile_no' => 9717087856])
               // ->andWhere(['is_special_category' => 15])
            ->andWhere(['academic_year_code' => 2024, 'block_code' =>12])
           // ->andWhere(['id' => 4749951])
              //  ->limit(50)
            //                        ->andWhere('regional_code = 105')
            //                ->andWhere(['>', 'id', 436482])
            //                ->orderBy(['stream_code' => SORT_ASC])
           ->asArray()->all();
             //  var_dump($students->createCommand()->getRawSql());die;
               //var_dump(count($students));die;
        foreach ($students as $value) {
            Student::generateReferenceNumberCopy($value['id']);
        }
    }

    public function actionRcWiseTmaReport()
    {
        if (!Yii::$app->user->can(AuthItem::RC_WISE_TMA_REPORT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        // throw new \components\exceptions\AppException('this report is closed for now');
        $this->layout = "tma-report";

        $blockData = \common\models\BlockDate::getActiveTmaBlock();
        $queryParams = Yii::$app->request->queryParams;
        $params = [];

        if (isset($queryParams['academicYearCode']) && !empty($queryParams['academicYearCode'])) {
            $academicYear = $queryParams['academicYearCode'];
        } else {
            $academicYear = $blockData['academicYearCode'];
        }

        if (isset($queryParams['blockCode']) && !empty($queryParams['blockCode'])) {
            $tmaReceivingStartEndDate = \common\models\BlockDate::getTmaReceivingStartEndDate($queryParams['blockCode'], $academicYear);
            $params['tmaReceivingStartDate'] = $tmaReceivingStartEndDate['tmaReceivingStartDate'];
            $params['tmaEndDateRc'] = $tmaReceivingStartEndDate['tmaEndDateRc'];
        } else {
            //by defalut take active block and active year
            $activeBlockCode =  $blockData['blockCode'];
            $tmaReceivingStartEndDate = \common\models\BlockDate::getTmaReceivingStartEndDate($activeBlockCode, $academicYear);
            $params['tmaReceivingStartDate'] = $tmaReceivingStartEndDate['tmaReceivingStartDate'];
            $params['tmaEndDateRc'] = $tmaReceivingStartEndDate['tmaEndDateRc'];
        }

        if (isset($queryParams['regionalStateName']) && !empty($queryParams['regionalStateName'])) {
            $params['regionalStateName'] = $queryParams['regionalStateName'];
        }

        if (isset($queryParams['regionalDistrictName']) && !empty($queryParams['regionalDistrictName'])) {
            $params['regionalDistrictName'] = $queryParams['regionalDistrictName'];
        }

        //$params['tmaStatus'] = \common\models\StudentSubjectTmaLog::TMA_UPLOAD;
        $params['forceCache'] = true;
        $params['cacheTime'] = \common\components\caching\base\Cache::CACHE_FOR_1HR;
        $records = \common\models\Student::getStudentTmaRcWise($params);

        return $this->render('rc-wise-tma-report.php', [
            'records' =>  $records
        ]);
    }

    public function actionScWiseTmaReport($queryString=null, $regionalCode)
    {
        // throw new \components\exceptions\AppException('this report is closed for now');
        $this->layout = "tma-report";
        $blockData = \common\models\BlockDate::getActiveTmaBlock();
        $queryParams = Yii::$app->request->queryParams;
        $params = [];

        // if (isset($queryParams['regionalCode']) && !empty($queryParams['regionalCode'])) {
        //     $regionalCode = $queryParams['regionalCode'];
        // }

        if (isset($queryParams['studyCenterCode']) && !empty($queryParams['studyCenterCode'])) {
            $params['studyCenterCode'] = $queryParams['studyCenterCode'];
        }

        if (isset($queryParams['studyCenterName']) && !empty($queryParams['studyCenterName'])) {
            $params['studyCenterName'] = $queryParams['studyCenterName'];
        }

        if (isset($queryParams['stateName']) && !empty($queryParams['stateName'])) {
            $params['stateName'] = $queryParams['stateName'];
        }

        if (isset($queryParams['districtName']) && !empty($queryParams['districtName'])) {
            $params['districtName'] = $queryParams['districtName'];
        }

        if (isset($queryParams['academicYearCode']) && !empty($queryParams['academicYearCode'])) {
            $academicYear = $queryParams['academicYearCode'];
        } else if (isset($queryString['academicYearCode']) && !empty($queryString['academicYearCode'])){
            $academicYear = $queryString['academicYearCode'];
        } else{
            $academicYear = $blockData['academicYearCode'];
        }

        if (isset($queryParams['blockCode']) && !empty($queryParams['blockCode'])) {
            $tmaReceivingStartEndDate = \common\models\BlockDate::getTmaReceivingStartEndDate($queryParams['blockCode'], $academicYear);
            $params['tmaReceivingStartDate'] = $tmaReceivingStartEndDate['tmaReceivingStartDate'];
            $params['tmaEndDateRc'] = $tmaReceivingStartEndDate['tmaEndDateRc'];
        } 
        else if (isset($queryString['blockCode']) && !empty($queryString['blockCode'])){

            $tmaReceivingStartEndDate = \common\models\BlockDate::getTmaReceivingStartEndDate($queryString['blockCode'], $academicYear);
            $params['tmaReceivingStartDate'] = $tmaReceivingStartEndDate['tmaReceivingStartDate'];
            $params['tmaEndDateRc'] = $tmaReceivingStartEndDate['tmaEndDateRc'];
        } else {
            //by defalut take active block and active year
            $activeBlockCode =  $blockData['blockCode'];
            $tmaReceivingStartEndDate = \common\models\BlockDate::getTmaReceivingStartEndDate($activeBlockCode, $academicYear);
            $params['tmaReceivingStartDate'] = $tmaReceivingStartEndDate['tmaReceivingStartDate'];
            $params['tmaEndDateRc'] = $tmaReceivingStartEndDate['tmaEndDateRc'];
        }

        $params['forceCache'] = true;
        $params['cacheTime'] = \common\components\caching\base\Cache::CACHE_FOR_1HR;
        $records = \common\models\Student::getStudentTmaScWise($regionalCode, $params);

        return $this->render('sc-wise-tma-report.php', [
            'records' =>  $records
        ]);
    }

    public function actionStudentWiseTmaReport($queryString=null, $studyCenterCode)
    {
        // throw new \components\exceptions\AppException('this report is closed for now');
        $this->layout = "tma-report";
        $blockData = \common\models\BlockDate::getActiveTmaBlock();
        $queryParams = Yii::$app->request->queryParams;
        $params = [];

        if (isset($queryParams['studyCenterCode']) && !empty($queryParams['studyCenterCode'])) {
            $studyCenterCode = $queryParams['studyCenterCode'];
        }

        if (isset($queryParams['studentName']) && !empty($queryParams['studentName'])) {
            $params['studentName'] = $queryParams['studentName'];
        }

        if (isset($queryParams['enrolmentNo']) && !empty($queryParams['enrolmentNo'])) {
            $params['enrolmentNo'] = $queryParams['enrolmentNo'];
        }

        if (isset($queryParams['academicYearCode']) && !empty($queryParams['academicYearCode'])) {
            $academicYear = $queryParams['academicYearCode'];
        } else if (isset($queryString['academicYearCode']) && !empty($queryString['academicYearCode'])){
            $academicYear = $queryString['academicYearCode'];
        } else {
            $academicYear = $blockData['academicYearCode'];
        }

        if (isset($queryParams['blockCode']) && !empty($queryParams['blockCode'])) {
            $tmaReceivingStartEndDate = \common\models\BlockDate::getTmaReceivingStartEndDate($queryParams['blockCode'], $academicYear);
            $params['tmaReceivingStartDate'] = $tmaReceivingStartEndDate['tmaReceivingStartDate'];
            $params['tmaEndDateRc'] = $tmaReceivingStartEndDate['tmaEndDateRc'];
        } 
        else if (isset($queryString['blockCode']) && !empty($queryString['blockCode'])){

            $tmaReceivingStartEndDate = \common\models\BlockDate::getTmaReceivingStartEndDate($queryString['blockCode'], $academicYear);
            $params['tmaReceivingStartDate'] = $tmaReceivingStartEndDate['tmaReceivingStartDate'];
            $params['tmaEndDateRc'] = $tmaReceivingStartEndDate['tmaEndDateRc'];
        } else {
            //by defalut take active block and active year
            $activeBlockCode =  $blockData['blockCode'];
            $tmaReceivingStartEndDate = \common\models\BlockDate::getTmaReceivingStartEndDate($activeBlockCode, $academicYear);
            $params['tmaReceivingStartDate'] = $tmaReceivingStartEndDate['tmaReceivingStartDate'];
            $params['tmaEndDateRc'] = $tmaReceivingStartEndDate['tmaEndDateRc'];
        }

        $params['forceCache'] = true;
        $params['cacheTime'] = \common\components\caching\base\Cache::CACHE_FOR_1HR;
        $records = \common\models\Student::getTmaStudentWise($studyCenterCode, $params);

        return $this->render('student-wise-tma-report.php', [
            'records' =>  $records
        ]);
    }

    public function actionTmaReportSubjectWise()
    {
        if (!Yii::$app->user->can(AuthItem::TMA_REPORT_SUBJECT_WISE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);

        $studyCenterCode = null;
        $regionalCenterCode = null;
        if (Yii::$app->user->hasStudyCenterRole()) {
            if ($userConnectionModel == NULL || empty($userConnectionModel['study_center_id'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }

            $studyCenterId = $userConnectionModel['study_center_id'];
            $studyCenterModel = \common\models\StudyCenter::findById($studyCenterId);
            //print_r($studyCenterModel);die;
            $studyCenterCode = $studyCenterModel['code'];
        }

        if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole()) {
            if ($userConnectionModel == NULL || empty($userConnectionModel['regional_code'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }

            $regionalCenterCode = $userConnectionModel['regional_code'];
        }

        $queryParams = Yii::$app->request->queryParams;
        $params = [];

        if (isset($queryParams['regionalCode']) && !empty($queryParams['regionalCode'])) {
            $regionalCenterCode = $queryParams['regionalCode'];
        }

        if (isset($queryParams['studyCenterCode']) && !empty($queryParams['studyCenterCode'])) {
            $studyCenterCode = $queryParams['studyCenterCode'];
        }

        if (isset($queryParams['subjectCode']) && !empty($queryParams['subjectCode'])) {
            $params['subjectCode'] = $queryParams['subjectCode'];
        }

        if (isset($queryParams['SubName']) && !empty($queryParams['SubName'])) {
            $params['SubName'] = $queryParams['SubName'];
        }

        if (isset($queryParams['studyCenterName']) && !empty($queryParams['studyCenterName'])) {
            $params['studyCenterName'] = $queryParams['studyCenterName'];
        }

        if (isset($queryParams['RCName']) && !empty($queryParams['RCName'])) {
            $params['RCName'] = $queryParams['RCName'];
        }

        $params['forceCache'] = true;
        $params['cacheTime'] = \common\components\caching\base\Cache::CACHE_FOR_1HR;

        // if(!isset($this->subject_code) || empty($this->subject_code)) {
        //     $pages = new \yii\data\Pagination(['totalCount' => 0, 'pageSize' => 1]);
        // }

        $records = [];
        $recordCountParams = $params;
        $recordCountParams['countOnly'] = true;
        
        if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasDevRole()){
            if (isset($queryParams['regionalCode']) && !empty($queryParams['regionalCode'])) {
                $regionalCenterCode = $queryParams['regionalCode'];
                $recordCountAll = \common\models\Student::getTmaReportSubjectWise($studyCenterCode, $regionalCenterCode, $recordCountParams);
                $pages = new \yii\data\Pagination(['totalCount' => $recordCountAll, 'pageSize' => \Yii::$app->params['paginationLimit']]);

                $params['offset'] = $pages->offset;
                $params['limit'] = $pages->limit;

                $records = \common\models\Student::getTmaReportSubjectWise($studyCenterCode, $regionalCenterCode, $params);
            }
        }else{
            $recordCountAll = \common\models\Student::getTmaReportSubjectWise($studyCenterCode, $regionalCenterCode, $recordCountParams);
            $pages = new \yii\data\Pagination(['totalCount' => $recordCountAll, 'pageSize' => \Yii::$app->params['paginationLimit']]);

            $params['offset'] = $pages->offset;
            $params['limit'] = $pages->limit;

            $records = \common\models\Student::getTmaReportSubjectWise($studyCenterCode, $regionalCenterCode, $params);
        }

        return $this->render('subject-wise-tma-report.php', [
            'records' =>  $records,
            'pages' =>  $pages
        ]);
    }

    public function actionStudentTmaSubjectWise($subjectCode, $regionalCode = null, $studyCenterCode = null)
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_TMA_SUBJECT_WISE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        $queryParams = Yii::$app->request->queryParams;
        $params = [];

        if (isset($queryParams['regionalCode']) && !empty($queryParams['regionalCode'])) {
            $regionalCode = $queryParams['regionalCode'];
        }

        if (isset($queryParams['studyCenterCode']) && !empty($queryParams['studyCenterCode'])) {
            $studyCenterCode = $queryParams['studyCenterCode'];
        }

        if (isset($queryParams['subjectCode']) && !empty($queryParams['subjectCode'])) {
            $params['subjectCode'] = $queryParams['subjectCode'];
        }

        if (isset($queryParams['SubName']) && !empty($queryParams['SubName'])) {
            $params['SubName'] = $queryParams['SubName'];
        }

        if (isset($queryParams['studyCenterName']) && !empty($queryParams['studyCenterName'])) {
            $params['studyCenterName'] = $queryParams['studyCenterName'];
        }

        if (isset($queryParams['RCName']) && !empty($queryParams['RCName'])) {
            $params['RCName'] = $queryParams['RCName'];
        }

        if (isset($queryParams['EnrolNo']) && !empty($queryParams['EnrolNo'])) {
            $params['EnrollORRef'] = $queryParams['EnrolNo'];
        }

        if (isset($queryParams['StuName']) && !empty($queryParams['StuName'])) {
            $params['studentName'] = $queryParams['StuName'];
        }



        $params['forceCache'] = true;
        $params['cacheTime'] = \common\components\caching\base\Cache::CACHE_FOR_1HR;


        $records = \common\models\Student::getStudentTmaSubjectWise($subjectCode, $regionalCode, $studyCenterCode, $params);
        // echo "<pre>";
        // print_r($records);die;
        return $this->render('student-tma-subject-wise.php', [
            'records' =>  $records
        ]);
    }

    public function actionSubjectExpertSubjectAndMediumWise()
    {
        if (!Yii::$app->user->can(AuthItem::SUBJECT_EXPERT_SUBJECT_AND_MEDIUM_WISE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);

        $studyCenterCode = null;
        $regionalCenterCode = null;
        if (Yii::$app->user->hasStudyCenterRole()) {
            if ($userConnectionModel == NULL || empty($userConnectionModel['study_center_id'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }

            $studyCenterId = $userConnectionModel['study_center_id'];
            $studyCenterModel = \common\models\StudyCenter::findById($studyCenterId);
            //print_r($studyCenterModel);die;
            $studyCenterCode = $studyCenterModel['code'];
        }

        if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole()) {
            if ($userConnectionModel == NULL || empty($userConnectionModel['regional_code'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }

            $regionalCenterCode = $userConnectionModel['regional_code'];
        }

        $queryParams = Yii::$app->request->queryParams;
        $params = [];

        if (isset($queryParams['regionalCode']) && !empty($queryParams['regionalCode'])) {
            $regionalCenterCode = $queryParams['regionalCode'];
        }

        if (isset($queryParams['studyCenterCode']) && !empty($queryParams['studyCenterCode'])) {
            $studyCenterCode = $queryParams['studyCenterCode'];
        }

        if (isset($queryParams['subjectCode']) && !empty($queryParams['subjectCode'])) {
            $params['subjectCode'] = $queryParams['subjectCode'];
        }

        if (isset($queryParams['mediumCode']) && !empty($queryParams['mediumCode'])) {
            $params['mediumCode'] = $queryParams['mediumCode'];
        }

        if (isset($queryParams['isActive']) && ($queryParams['isActive'] == '0' || $queryParams['isActive'] == '1')) {
            $params['isActive'] = $queryParams['isActive'];
        }

        $params['forceCache'] = true;
        $params['cacheTime'] = \common\components\caching\base\Cache::CACHE_FOR_1HR;

        $recordCountParams = $params;
        $recordCountParams['countOnly'] = true;
        $recordCountAll = \common\models\SubjectExpert::getSubjectExpertSubjecAndMediumtWise($studyCenterCode, $regionalCenterCode, $recordCountParams);
        $pages = new \yii\data\Pagination(['totalCount' => $recordCountAll, 'pageSize' => \Yii::$app->params['paginationLimit']]);

        $params['offset'] = $pages->offset;
        $params['limit'] = $pages->limit;

        $records = \common\models\SubjectExpert::getSubjectExpertSubjecAndMediumtWise($studyCenterCode, $regionalCenterCode, $params);
        // echo "<pre>";
        // print_r($records);die;
        return $this->render('subject-expert-subject-and-medium-wise.php', [
            'records' =>  $records,
            'pages' =>  $pages
        ]);
    }

    public function actionSubjectExpertNameReport($studyCenterCode = null)
    {
        if (!Yii::$app->user->can(AuthItem::SUBJECT_EXPERT_NAME_REPORT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);

        $studyCenterCode = null;

        if (Yii::$app->user->hasStudyCenterRole()) {
            if ($userConnectionModel == NULL || empty($userConnectionModel['study_center_id'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }

            $studyCenterId = $userConnectionModel['study_center_id'];
            $studyCenterModel = \common\models\StudyCenter::findById($studyCenterId);
            //print_r($studyCenterModel);die;
            $studyCenterCode = $studyCenterModel['code'];
        }

        $queryParams = Yii::$app->request->queryParams;
        $params = [];

        if (isset($queryParams['studyCenterCode']) && !empty($queryParams['studyCenterCode'])) {
            $studyCenterCode = $queryParams['studyCenterCode'];
        }

        if (isset($queryParams['subjectCode']) && !empty($queryParams['subjectCode'])) {
            $params['subjectCode'] = $queryParams['subjectCode'];
        }

        if (isset($queryParams['mediumCode']) && !empty($queryParams['mediumCode'])) {
            $params['mediumCode'] = $queryParams['mediumCode'];
        }

        if (isset($queryParams['isActive']) && ($queryParams['isActive'] == '0' || $queryParams['isActive'] == '1')) {
            $params['isActive'] = $queryParams['isActive'];
        }

        $params['forceCache'] = true;
        $params['cacheTime'] = \common\components\caching\base\Cache::CACHE_FOR_1HR;

        $recordCountParams = $params;
        $recordCountParams['countOnly'] = true;
        $recordCountAll = \common\models\SubjectExpert::getSubjectExpertNameSubjectWise($studyCenterCode, $recordCountParams);
        $pages = new \yii\data\Pagination(['totalCount' => $recordCountAll, 'pageSize' => \Yii::$app->params['paginationLimit']]);

        $params['offset'] = $pages->offset;
        $params['limit'] = $pages->limit;

        $records = \common\models\SubjectExpert::getSubjectExpertNameSubjectWise($studyCenterCode, $params);
        // echo "<pre>";
        // print_r($records);die;
        return $this->render('subject-expert-name.php', [
            'records' =>  $records,
            'pages' =>  $pages
        ]);
    }

    public function actionTmaStatusReport()
    {
        if (!Yii::$app->user->can(AuthItem::TMA_STATUS_REPORT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        $this->layout = 'public-report';
        $queryParams = Yii::$app->request->queryParams;
        $params = [];

        if (isset($queryParams['regionalCode']) && !empty($queryParams['regionalCode'])) {
            $params['regionalCode'] = $queryParams['regionalCode'];
        }

        if (isset($queryParams['inTmaReceived']) && in_array($queryParams['inTmaReceived'], ['0', '1', '2', '3', '4', '5'])) {
            if ($queryParams['inTmaReceived'] == '0') {
                $params['isNullTMAReceived'] = true;
            } else {
                $params['inTmaReceived'] = $queryParams['inTmaReceived'];
            }
        }

        if (isset($queryParams['isTmaEvaluated']) && ($queryParams['isTmaEvaluated'] == '0' || $queryParams['isTmaEvaluated'] == '1')) {
            $params['isTmaEvaluated'] = $queryParams['isTmaEvaluated'];
        }
        if (isset($queryParams['isTmaAllocated']) && ($queryParams['isTmaAllocated'] == '0' || $queryParams['isTmaAllocated'] == '1' || $queryParams['isTmaAllocated'] == '2')) {
            $params['isTmaAllocated'] = $queryParams['isTmaAllocated'];
        }

        if (isset($queryParams['academicYearCode']) && !empty($queryParams['academicYearCode'])) {
            $params['academicYearCode'] = $queryParams['academicYearCode'];
        }

        $params['forceCache'] = true;
        $params['cacheTime'] = \common\components\caching\base\Cache::CACHE_FOR_1HR;

        $records = \common\models\StudentSubject::getTmaStatus($params);
        // echo "<pre>";
        // print_r($records);die;
        return $this->render('tma-status-report.php', [
            'records' =>  $records

        ]);
    }

    public function actionMergedPcpCentreReport()
    {
        if (!Yii::$app->user->can(AuthItem::MERGED_PCP_CENTRE_REPORT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);


        $regionalCenterCode = null;

        if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole()) {
            if ($userConnectionModel == NULL || empty($userConnectionModel['regional_code'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }

            $regionalCenterCode = $userConnectionModel['regional_code'];
        }

        $queryParams = Yii::$app->request->queryParams;
        $params = [];

        if (isset($queryParams['regionalCode']) && !empty($queryParams['regionalCode'])) {
            $regionalCenterCode = $queryParams['regionalCode'];
        }

        if (isset($queryParams['studyCenterCode']) && !empty($queryParams['studyCenterCode'])) {
            $params['studyCenterCode'] = $queryParams['studyCenterCode'];
        }

        if (isset($queryParams['courseCode']) && !empty($queryParams['courseCode'])) {
            $params['courseCode'] = $queryParams['courseCode'];
        }

        $params['forceCache'] = true;
        $params['cacheTime'] = \common\components\caching\base\Cache::CACHE_FOR_1HR;

        $recordCountParams = $params;
        $recordCountParams['countOnly'] = true;
        $recordCountAll = \common\models\PcpStudyCentreAllocation::getMergedPcpCentre($regionalCenterCode, $recordCountParams);
        $pages = new \yii\data\Pagination(['totalCount' => $recordCountAll, 'pageSize' => \Yii::$app->params['paginationLimit']]);

        $params['offset'] = $pages->offset;
        $params['limit'] = $pages->limit;

        $records = \common\models\PcpStudyCentreAllocation::getMergedPcpCentre($regionalCenterCode, $params);
        // echo "<pre>";
        // print_r($records);die;
        return $this->render('merged-pcp-centre-report.php', [
            'records' =>  $records,
            'pages' =>  $pages
        ]);
    }

    public function actionMergedPcpCentreNameReport($studyCenterCode, $courseCode, $aiName)
    {

        $queryParams = Yii::$app->request->queryParams;
        $params = [];

        $params['forceCache'] = true;
        $params['cacheTime'] = \common\components\caching\base\Cache::CACHE_FOR_1HR;

        $recordCountParams = $params;
        $recordCountParams['countOnly'] = true;
        $recordCountAll = \common\models\PcpStudyCentreAllocation::getMergedPcpCentreName($studyCenterCode, $courseCode, $recordCountParams);
        $pages = new \yii\data\Pagination(['totalCount' => $recordCountAll, 'pageSize' => \Yii::$app->params['paginationLimit']]);

        $params['offset'] = $pages->offset;
        $params['limit'] = $pages->limit;

        $records = \common\models\PcpStudyCentreAllocation::getMergedPcpCentreName($studyCenterCode, $courseCode, $params);
        // echo "<pre>";
        // print_r($records);die;
        return $this->render('merged-pcp-centre-name-report.php', [
            'records' =>  $records,
            'pages' =>  $pages,
            'aiName' => $aiName
        ]);
    }

    public function actionStudentAndSubjectExpertReportRegionalWise($regionalCenterCode = null)
    {
        
        if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasDevRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $queryParams = Yii::$app->request->queryParams;
        $params = [];

        if (isset($queryParams['regionalCode']) && !empty($queryParams['regionalCode'])) {
            $params['regionalCode'] = $queryParams['regionalCode'];
        }

        if (isset($queryParams['subjectCode']) && !empty($queryParams['subjectCode'])) {
            $params['subjectCode'] = $queryParams['subjectCode'];
        }

        if (isset($queryParams['tmaMediumCode']) && !empty($queryParams['tmaMediumCode'])) {
            $params['tmaMediumCode'] = $queryParams['tmaMediumCode'];
        }
        if (isset($queryParams['tmaAllocationStatus']) && !empty($queryParams['tmaAllocationStatus'])) {
            $params['tmaAllocationStatus'] = $queryParams['tmaAllocationStatus'];
        }
        $records = [];

        if (!empty($queryParams)) {
            if (empty($params['regionalCode'])) {
                throw new \components\exceptions\AppException("Select a Regional Center.");
            }
        }
        if (!empty($params['regionalCode'])) {
            $recordCountParams = $params;
            $recordCountParams['countOnly'] = true;
            $recordCountAll = \common\models\StudentSubject::getStudentAndSubjectExpertDataRegionWise($recordCountParams);
            // $pages = new \yii\data\Pagination(['totalCount' => $recordCountAll, 'pageSize' => \Yii::$app->params['paginationLimit']]);

            // $params['offset'] = $pages->offset; 
            // $params['limit'] = $pages->limit;

            $records = \common\models\StudentSubject::getStudentAndSubjectExpertDataRegionWise($params);
        }


        // echo "<pre>";
        // print_r($records);die;
        return $this->render('student-and-subject-expert-report-regional-wise.php', [
            'records' =>  $records,
            // 'regionalCenterCode' => $regionalCenterCode
            // 'pages' =>  $pages
        ]);
    }

    public function actionStudentAndSubjectExpertReport($regionalCenterCode = null)
    {        
        $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);


        //$regionalCenterCode = null;
        $studyCenterCode = null;

        if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole()) {
            if ($userConnectionModel == NULL || empty($userConnectionModel['regional_code'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }

            $regionalCenterCode = $userConnectionModel['regional_code'];
        }

        if (Yii::$app->user->hasStudyCenterRole()) {
            if ($userConnectionModel == NULL || empty($userConnectionModel['study_center_id'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }

            $studyCenterId = $userConnectionModel['study_center_id'];
            $studyCenterModel = \common\models\StudyCenter::findById($studyCenterId);
            //print_r($studyCenterModel);die;
            $studyCenterCode = $studyCenterId;
            $regionalCenterCode = $studyCenterModel['regional_center_code'];
        }

        // if (Yii::$app->user->hasStudyCenterRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }

        $queryParams = Yii::$app->request->queryParams;
        $params = [];

        if (isset($queryParams['regionalCode']) && !empty($queryParams['regionalCode'])) {
            $regionalCenterCode = $queryParams['regionalCode'];
        }

        if (isset($queryParams['studyCenterCode']) && !empty($queryParams['studyCenterCode'])) {
            $studyCenterCode = $queryParams['studyCenterCode'];
        }

        if (isset($queryParams['subjectCode']) && !empty($queryParams['subjectCode'])) {
            $params['subjectCode'] = $queryParams['subjectCode'];
        }

        if (isset($queryParams['tmaMediumCode']) && !empty($queryParams['tmaMediumCode'])) {
            $params['tmaMediumCode'] = $queryParams['tmaMediumCode'];
        }
        if (isset($queryParams['tmaAllocationStatus']) && !empty($queryParams['tmaAllocationStatus'])) {
            $params['tmaAllocationStatus'] = $queryParams['tmaAllocationStatus'];
        }
        $records = [];

        if (!empty($queryParams)) {
            if (empty($regionalCenterCode)) {
                throw new \components\exceptions\AppException("Select a Regional Center.");
            }
            // if(!empty($regionalCenterCode) && empty($studyCenterCode)){
            //     throw new \components\exceptions\AppException("Select a Study Center.");
            // }

        }
        if ((!empty($regionalCenterCode) && !empty($studyCenterCode))) {
            $recordCountParams = $params;
            $recordCountParams['countOnly'] = true;
            $recordCountAll = \common\models\StudentSubject::getStudentAndSubjectExpertData($regionalCenterCode, $studyCenterCode, $recordCountParams);
            // $pages = new \yii\data\Pagination(['totalCount' => $recordCountAll, 'pageSize' => \Yii::$app->params['paginationLimit']]);

            // $params['offset'] = $pages->offset; 
            // $params['limit'] = $pages->limit;

            $records = \common\models\StudentSubject::getStudentAndSubjectExpertData($regionalCenterCode, $studyCenterCode, $params);
        }


        // echo "<pre>";
        // print_r($records);die;
        return $this->render('student-and-subject-expert-report.php', [
            'records' =>  $records,
            'regionalCenterCode' => $regionalCenterCode
            // 'pages' =>  $pages
        ]);
    }

    public function actionAggregateTmaUploadReport()
    {

        if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasDevRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $queryParams = Yii::$app->request->queryParams;
        $params = [];

        if (isset($queryParams['regionalCode']) && !empty($queryParams['regionalCode'])) {
            $params['regionalCode'] = $queryParams['regionalCode'];
        }

        if (isset($queryParams['tmaAllocationStatus']) && !empty($queryParams['tmaAllocationStatus'])) {
            $params['tmaAllocationStatus'] = $queryParams['tmaAllocationStatus'];
        }

        $records = [];

        $records = \common\models\StudentSubject::getAllocatedAndUnallocatedDataRegionWise($params);

        // echo "<pre>";
        // print_r($records);die;
        return $this->render('allocated-and-unallocated-report-regional-wise.php', [
            'records' =>  $records,

        ]);
    }

    public function actionAggregateTmaUploadReportAiWise($regionalCenterCode = null)
    {
        $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
        if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole()) {
            if ($userConnectionModel == NULL || empty($userConnectionModel['regional_code'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }

            $regionalCenterCode = $userConnectionModel['regional_code'];
        }

        $queryParams = Yii::$app->request->queryParams;
        $params = [];

        if (isset($queryParams['regionalCode']) && !empty($queryParams['regionalCode'])) {
            $regionalCenterCode = $queryParams['regionalCode'];
        }

        if (isset($queryParams['studyCenterCode']) && !empty($queryParams['studyCenterCode'])) {
            $params['studyCenterCode'] = $queryParams['studyCenterCode'];
        }

        if (isset($queryParams['tmaAllocationStatus']) && !empty($queryParams['tmaAllocationStatus'])) {
            $params['tmaAllocationStatus'] = $queryParams['tmaAllocationStatus'];
        }

        $records = [];

        $records = \common\models\StudentSubject::getAggregateTmaUploadReportAiWise($regionalCenterCode, $params);

        // echo "<pre>";
        // print_r($records);die;
        return $this->render('aggregate-tma-upload-report-ai-wise.php', [
            'records' =>  $records,
            'regionalCenterCode' => $regionalCenterCode
        ]);
    }

    public function actionSubjectExpertAndStudentNameTmaReport()
    {
        if (!Yii::$app->user->can(AuthItem::SUBJECT_EXPERT_AND_STUDENT_NAME_TMA_REPORT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);

        $regionalCenterCode = null;
        $studyCenterCode = null;

        if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole()) {
            if ($userConnectionModel == NULL || empty($userConnectionModel['regional_code'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }

            $regionalCenterCode = $userConnectionModel['regional_code'];
        }

        if (Yii::$app->user->hasStudyCenterRole()) {
            if ($userConnectionModel == NULL || empty($userConnectionModel['study_center_id'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }

            $studyCenterId = $userConnectionModel['study_center_id'];
            $studyCenterModel = \common\models\StudyCenter::findById($studyCenterId);
            //print_r($studyCenterModel);die;
            $studyCenterCode = $studyCenterId;
            $regionalCenterCode = $studyCenterModel['regional_center_code'];
        }

        $queryParams = Yii::$app->request->queryParams;
        $params = [];

        if (isset($queryParams['regionalCode']) && !empty($queryParams['regionalCode'])) {
            $regionalCenterCode = $queryParams['regionalCode'];
        }

        if (isset($queryParams['studyCenterCode']) && !empty($queryParams['studyCenterCode'])) {
            $studyCenterCode = $queryParams['studyCenterCode'];
        }

        if (isset($queryParams['subjectCode']) && !empty($queryParams['subjectCode'])) {
            $params['subjectCode'] = $queryParams['subjectCode'];
        }

        if (isset($queryParams['tmaMediumCode']) && !empty($queryParams['tmaMediumCode'])) {
            $params['tmaMediumCode'] = $queryParams['tmaMediumCode'];
        }

        if (isset($queryParams['tmaEvaluationStatus']) && in_array($queryParams['tmaEvaluationStatus'], ['0', '1'])) {
            $params['isTmaEvaluated'] = $queryParams['tmaEvaluationStatus'];
        }

        $records = [];

        $recordCountParams = $params;
        $recordCountParams['countOnly'] = true;
        $recordCountAll = \common\models\StudentSubject::getSubjectExpertAndStudentName($regionalCenterCode, $studyCenterCode, $recordCountParams);
        $pages = new \yii\data\Pagination(['totalCount' => $recordCountAll, 'pageSize' => \Yii::$app->params['paginationLimit']]);

        $params['offset'] = $pages->offset;
        $params['limit'] = $pages->limit;

        $records = \common\models\StudentSubject::getSubjectExpertAndStudentName($regionalCenterCode, $studyCenterCode, $params);

        // echo "<pre>";
        // print_r($records);die;
        return $this->render('subject-expert-and-student-name-tma-report.php', [
            'records' =>  $records,
            'regionalCenterCode' => $regionalCenterCode,
            'studyCenterCode' => $studyCenterCode,
            'pages' =>  $pages
        ]);
    }

    // public function actionSubjectAndSubjectExpertNameReportStudentWise()
    // {
    //     if (!Yii::$app->user->can(AuthItem::SUBJECT_AND_SUBJECT_EXPERT_NAME_REPORT_STUDENT_WISE)) {
    //         throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
    //     }
    //     $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);

    //     $regionalCenterCode = null;
    //     $studyCenterCode = null;

    //     if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole()) {
    //         if ($userConnectionModel == NULL || empty($userConnectionModel['regional_code'])) {
    //             throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
    //         }

    //         $regionalCenterCode = $userConnectionModel['regional_code'];
    //     }

    //     if (Yii::$app->user->hasStudyCenterRole()) {
    //         if ($userConnectionModel == NULL || empty($userConnectionModel['study_center_id'])) {
    //             throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
    //         }

    //         $studyCenterId = $userConnectionModel['study_center_id'];
    //         $studyCenterModel = \common\models\StudyCenter::findById($studyCenterId);
    //         //print_r($studyCenterModel);die;
    //         $studyCenterCode = $studyCenterId;
    //         $regionalCenterCode = $studyCenterModel['regional_center_code'];
    //     }

    //     $queryParams = Yii::$app->request->queryParams;
    //     $params = [];


    //     if (isset($queryParams['regionalCode']) && !empty($queryParams['regionalCode'])) {
    //         $regionalCenterCode = $queryParams['regionalCode'];
    //     }

    //     if (isset($queryParams['studyCenterCode']) && !empty($queryParams['studyCenterCode'])) {
    //         $studyCenterCode = $queryParams['studyCenterCode'];
    //     }

    //     if (isset($queryParams['subjectCode']) && !empty($queryParams['subjectCode'])) {
    //         $params['subjectCode'] = $queryParams['subjectCode'];
    //     }

    //     if (isset($queryParams['SubjectExpertName']) && !empty($queryParams['SubjectExpertName'])) {
    //         $params['SubjectExpertName'] = $queryParams['SubjectExpertName'];
    //     }

    //     if (isset($queryParams['enrollmentNumber']) && !empty($queryParams['enrollmentNumber'])) {
    //         $params['enrollmentNumber'] = $queryParams['enrollmentNumber'];
    //     }

    //     $records = [];

    //     $recordCountParams = $params;
    //     $recordCountParams['countOnly'] = true;
    //     $recordCountAll = \common\models\Student::getSubjectAndSubjectExpertNameStudentWise($regionalCenterCode, $studyCenterCode, $recordCountParams);
    //     $pages = new \yii\data\Pagination(['totalCount' => $recordCountAll, 'pageSize' => \Yii::$app->params['paginationLimit']]);

    //     $params['offset'] = $pages->offset;
    //     $params['limit'] = $pages->limit;

    //     $records = \common\models\Student::getSubjectAndSubjectExpertNameStudentWise($regionalCenterCode, $studyCenterCode, $params);

    //     // echo "<pre>";
    //     // print_r($records);die;
    //     return $this->render('subject-and-subject-expert-name-student-wise.php', [
    //         'records' =>  $records,
    //         'regionalCenterCode' => $regionalCenterCode,
    //         'studyCenterCode' => $studyCenterCode,
    //         'pages' =>  $pages
    //     ]);
    // }

    public function actionTmaAllocationAndEvaluationStatusReport()
    {
        if ((!Yii::$app->user->isGuest) && (!Yii::$app->user->can(AuthItem::TMA_ALLOCATION_AND_EVALUATION_STATUS_REPORT))) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $this->layout = "public-report";
        ini_set("memory_limit", "-1");
        set_time_limit(0);

        $regionalCenterCode = null;
        if ((!Yii::$app->user->isGuest) && !empty(Yii::$app->user->id)) {
            $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);

            if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole()) {
                if ($userConnectionModel == NULL || empty($userConnectionModel['regional_code'])) {
                    throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
                }
                $regionalCenterCode = $userConnectionModel['regional_code'];
            }
        }


        $records = [];
        $pages = new \yii\data\Pagination(['totalCount' => 0, 'pageSize' => \Yii::$app->params['paginationLimit']]);
        $queryParams = Yii::$app->request->queryParams;
        if (!empty($queryParams)) {
            $params = [];

            if (isset($queryParams['regionalCode']) && !empty($queryParams['regionalCode'])) {
                $regionalCenterCode = $queryParams['regionalCode'];
            }

            if (!empty($queryParams) && (empty($queryParams['academicYearCode']) || empty($queryParams['blockCode']))) {
                throw new \components\exceptions\AppException("Academic Year and Block can't be empty.");
            }
            $blockData = \common\models\BlockDate::getBlockAndAcademicYear($queryParams);
            if (empty($blockData)) {
                throw new \components\exceptions\AppException("No Data Found For This Academic Year and Block");
            }
            $params['offset'] = $pages->offset;
            $params['limit'] = $pages->limit;

            $params['forceCache'] = true;
            $params['cacheTime'] = \common\components\caching\base\Cache::CACHE_FOR_1HR;

            $records = \common\models\Student::getTmaAllocationAndEvaluationStatusReport($regionalCenterCode, $params, $blockData);
            $recordCountAll = count($records);
            $pages = new \yii\data\Pagination(['totalCount' => $recordCountAll, 'pageSize' => \Yii::$app->params['paginationLimit']]);

            
        }
        return $this->render('tma-allocation-and-evaluation-status-report.php', [
            'records' =>  $records,
            'regionalCenterCode' => $regionalCenterCode,
            'pages' =>  $pages,
            'queryParam' => $queryParams
        ]);
    }

    public function actionTmaAllocationAndEvaluationStatusReportAiWise($regionalCenterCode = null)
    {
        $this->layout = "public-report";
        ini_set("memory_limit", "-1");
        set_time_limit(0);

        $studyCenterCode = null;

        if (!empty(Yii::$app->user->id)) {
            $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);

            if (Yii::$app->user->hasStudyCenterRole()) {
                if ($userConnectionModel == NULL || empty($userConnectionModel['study_center_id'])) {
                    throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
                }

                $studyCenterId = $userConnectionModel['study_center_id'];
                $studyCenterModel = \common\models\StudyCenter::findById($studyCenterId);
                $studyCenterCode = $studyCenterModel['code'];
                $regionalCenterCode = $studyCenterModel['regional_center_code'];
            }
        }

        $queryParams = Yii::$app->request->queryParams;
        
        $params = [];

        if (isset($queryParams['regionalCode']) && !empty($queryParams['regionalCode'])) {
            $regionalCenterCode = $queryParams['regionalCode'];
        }

        if (isset($queryParams['studyCenterCode']) && !empty($queryParams['studyCenterCode'])) {
            $studyCenterCode = $queryParams['studyCenterCode'];
        }

        if (!empty($queryParams) && (empty($queryParams['academicYearCode']) || empty($queryParams['blockCode']))) {
            throw new \components\exceptions\AppException("Academic Year and Block can't be empty.");
        }

        $blockData = \common\models\BlockDate::getBlockAndAcademicYear($queryParams);

        $records = [];

        $recordCountParams = $params;
        $recordCountParams['countOnly'] = true;
        $recordCountAll = \common\models\Student::getTmaAllocationAndEvaluationStatusReportAiWise($regionalCenterCode, $studyCenterCode, $recordCountParams, $blockData);
        $pages = new \yii\data\Pagination(['totalCount' => $recordCountAll, 'pageSize' => \Yii::$app->params['paginationLimit']]);

        $params['offset'] = $pages->offset; 
        $params['limit'] = $pages->limit;

        $records = \common\models\Student::getTmaAllocationAndEvaluationStatusReportAiWise($regionalCenterCode, $studyCenterCode, $params, $blockData);

        return $this->render('tma-allocation-and-evaluation-status-report-ai-wise.php', [
            'records' =>  $records,
            'regionalCenterCode' => $regionalCenterCode,
            'studyCenterCode' => $studyCenterCode,
            'pages' =>  $pages,
            
        ]);
    }

    public function actionSubjectExpertWiseTmaAllocationReport()
    {
        if (!Yii::$app->user->can(AuthItem::SUBJECT_EXPERT_WISE_TMA_ALLOCATION_REPORT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);

        $regionalCenterCode = null;
        $studyCenterCode = null;

        if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole()) {
            if ($userConnectionModel == NULL || empty($userConnectionModel['regional_code'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }

            $regionalCenterCode = $userConnectionModel['regional_code'];
        }

        if (Yii::$app->user->hasStudyCenterRole()) {
            if ($userConnectionModel == NULL || empty($userConnectionModel['study_center_id'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }

            $studyCenterId = $userConnectionModel['study_center_id'];
            $studyCenterModel = \common\models\StudyCenter::findById($studyCenterId);
            //print_r($studyCenterModel);die;
            $studyCenterCode = $studyCenterModel['code'];
            $regionalCenterCode = $studyCenterModel['regional_center_code'];
        }

        $queryParams = Yii::$app->request->queryParams;
        $params = [];

        if (isset($queryParams['regionalCode']) && !empty($queryParams['regionalCode'])) {
            $regionalCenterCode = $queryParams['regionalCode'];
        }

        if (isset($queryParams['studyCenterCode']) && !empty($queryParams['studyCenterCode'])) {
            $studyCenterCode = $queryParams['studyCenterCode'];
        }

        $records = [];

        $recordCountParams = $params;
        $recordCountParams['countOnly'] = true;
        $recordCountAll = \common\models\Student::getSubjectExpertWiseTmaAllocationReport($regionalCenterCode, $studyCenterCode, $recordCountParams);
        $pages = new \yii\data\Pagination(['totalCount' => $recordCountAll, 'pageSize' => \Yii::$app->params['paginationLimit']]);

        $params['offset'] = $pages->offset;
        $params['limit'] = $pages->limit;

        $records = \common\models\Student::getSubjectExpertWiseTmaAllocationReport($regionalCenterCode, $studyCenterCode, $params);

        return $this->render('subject-expert-wise-tma-allocation-report.php', [
            'records' =>  $records,
            'regionalCenterCode' => $regionalCenterCode,
            'studyCenterCode' => $studyCenterCode,
            'pages' =>  $pages
        ]);
    }

    public function actionAgeWiseStudents()
    {
        $this->layout = "public-report";
        return $this->render('age-wise-students', [
            // 'model' => $model,
            // 'reports' => $dataProvider,
            // 'pagination' => $model->pagination
        ]);
    }
    public function actionSocialCategoryWiseStudents()
    {
        $this->layout = "public-report";
        return $this->render('social-cat-wise-students', []);
    }

    public function actionDisabilityWiseStudents()
    {
        $this->layout = "public-report";
        return $this->render('disability-wise-students', []);
    }


    public function actionAiwiseSeatsAllocatedAndUtilizedReport()
    {
        //echo "hi";exit;
        $this->layout = "public-report";
        ini_set("memory_limit", "-1");
        set_time_limit(0);

        $regionalCenterCode = null;

        $records = [];
        $pages = new \yii\data\Pagination(['totalCount' => 0, 'pageSize' => \Yii::$app->params['paginationLimit']]);
        $queryParams = Yii::$app->request->queryParams;
        //print_r($queryParams);exit;
        if (!empty($queryParams)) {
            $params = [];

            if (isset($queryParams['regionalCenterCode']) && !empty($queryParams['regionalCenterCode'])) {
                $regionalCenterCode = $queryParams['regionalCenterCode'];
            }

            //             if(!empty($queryParams) && (empty($queryParams['academicYearCode']) || empty($queryParams['blockCode']))){
            //                 throw new \components\exceptions\AppException("Academic Year and Block can't be empty.");
            //             }

            if (isset($queryParams['academicYearCode']) && !empty($queryParams['academicYearCode'])) {
                $params['academicYearCode'] = $queryParams['academicYearCode'];
            }

            if (isset($queryParams['blockCode']) && !empty($queryParams['blockCode'])) {
                $params['blockCode'] = $queryParams['blockCode'];
            }

            if (isset($queryParams['studyCenterCode']) && !empty($queryParams['studyCenterCode'])) {
                $params['studyCenterCode'] = $queryParams['studyCenterCode'];
            }

            if (isset($queryParams['studyCenterState']) && !empty($queryParams['studyCenterState'])) {
                $params['studyCenterState'] = $queryParams['studyCenterState'];
            }

            if (isset($queryParams['studyCenterDistrict']) && !empty($queryParams['studyCenterDistrict'])) {
                $params['studyCenterDistrict'] = $queryParams['studyCenterDistrict'];
            }
            $records = [];

            $recordCountParams = $params;
            $recordCountParams['countOnly'] = true;

            $recordCountAll = \common\models\Student::getAiWiseSeatsAllocatedAndUtilizedReport($regionalCenterCode, $recordCountParams);

            $pages = new \yii\data\Pagination(['totalCount' => $recordCountAll, 'pageSize' => \Yii::$app->params['paginationLimit']]);

            $params['offset'] = $pages->offset;
            $params['limit'] = $pages->limit;
            $records = \common\models\Student::getAiWiseSeatsAllocatedAndUtilizedReport($regionalCenterCode, $params);
        }
        return $this->render('aiwise-seats-allocated-and-utilized-report.php', [
            'records' =>  $records,
            'regionalCenterCode' => $regionalCenterCode,
            'pages' =>  $pages,
            'queryParam' => $queryParams
        ]);
    }

    public function actionRcwiseSeatsAllocatedAndUtilizedReport()
    {
        $this->layout = "public-report";
        ini_set("memory_limit", "-1");
        set_time_limit(0);

        $regionalCenterCode = null;

        $queryParams = Yii::$app->request->queryParams;

        //  if (!empty($queryParams)) {
        $params = [];

        if (!empty($queryParams) && (empty($queryParams['academicYearCode']) || empty($queryParams['blockCode']))) {
            throw new \components\exceptions\AppException("Academic Year and Block can't be empty.");
        }

        if (isset($queryParams['academicYearCode']) && !empty($queryParams['academicYearCode'])) {
            $params['academicYearCode'] = $queryParams['academicYearCode'];
        }

        if (isset($queryParams['regionalCenterCode']) && !empty($queryParams['regionalCenterCode'])) {
            $regionalCenterCode = $queryParams['regionalCenterCode'];
        }

        //             if (isset($queryParams['streamCode']) && !empty($queryParams['streamCode'])) {
        //                $params['streamCode'] = $queryParams['streamCode'];
        //             }

        if (isset($queryParams['blockCode']) && !empty($queryParams['blockCode'])) {
            $params['blockCode'] = $queryParams['blockCode'];
        }

        $records = [];

        $recordCountParams = $params;
        $recordCountParams['countOnly'] = true;
        $recordCountAll = \common\models\Student::getRcWiseSeatsAllocatedAndUtilizedReport($regionalCenterCode, $recordCountParams);

        $pages = new \yii\data\Pagination(['totalCount' => $recordCountAll, 'pageSize' => \Yii::$app->params['paginationLimit']]);

        $params['offset'] = $pages->offset;
        $params['limit'] = $pages->limit;

        $params['forceCache'] = true;
        $params['cacheTime'] = \common\components\caching\base\Cache::CACHE_FOR_1HR;
        
        $records = \common\models\Student::getRcWiseSeatsAllocatedAndUtilizedReport($regionalCenterCode, $params);
        //    }

        return $this->render('rcwise-seats-allocated-and-utilized-report.php', [
            'records' =>  $records,
            'regionalCenterCode' => $regionalCenterCode,
            'pages' =>  $pages,
            'queryParam' => $queryParams
        ]);
    }

    public function actionDistrictwiseSeatsAllocatedAndUtilizedReport()
    {
        $this->layout = "public-report";
        ini_set("memory_limit", "-1");
        set_time_limit(0);

        $regionalCenterCode = null;

        $queryParams = Yii::$app->request->queryParams;

        $params = [];
        if (!isset($queryParams['academicYearCode'])) {
            $params['academicYearCode'] = \common\models\AcademicYear::getActiveAcademicYearCode(\common\models\Stream::STREAM_1CODE);
        } elseif (isset($queryParams['academicYearCode']) && !empty($queryParams['academicYearCode'])) {
            $params['academicYearCode'] = $queryParams['academicYearCode'];
        }

        if (isset($queryParams['regionalCenterCode']) && !empty($queryParams['regionalCenterCode'])) {
            $regionalCenterCode = $queryParams['regionalCenterCode'];
        }

        if (!isset($queryParams['streamCode'])) {
            $params['streamCode'] = \common\models\Stream::STREAM_1CODE;
        } elseif (isset($queryParams['streamCode']) && !empty($queryParams['streamCode'])) {
            $params['streamCode'] = $queryParams['streamCode'];
        }

        if (!isset($queryParams['blockCode'])) {
            $params['blockCode'] = \common\models\Block::getActiveBlock(\common\models\Stream::STREAM_1CODE);
        } elseif (isset($queryParams['blockCode']) && !empty($queryParams['blockCode'])) {
            $params['blockCode'] = $queryParams['blockCode'];
        }

        if (isset($queryParams['studyCenterState']) && !empty($queryParams['studyCenterState'])) {
            $params['studyCenterState'] = $queryParams['studyCenterState'];
        }

        if (isset($queryParams['studyCenterDistrict']) && !empty($queryParams['studyCenterDistrict'])) {
            $params['studyCenterDistrict'] = $queryParams['studyCenterDistrict'];
        }
        $records = [];

        $recordCountParams = $params;
        $recordCountParams['countOnly'] = true;
        $recordCountAll = \common\models\Student::getDistrictWiseSeatsAllocatedAndUtilizedReport($regionalCenterCode, $recordCountParams);

        $pages = new \yii\data\Pagination(['totalCount' => $recordCountAll, 'pageSize' => \Yii::$app->params['paginationLimit']]);

        $params['offset'] = $pages->offset;
        $params['limit'] = $pages->limit;
        $records = \common\models\Student::getDistrictWiseSeatsAllocatedAndUtilizedReport($regionalCenterCode, $params);

        return $this->render('districtwise-seats-allocated-and-utilized-report.php', [
            'records' =>  $records,
            'regionalCenterCode' => $regionalCenterCode,
            'pages' =>  $pages,
            'queryParam' => $queryParams
        ]);
    }

    public function actionSubjectWiseNumberOfStudentsReport()
    {
        throw new \components\exceptions\AppException('this report is closed for now');
        if ((!Yii::$app->user->isGuest) && (!Yii::$app->user->can(AuthItem::SUBJECT_WISE_NUMBER_OF_STUDENTS_REPORT))) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $this->layout = "public-report";
        $regionalCenterCode = null;
        
        if (!empty(Yii::$app->user->id)) {
            $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);

            if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole()) {
                if ($userConnectionModel == NULL || empty($userConnectionModel['regional_code'])) {
                    throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
                }

                $regionalCenterCode = $userConnectionModel['regional_code'];
            }
        }

        $queryParams = Yii::$app->request->queryParams;
        $params = [];

        if (isset($queryParams['regionalCode']) && !empty($queryParams['regionalCode'])) {
            $regionalCenterCode = $queryParams['regionalCode'];
        }

        if (isset($queryParams['isVocational']) && in_array($queryParams['isVocational'], ['0', '1'])) {
            $params['isVocational'] = $queryParams['isVocational'];
        }

        if (isset($queryParams['isPractical']) && in_array($queryParams['isPractical'], ['0', '1'])) {
            $params['isPractical'] = $queryParams['isPractical'];
        }

        if (isset($queryParams['blockCode']) && !empty($queryParams['blockCode'])) {
            $params['blockCode'] = $queryParams['blockCode'];
        }

        if (isset($queryParams['streamCode']) && !empty($queryParams['streamCode'])) {
            $params['streamCode'] = $queryParams['streamCode'];
        }

        if (isset($queryParams['academicYearCode']) && !empty($queryParams['academicYearCode'])) {
            $params['academicYearCode'] = $queryParams['academicYearCode'];
        }

        if (isset($queryParams['courseCode']) && !empty($queryParams['courseCode'])) {
            $params['courseCode'] = $queryParams['courseCode'];
        }

        if (isset($queryParams['subjectCode']) && !empty($queryParams['subjectCode'])) {
            $params['subjectCode'] = $queryParams['subjectCode'];
        }

        $records = [];

        $recordCountParams = $params;
        $recordCountParams['countOnly'] = true;
        $recordCountAll = \common\models\Student::getSubjectWiseNumberOfStudentsReport($regionalCenterCode, $recordCountParams);
        $pages = new \yii\data\Pagination(['totalCount' => $recordCountAll, 'pageSize' => \Yii::$app->params['paginationLimit']]);

        $params['offset'] = $pages->offset;
        $params['limit'] = $pages->limit;

        $params['forceCache'] = true;
        $params['cacheTime'] = \common\components\caching\base\Cache::CACHE_FOR_1HR;

        $records = \common\models\Student::getSubjectWiseNumberOfStudentsReport($regionalCenterCode, $params);

        return $this->render('subject-wise-number-of-students-report.php', [
            'records' =>  $records,
            'regionalCenterCode' => $regionalCenterCode,
            'pages' =>  $pages
        ]);
    }

    public function actionSubjectExpertWiseAndSubjectWiseNumberOfTmaAllocatedAndEvaluated()
    {
        ini_set("memory_limit", "-1");
        set_time_limit(0);
        
        $queryParams = Yii::$app->request->queryParams;
        $params = [];

        if (isset($queryParams['regionalCode']) && !empty($queryParams['regionalCode'])) {
            $params['regionalCode'] = $queryParams['regionalCode'];
        }

        if (isset($queryParams['studyCenterCode']) && !empty($queryParams['studyCenterCode'])) {
            $params['studyCenterCode'] = $queryParams['studyCenterCode'];
        }

        if (isset($queryParams['subjectCode']) && !empty($queryParams['subjectCode'])) {
            $params['subjectCode'] = $queryParams['subjectCode'];
        }

        if (isset($queryParams['blockCode']) && !empty($queryParams['blockCode'])) {
            $params['blockCode'] = $queryParams['blockCode'];
        }

        if (isset($queryParams['academicYearCode']) && !empty($queryParams['academicYearCode'])) {
            $params['academicYearCode'] = $queryParams['academicYearCode'];
        }
        
        $params['forceCache'] = true;
        $params['cacheTime'] = \common\components\caching\base\Cache::CACHE_FOR_1HR;

        $records = [];

        $recordCountParams = $params;
        $recordCountParams['countOnly'] = true;
        $recordCountAll = \common\models\Student::getSubjectExpertWiseAndSubjectWiseNumberOfTmaAllocatedAndEvaluated($recordCountParams);
        $pages = new \yii\data\Pagination(['totalCount' => $recordCountAll, 'pageSize' => \Yii::$app->params['paginationLimit']]);

        $params['offset'] = $pages->offset; 
        $params['limit'] = $pages->limit;

        $records = \common\models\Student::getSubjectExpertWiseAndSubjectWiseNumberOfTmaAllocatedAndEvaluated( $params);
       
        return $this->render('subject-expert-wise-and-subject-wise-number-of-tma-allocated-and-evaluated.php', [
                    'records' =>  $records,
                    'pages' =>  $pages
        ]);
    }

    public function actionSubjectExpertEvaluatedTmaOfOtherAi()
    {
        throw new \components\exceptions\AppException('this report is closed for now');
        ini_set("memory_limit", "-1");
        set_time_limit(0);

        $queryParams = Yii::$app->request->queryParams;
        $params = [];

        if (isset($queryParams['regionalCode']) && !empty($queryParams['regionalCode'])) {
            $params['regionalCode'] = $queryParams['regionalCode'];
        }

        if (isset($queryParams['studyCenterCode']) && !empty($queryParams['studyCenterCode'])) {
            $params['studyCenterCode'] = $queryParams['studyCenterCode'];
        }

        if (isset($queryParams['subjectCode']) && !empty($queryParams['subjectCode'])) {
            $params['subjectCode'] = $queryParams['subjectCode'];
        }

        if (isset($queryParams['blockCode']) && !empty($queryParams['blockCode'])) {
            $params['blockCode'] = $queryParams['blockCode'];
        }

        if (isset($queryParams['academicYearCode']) && !empty($queryParams['academicYearCode'])) {
            $params['academicYearCode'] = $queryParams['academicYearCode'];
        }

        $params['forceCache'] = true;
        $params['cacheTime'] = \common\components\caching\base\Cache::CACHE_FOR_1HR;

        $records = [];

        $recordCountParams = $params;
        $recordCountParams['countOnly'] = true;
        $recordCountAll = \common\models\Student::getSubjectExpertEvaluatedTmaOfOtherAI($recordCountParams);
        $pages = new \yii\data\Pagination(['totalCount' => $recordCountAll, 'pageSize' => \Yii::$app->params['paginationLimit']]);

        $params['offset'] = $pages->offset; 
        $params['limit'] = $pages->limit;

        $records = \common\models\Student::getSubjectExpertEvaluatedTmaOfOtherAI($params);
       
        return $this->render('subject-expert-evaluated-tma-of-other-ai.php', [
                    'records' =>  $records,
                    'pages' =>  $pages
        ]);
    }

    public function actionObeCentresUploadedDatesheetReport()
    {
        $this->layout = "public-report";
        $regionalCenterCode = null;

        $queryParams = Yii::$app->request->queryParams;

        //  if (!empty($queryParams)) {
        $params = [];

        if (isset($queryParams['academicYearCode']) && !empty($queryParams['academicYearCode'])) {
            $params['SCDAcademicYear'] = $queryParams['academicYearCode'];
            
        } else {
            $params['SCDAcademicYear'] = \common\models\AcademicYear::getActiveAcademicYearCode(\common\models\Stream::STREAM_1CODE);
        }

        if (isset($queryParams['regionalCenterCode']) && !empty($queryParams['regionalCenterCode'])) {
            $regionalCenterCode = $queryParams['regionalCenterCode'];
        }

        if (isset($queryParams['id']) && !empty($queryParams['id'])) {
            $params['id'] = $queryParams['id'];
        }

        $records = [];

        $recordCountParams = $params;
        $recordCountParams['countOnly'] = true;
        $recordCountAll = \common\models\StudyCenter::getOBEStudyCenterDatesheetUploadedList($regionalCenterCode, $recordCountParams);

        $pages = new \yii\data\Pagination(['totalCount' => $recordCountAll, 'pageSize' => \Yii::$app->params['paginationLimit']]);

        $params['offset'] = $pages->offset;
        $params['limit'] = $pages->limit;

        $params['forceCache'] = true;
        $params['cacheTime'] = \common\components\caching\base\Cache::CACHE_FOR_1HR;
        
        $records = \common\models\StudyCenter::getOBEStudyCenterDatesheetUploadedList($regionalCenterCode, $params);
        //    }

        return $this->render('obe-study-centre-upload-datesheet.php', [
            'records' =>  $records,
            'regionalCenterCode' => $regionalCenterCode,
            'pages' =>  $pages,
            'queryParam' => $queryParams
        ]);
    }

    // public function actionAiUploadedPcpScheduleRcWiseReport()
    // {
    //     $this->layout = "public-report";
    //     $regionalCenterCode = null;
    //     if (!Yii::$app->user->isGuest && !empty(Yii::$app->user->id)) {
    //         $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);

    //         if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole()) {
    //             if ($userConnectionModel == NULL || empty($userConnectionModel['regional_code'])) {
    //                 throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
    //             }
    //             $regionalCenterCode = $userConnectionModel['regional_code'];
    //         }
    //     }
        
    //     $records = [];
    //     $pages = new \yii\data\Pagination(['totalCount' => 0, 'pageSize' => \Yii::$app->params['paginationLimit']]);
    //     $queryParams = Yii::$app->request->queryParams;
        
    //     $params = [];

    //     if (isset($queryParams['regionalCenterCode']) && !empty($queryParams['regionalCenterCode'])) {
    //         $regionalCenterCode = $queryParams['regionalCenterCode'];
    //     }

    //     $params['offset'] = $pages->offset;
    //     $params['limit'] = $pages->limit;
    //     $params['forceCache'] = true;
    //     $params['cacheTime'] = \common\components\caching\base\Cache::CACHE_FOR_1HR;

    //     $records = \common\models\PcpBatch::getAiUploadedPcpScheduleRcWiseReport($regionalCenterCode, $params);
    //     $recordCountAll = count($records);
    //     $pages = new \yii\data\Pagination(['totalCount' => $recordCountAll, 'pageSize' => \Yii::$app->params['paginationLimit']]);
        
    //     return $this->render('ai-uploaded-pcp-schedule-rc-wise-report.php', [
    //         'records' =>  $records,
    //         'regionalCenterCode' => $regionalCenterCode,
    //         'pages' =>  $pages,
    //         'queryParam' => $queryParams
    //     ]);
    // }

    // public function actionAiUploadedPcpScheduleReport($regionalCenterCode = null, $courseCode = null)
    // {
    //     $this->layout = "public-report";
    //     ini_set("memory_limit", "-1");
    //     set_time_limit(0);

    //     $studyCenterCode = null;

    //     $queryParams = Yii::$app->request->queryParams;
        
    //     $params = [];

    //     if (isset($queryParams['regionalCenterCode']) && !empty($queryParams['regionalCenterCode'])) {
    //         $regionalCenterCode = $queryParams['regionalCenterCode'];
    //     }

    //     if (isset($queryParams['studyCenterCode']) && !empty($queryParams['studyCenterCode'])) {
    //         $studyCenterCode = $queryParams['studyCenterCode'];
    //     }

    //     if (!empty($queryParams) && (empty($queryParams['regionalCenterCode']))) {
    //         throw new \components\exceptions\AppException("Regional Code can't be empty.");
    //     }

    //     if (isset($courseCode) && !empty($courseCode)) {
    //         $params['courseCode'] = $courseCode;
    //     }

    //     $records = [];

    //     $recordCountParams = $params;
    //     $recordCountParams['countOnly'] = true;
    //     $recordCountAll = \common\models\PcpBatch::getAiUploadedPcpScheduleReport($regionalCenterCode, $studyCenterCode, $recordCountParams);
    //     $pages = new \yii\data\Pagination(['totalCount' => $recordCountAll, 'pageSize' => \Yii::$app->params['paginationLimit']]);

    //     $params['offset'] = $pages->offset; 
    //     $params['limit'] = $pages->limit;

    //     $records = \common\models\PcpBatch::getAiUploadedPcpScheduleReport($regionalCenterCode, $studyCenterCode, $params);

    //     return $this->render('ai-uploaded-pcp-schedule-report.php', [
    //         'records' =>  $records,
    //         'regionalCenterCode' => $regionalCenterCode,
    //         'studyCenterCode' => $studyCenterCode,
    //         'pages' =>  $pages,
            
    //     ]);
    // }

    public function actionGenerateAuthItemSql()
    {
        ini_set('memory_limit', '-1');
        ini_set('set_time_limit', 0);
        $rows = (new \yii\db\Query())
            ->select(['id', 'role_id'])
            ->from('user')
            ->limit(50000)
            ->all();
        $time = time();
        $notFound = [];
        $insertSQL = "insert into auth_assignment (item_name,user_id,created_on) values";
        foreach ($rows as $row) {
            $authItem = AuthItem::getAuthItemRoleMapping($row['role_id']);
            if (empty($authItem)) {
                $notFound[] = $row;
            }
            $insertSQL .= "('".$authItem."',".$row['id'].",$time),";
        }
        // echo '<pre>';print_r($notFound); die;
    }

    public function actionSubjectWiseMediumWiseAdmissionsReport()
    {
        $this->layout = "public-report";
        $queryParams = Yii::$app->request->queryParams;
        $params = [];

        if (isset($queryParams['regionalCode']) && !empty($queryParams['regionalCode'])) {
            $params['regionalCode'] = $queryParams['regionalCode'];
        }

        if (isset($queryParams['subjectCode']) && !empty($queryParams['subjectCode'])) {
            $params['subjectCode'] = $queryParams['subjectCode'];
        }

        if (isset($queryParams['mediumCode']) && !empty($queryParams['mediumCode'])) {
            $params['mediumCode'] = $queryParams['mediumCode'];
        }
        if (!isset($queryParams['streamCode'])) {
            $params['streamCode'] = \common\models\Stream::STREAM_1CODE;
        }elseif (isset($queryParams['streamCode']) && !empty($queryParams['streamCode'])) {
            $params['streamCode'] = $queryParams['streamCode'];
        }

        if (!isset($queryParams['blockCode'])) {
            $params['blockCode'] = \common\models\Block::getActiveBlock(\common\models\Stream::STREAM_1CODE);
        } elseif (isset($queryParams['blockCode']) && !empty($queryParams['blockCode'])) {
            $params['blockCode'] = $queryParams['blockCode'];
        }

        if (!isset($queryParams['academicYearCode'])) {
            $params['academicYearCode'] = \common\models\AcademicYear::getActiveAcademicYearCode(\common\models\Stream::STREAM_1CODE);
        } elseif (isset($queryParams['academicYearCode']) && !empty($queryParams['academicYearCode'])) {
            $params['academicYearCode'] = $queryParams['academicYearCode'];
        }

        $params['forceCache'] = true;
        $params['cacheTime'] = \common\components\caching\base\Cache::CACHE_FOR_1HR;

        $records = [];

        $recordCountParams = $params;
        $recordCountParams['countOnly'] = true;
        $recordCountAll = \common\models\Student::getSubjectWiseMediumWiseAdmissionsData($recordCountParams);
        $pages = new \yii\data\Pagination(['totalCount' => $recordCountAll, 'pageSize' => \Yii::$app->params['paginationLimit']]);

        $params['offset'] = $pages->offset; 
        $params['limit'] = $pages->limit;

        $records = \common\models\Student::getSubjectWiseMediumWiseAdmissionsData($params);
        return $this->render('subject-wise-medium-wise-admissions-report.php', [
            'records' =>  $records,
            'pages' =>  $pages,
            'srNo' => empty($params['offset']) ? 1 : ($params['offset'] + 1),
            'params' => $params
        ]);
    }

    public function actionExportCsvSubjectWiseMediumWiseAdmissions()
    {
        throw new \components\exceptions\AppException('this report is closed for now');
        try {
            $queryParams = Yii::$app->request->queryParams;
            $params = [];

            if (isset($queryParams['regionalCode']) && !empty($queryParams['regionalCode'])) {
                $params['regionalCode'] = $queryParams['regionalCode'];
            }
    
            if (isset($queryParams['subjectCode']) && !empty($queryParams['subjectCode'])) {
                $params['subjectCode'] = $queryParams['subjectCode'];
            }
    
            if (isset($queryParams['mediumCode']) && !empty($queryParams['mediumCode'])) {
                $params['mediumCode'] = $queryParams['mediumCode'];
            }
            if (!isset($queryParams['streamCode'])) {
                $params['streamCode'] = \common\models\Stream::STREAM_1CODE;
            }elseif (isset($queryParams['streamCode']) && !empty($queryParams['streamCode'])) {
                $params['streamCode'] = $queryParams['streamCode'];
            }
    
            if (!isset($queryParams['blockCode'])) {
                $params['blockCode'] = \common\models\Block::getActiveBlock(\common\models\Stream::STREAM_1CODE);
            } elseif (isset($queryParams['blockCode']) && !empty($queryParams['blockCode'])) {
                $params['blockCode'] = $queryParams['blockCode'];
            }
    
            if (!isset($queryParams['academicYearCode'])) {
                $params['academicYearCode'] = \common\models\AcademicYear::getActiveAcademicYearCode(\common\models\Stream::STREAM_1CODE);
            } elseif (isset($queryParams['academicYearCode']) && !empty($queryParams['academicYearCode'])) {
                $params['academicYearCode'] = $queryParams['academicYearCode'];
            }
            
            $dataReport = \common\models\Student::getSubjectWiseMediumWiseAdmissionsData($params);
            $filename = "Subject_Wise_Medium_Wise_Admissions_Report" . time() . ".csv";
            $headerFields = [
                0 => 'SR NO.',
                1 => 'ACADEMIC YEAR',
                2 => 'STREAM',
                3 => 'BLOCK',
                4 => 'COURSE',
                5 => 'SUBJECT',
                6 => 'MEDIUM',
                7 => 'TOTAL STUDENTS',
            ];
           
            $output = "";
            for ($f = 0; $f < count($headerFields); $f++) {
                $output .= '"' . $headerFields[$f] . '",';
            }

            $output .= "\r\n";
            if (!empty($dataReport)) {
                $count = 1;
                foreach ($dataReport as $data) {
                    $output .= '"' . $count++ . '",';
                    $output .= '"' . $data['academic_year_code'] . '",';
                    $output .= '"' . $data['streamName'] . '",';
                    $output .= '"' . $data['blockName'] . '",';
                    $output .= '"' . $data['course'] . '",';
                    $output .= '"' . $data['subjectCode'].'-'.$data['subjectName'] . '",';
                    $output .= '"' . $data['medium'] . '",';
                    $output .= '"' . $data['Totalstudents'] . '",';
                    $output .= "\r\n";
                }
            }

            $output .= "\r\n";
            $response = Yii::$app->getResponse();
            $response->setDownloadHeaders($filename);
            $response->content = $output;
        } catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    public function actionUserActivityReport()
    {

        if(!Yii::$app->user->can(AuthItem::USER_ACTIVITY_REPORT)) {
            throw new AppException(Yii::t('app', 'forbidden.access'));
        }
        
        $params = [];
        $queryParams = Yii::$app->request->queryParams;
        $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);

        if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole()) {
            if ($userConnectionModel == NULL || empty($userConnectionModel['regional_code'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }
            $params['regionalCode'] = $userConnectionModel['regional_code'];
        }

        if (isset($queryParams['regionalCode']) && !empty($queryParams['regionalCode'])) {
            $params['regionalCode'] = $queryParams['regionalCode'];
        }

        if (isset($queryParams['streamCode']) && !empty($queryParams['streamCode'])) {
            $params['streamCode'] = $queryParams['streamCode'];
        }

        if (isset($queryParams['blockCode']) && !empty($queryParams['blockCode'])) {
            $params['blockCode'] = $queryParams['blockCode'];
        }

        if (isset($queryParams['academicYearCode']) && !empty($queryParams['academicYearCode'])) {
            $params['academicYearCode'] = $queryParams['academicYearCode'];
        }

        if (isset($queryParams['studentActivityCreatedOnFromDate']) && !empty($queryParams['studentActivityCreatedOnFromDate'])) {
            $params['studentActivityCreatedOnFromDate'] = $queryParams['studentActivityCreatedOnFromDate'];
        }

        if (isset($queryParams['studentActivityCreatedOnToDate']) && !empty($queryParams['studentActivityCreatedOnToDate'])) {
            $params['studentActivityCreatedOnToDate'] = $queryParams['studentActivityCreatedOnToDate'];
        }

        if (isset($queryParams['username']) && !empty($queryParams['username'])) {
            $params['username'] = $queryParams['username'];
        }

        if (isset($queryParams['applicationType']) && !empty($queryParams['applicationType'])) {
            $params['applicationType'] = $queryParams['applicationType'];
        }

        $records = [];

        $recordCountParams = $params;
        $recordCountParams['countOnly'] = true;
        $pages = null;
        if ((isset($queryParams['academicYearCode']) && !empty($queryParams['academicYearCode'])) && (isset($queryParams['streamCode']) && !empty($queryParams['streamCode'])) && (isset($queryParams['blockCode']) && !empty($queryParams['blockCode']))) {
            
            $recordCountAll = \common\models\Student::getUserActivityData($recordCountParams);
            $pages = new \yii\data\Pagination(['totalCount' => $recordCountAll, 'pageSize' => \Yii::$app->params['paginationLimit']]);

            $params['offset'] = $pages->offset; 
            $params['limit'] = $pages->limit;

            $records = \common\models\Student::getUserActivityData($params);
        }

        return $this->render('user-activity-report.php', [
            'records' =>  $records,
            'pages' =>  $pages,
            'srNo' => empty($params['offset']) ? 1 : ($params['offset'] + 1),
            'params' => $params
        ]);
    }

    public function actionDrillDownUserActivityReport($dateofActivity, $userName, $applicationType)
    {
        if(!Yii::$app->user->can(AuthItem::USER_ACTIVITY_REPORT)) {
            throw new AppException(Yii::t('app', 'forbidden.access'));
        }
        $params = [];
        $queryParams = Yii::$app->request->queryParams;
        $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);

        if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole()) {
            if ($userConnectionModel == NULL || empty($userConnectionModel['regional_code'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }
            $params['regionalCode'] = $userConnectionModel['regional_code'];
        }

        if (isset($queryParams['regionalCode']) && !empty($queryParams['regionalCode'])) {
            $params['regionalCode'] = $queryParams['regionalCode'];
        }

        if (isset($queryParams['streamCode']) && !empty($queryParams['streamCode'])) {
            $params['streamCode'] = $queryParams['streamCode'];
        }

        if (isset($queryParams['blockCode']) && !empty($queryParams['blockCode'])) {
            $params['blockCode'] = $queryParams['blockCode'];
        }

        if (isset($queryParams['academicYearCode']) && !empty($queryParams['academicYearCode'])) {
            $params['academicYearCode'] = $queryParams['academicYearCode'];
        }

        $records = [];

        $recordCountParams = $params;
        $recordCountParams['countOnly'] = true;
        $pages = null;
        if ((isset($queryParams['academicYearCode']) && !empty($queryParams['academicYearCode'])) && (isset($queryParams['streamCode']) && !empty($queryParams['streamCode'])) && (isset($queryParams['blockCode']) && !empty($queryParams['blockCode']))) {
            
            $recordCountAll = \common\models\Student::getUserActivityDataOfStudent($recordCountParams, $dateofActivity, $userName, $applicationType);
            $pages = new \yii\data\Pagination(['totalCount' => $recordCountAll, 'pageSize' => \Yii::$app->params['paginationLimit']]);

            $params['offset'] = $pages->offset; 
            $params['limit'] = $pages->limit;

            $records = \common\models\Student::getUserActivityDataOfStudent($params, $dateofActivity, $userName, $applicationType);
        }

        return $this->render('drilldown-user-activity-report.php', [
            'records' =>  $records,
            'pages' =>  $pages,
            'srNo' => empty($params['offset']) ? 1 : ($params['offset'] + 1),
            'params' => $params
        ]);
    }

    /** 
     * testing code for ccavenue - comment/remove it after testing 
     * */ 
    public function actionTesting()
    {
        $accKey = 'ATIJ31LK95AW64JIWA';
        $encKey = '1D4EBFC380B43F5362580CA5D51E03A2';
        $testUrl = 'https://test.ccavenue.com/transaction/transaction.do?command=initiateTransaction';
        $data = [
            "tid"              =>       strtotime('now'),
            "merchant_id"      =>       3941811,
            "order_id"         =>       'ORD_'.strtotime('now'),
            "amount"           =>       1,
            "currency"         =>       'INR',
            "redirect_url"     =>       'https://sdmisadmin.nios.ac.in/auth/testing-response',
            "cancel_url"       =>       'https://sdmisadmin.nios.ac.in/auth/testing-cancel',
            "language"         =>       'EN',
        ];

        $merchant_data = '';
        foreach ($data as $key => $value){
            $merchant_data.=$key.'='.$value.'&';
        }

        $encRequest = $this->encrypt($merchant_data,$encKey);

        // echo '<form method="post" name="redirect" action="https://secure.ccavenue.com/transaction/transaction.do?command=initiateTransaction">';
        echo "<form method='post' name='redirect' action='$testUrl'>";
            echo "<input type='hidden' name='encRequest' value=$encRequest>";
            echo "<input type='hidden' name='access_code' value=$accKey>";
        echo '</form>';
        echo '<script language="javascript">document.redirect.submit();</script>';
    }

    public function actionTestingResponse(){

        list($dataSize, $decryptValues) = $this->processResponse(Yii::$app->request->post()) ;
        return $this->render('testing', [
            'dataSize' => $dataSize,
            'decryptValues' => $decryptValues,
        ]);
    }

    public function actionTestingCancel(){
        list($dataSize, $decryptValues) = $this->processResponse(Yii::$app->request->post()) ;
        return $this->render('testing', [
            'model' => $dataSize,
            'model' => $decryptValues,
        ]);
    }

    private function processResponse($post = null)
    {
        if(empty($post['encResp'])){
            return [[],[]];
        }
        $workingKey = '1D4EBFC380B43F5362580CA5D51E03A2';
        $encResponse=$post["encResp"];			//This is the response sent by the CCAvenue Server
        $rcvdString=$this->decrypt($encResponse,$workingKey);		//Crypto Decryption used as per the specified working key.
        $decryptValues=explode('&', $rcvdString);

        echo "<br><br>";
        echo $rcvdString;
        echo "<br><br>";
        echo "<pre>";
        print_r($decryptValues);
        echo "</pre>";

        $dataSize=sizeof($decryptValues);
        return [
            $dataSize,
            $decryptValues
        ];
    }

    // from integration kit 
    private function encrypt($plainText,$key)
    {
        $key = $this->hextobin(md5($key));
        $initVector = pack("C*", 0x00, 0x01, 0x02, 0x03, 0x04, 0x05, 0x06, 0x07, 0x08, 0x09, 0x0a, 0x0b, 0x0c, 0x0d, 0x0e, 0x0f);
        $openMode = openssl_encrypt($plainText, 'AES-128-CBC', $key, OPENSSL_RAW_DATA, $initVector);
        $encryptedText = bin2hex($openMode);
        return $encryptedText;
    }

    /*
    * from integration kit
    * @param1 : Encrypted String
    * @param2 : Working key provided by CCAvenue
    * @return : Plain String
    */
    function decrypt($encryptedText,$key)
    {
        $key = $this->hextobin(md5($key));
        $initVector = pack("C*", 0x00, 0x01, 0x02, 0x03, 0x04, 0x05, 0x06, 0x07, 0x08, 0x09, 0x0a, 0x0b, 0x0c, 0x0d, 0x0e, 0x0f);
        $encryptedText = $this->hextobin($encryptedText);
        $decryptedText = openssl_decrypt($encryptedText, 'AES-128-CBC', $key, OPENSSL_RAW_DATA, $initVector);
        return $decryptedText;
    }

    // from integration kit 
    private function hextobin($hexString) 
    { 
       $length = strlen($hexString); 
       $binString="";   
       $count=0; 
       while($count<$length) 
       {       
           $subString =substr($hexString,$count,2);           
           $packedString = pack("H*",$subString); 
           if ($count==0)
           {
               $binString=$packedString;
           }
           else 
           {
               $binString.=$packedString;
           } 
           
           $count+=2; 
       } 
        return $binString; 
    }

    public function actionLearnersReportForObeExam()
    {

        if(!Yii::$app->user->can(AuthItem::LEARNER_REPORT_FOR_OBE_EXAM)) {
            throw new AppException(Yii::t('app', 'forbidden.access'));
        }
        
        $params = [];
        $queryParams = Yii::$app->request->queryParams;
        $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);

        if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole()) {
            if ($userConnectionModel == NULL || empty($userConnectionModel['regional_code'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }
            $params['regionalCode'] = $userConnectionModel['regional_code'];
        }

        if (Yii::$app->user->hasStudyCenterRole()) {
            if ($userConnectionModel == NULL || empty($userConnectionModel['study_center_id'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }

            $params['studyCenterId'] = $userConnectionModel['study_center_id'];
            $studyCenterModel = \common\models\StudyCenter::findById($params['studyCenterId']);
            $params['regionalCode'] = $studyCenterModel['regional_center_code'];
        }

        if (isset($queryParams['regionalCode']) && !empty($queryParams['regionalCode'])) {
            $params['regionalCode'] = $queryParams['regionalCode'];
        }

        if (isset($queryParams['academicYearCode']) && !empty($queryParams['academicYearCode'])) {
            $params['academicYearCode'] = $queryParams['academicYearCode'];
        }

        if (isset($queryParams['courseCode']) && !empty($queryParams['courseCode'])) {
            $params['courseCode'] = $queryParams['courseCode'];
        }

        if (isset($queryParams['enrolmentNo']) && !empty($queryParams['enrolmentNo'])) {
            $params['enrolmentNo'] = $queryParams['enrolmentNo'];
        }

        if (isset($queryParams['studyCenterId']) && !empty($queryParams['studyCenterId'])) {
            $params['studyCenterId'] = $queryParams['studyCenterId'];
        }

        $records = [];

        $recordCountParams = $params;
        $recordCountParams['countOnly'] = true;
        $pages = null;
        if (isset($queryParams['academicYearCode']) && !empty($queryParams['academicYearCode'])) {
            $recordCountAll = \common\models\Student::getResultReportData($recordCountParams);
            $pages = new \yii\data\Pagination(['totalCount' => $recordCountAll, 'pageSize' => \Yii::$app->params['paginationLimit']]);

            $params['offset'] = $pages->offset; 
            $params['limit'] = $pages->limit;

            $records = \common\models\Student::getResultReportData($params);
        }
        
        return $this->render('result-report-stream5.php', [
            'records' =>  $records,
            'pages' =>  $pages,
            'srNo' => empty($params['offset']) ? 1 : ($params['offset'] + 1),
            'params' => $params
        ]);
    }

    public function actionExportLearnersReportForObeExam()
    {
        if(!Yii::$app->user->can(AuthItem::EXPORT_LEARNER_REPORT_FOR_OBE_EXAM)) {
            throw new AppException(Yii::t('app', 'forbidden.access'));
        }
        try {
            $queryParams = Yii::$app->request->queryParams;
            $params = [];
            $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);

            if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole()) {
                if ($userConnectionModel == NULL || empty($userConnectionModel['regional_code'])) {
                    throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
                }
                $params['regionalCode'] = $userConnectionModel['regional_code'];
            }

            if (Yii::$app->user->hasStudyCenterRole()) {
                if ($userConnectionModel == NULL || empty($userConnectionModel['study_center_id'])) {
                    throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
                }

                $params['studyCenterId'] = $userConnectionModel['study_center_id'];
                $studyCenterModel = \common\models\StudyCenter::findById($params['studyCenterId']);
                $params['regionalCode'] = $studyCenterModel['regional_center_code'];
            }

            if (isset($queryParams['regionalCode']) && !empty($queryParams['regionalCode'])) {
                $params['regionalCode'] = $queryParams['regionalCode'];
            }
    
            if (isset($queryParams['academicYearCode']) && !empty($queryParams['academicYearCode'])) {
                $params['academicYearCode'] = $queryParams['academicYearCode'];
            }
    
            if (isset($queryParams['courseCode']) && !empty($queryParams['courseCode'])) {
                $params['courseCode'] = $queryParams['courseCode'];
            }
    
            if (isset($queryParams['enrolmentNo']) && !empty($queryParams['enrolmentNo'])) {
                $params['enrolmentNo'] = $queryParams['enrolmentNo'];
            }
    
            if (isset($queryParams['studyCenterId']) && !empty($queryParams['studyCenterId'])) {
                $params['studyCenterId'] = $queryParams['studyCenterId'];
            }
            
            $dataReport = \common\models\Student::getResultReportData($params);
            $filename = "List_For_Learners_Report_For_Obe_Exam_" . time() . ".csv";
            $headerFields = [
                0 => 'SR NO.',
                1 => 'REGIONAL CENTRE',
                2 => 'AI CODE-NAME',
                3 => 'ACADEMIC YEAR',
                4 => 'COURSE',
                5 => 'ENROLLMENT NO',
            ];
           
            $output = "";
            for ($f = 0; $f < count($headerFields); $f++) {
                $output .= '"' . $headerFields[$f] . '",';
            }

            $output .= "\r\n";
            if (!empty($dataReport)) {
                $count = 1;
                foreach ($dataReport as $data) {
                    $output .= '"' . $count++ . '",';
                    $output .= '"' . $data['rcCode'] .'-'.$data['regionalName']. '",';
                    $output .= '"' . $data['aiCode'] .'-'.$data['aiName']. '",';
                    $output .= '"' . $data['academic_year_code'] . '",';
                    $output .= '"' . $data['courseName'] . '",';
                    $output .= '"' . $data['enrollNo'] . '",';
                    $output .= "\r\n";
                }
            }

            $output .= "\r\n";
            $response = Yii::$app->getResponse();
            $response->setDownloadHeaders($filename);
            $response->content = $output;
        } catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    public function actionDynamicReport()
    {
        $queryParams = Yii::$app->request->queryParams;
        if (isset($queryParams) && !empty($queryParams['repTitle'])) {
            $records = \common\models\DynamicReports::getDynamicReportData($queryParams['repTitle']);

            return $this->render('dynamic-report.php', [
                'records' =>  $records,
            ]);
        }
            
        return $this->render('enter-details-for-report.php');
    }
}
