<?php

namespace components\behaviors;

use Yii;
use common\models\caching\ModelCache;
use common\models\StudyCenter;
use yii\db\ActiveRecord;
use common\models\User;
use common\models\Student;
use common\models\LogUserActivity;
use common\models\StudentProfile;

/**
 * Description of LoginBehavior
 *
 * @author Pawan Kumar
 */
class LoginBehavior extends \yii\base\Behavior
{

    public $usernameAttribute = 'username';
    public $passwordAttribute = 'password';
    public $minutes = LogUserActivity::ACCOUNT_LOCKING_MINUTES;
    public $user;
    public $hasStudent = false;

    /**
     * @inheritdoc
     */
    public function init()
    {
        date_default_timezone_set('Asia/Kolkata');
        parent::init();
    }

    public function events()
    {
        return [
            ActiveRecord::EVENT_BEFORE_VALIDATE => 'beforeValidate',
            ActiveRecord::EVENT_AFTER_VALIDATE => 'afterValidate',
        ];
    }

    //Set User Before Validate
    public function beforeValidate()
    {
        if(isset($this->owner->hasStudentLogin)  && $this->owner->hasStudentLogin) {
            if(!empty($this->owner->username)){
                $this->user = Student::findByUsername($this->owner->username,['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
            }else{
                $params = [
                    'isActive' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
                    'isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO,
                    'dateOfBirth' => date('Y-m-d', strtotime($this->owner->date_of_birth)),
                    'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
                ];
                if(!empty($this->owner->reference_no)){
                    $params['referenceNo'] = $this->owner->reference_no;
                }
                if(!empty($this->owner->enrollment_no)){
                    $params['enrollmentNumber'] = $this->owner->enrollment_no;
                }
                $this->user = Student::findByKeys($params);
            }
            $this->hasStudent = true;
        }
        else {
            $this->user = User::findByUsername($this->owner->username);
        }
    }

    // Save User Login History
    public function afterValidate()
    {

        if (!empty($this->user)) {
            if (LogUserActivity::MAX_ATTEMPTS == $this->user->failed_attempt && $this->user->failed_timestamp > time()) {
                return false;
            }

            if ($this->owner->hasErrors($this->passwordAttribute)) {
                $this->saveLoginHistory(LogUserActivity::FAILED);
            } else if (!$this->owner->hasErrors($this->usernameAttribute) && !$this->owner->hasErrors($this->passwordAttribute)) {
                $this->saveLoginHistory(LogUserActivity::SUCCESS);
                return false;
            }
        }
        return true;
    }

    public function saveLoginHistory($status)
    {
        // return;
        $loginModel = new LogUserActivity();
        $loginModel->type = LogUserActivity::USER_LOGIN;
        if ($this->hasStudent) {
            $loginModel->student_id = $this->user->id;
        } else {
            $loginModel->user_id = $this->user->id;
        }
        $loginModel->ip_address = \components\Helper::GetUserIp();
        $loginModel->device_type = LogUserActivity::getDeviceType();
        $loginModel->useragent = Yii::$app->mobileDetect->getUserAgent();
        $loginModel->status = $status;
        $loginModel->save();
        // Yii::$app->session->set('lastLoginTime', $loginModel->created_on);
        $this->owner->ip_address = $loginModel->ip_address;
    }

    public function validateUserSession() {
        // return;
        if (!Yii::$app->user->isGuest) {
            // $loginUserActivity = LogUserActivity::find()->select(['id', 'created_on'])->where([
            //     'student_id' => Yii::$app->student->identity->id,'type' => LogUserActivity::USER_LOGIN])->orderBy(['id' => SORT_DESC])->limit(1)->one();
            if (Yii::$app->user->identity->last_login > Yii::$app->session->get('lastLoginTime')) {
                Yii::$app->user->logout();
                Yii::$app->response->redirect(['auth/login'])->send();
                Yii::$app->end();
            }
        }
    }

    public function validateStudentSession() {
        // return;
        if (!Yii::$app->student->isGuest) {
            $studentProfile = StudentProfile::find()->select(['id', 'last_login'])->where([
                'student_id' => Yii::$app->student->identity->id])->orderBy(['id' => SORT_DESC])->limit(1)->one();
            if (!$studentProfile || $studentProfile->last_login > Yii::$app->session->get('lastLoginTime')) {
                Yii::$app->student->logout();
                Yii::$app->response->redirect(['auth/login'])->send();
                Yii::$app->end();
            }
        }
    }

}
