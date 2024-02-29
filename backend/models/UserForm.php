<?php

namespace backend\models;

use Yii;
use common\models\User;
use common\models\caching\ModelCache;
use components\Helper;
use common\models\AuthItem;
use common\models\UserConnection;
/**
 * Description of UserForm
 *
 * @author Pawan
 */
class UserForm extends \yii\base\Model
{
    public $id;
    public $guid;
    public $username;
    public $email;
    public $password;
    public $verifypassword;
    public $firstname;
    public $lastname;
    public $status;
    public $mobile;
    
    public $role_id;
    
    public $exam_center_code;
    public $public_exam_center_code;
    public $regional_code;
    public $study_center_id;
    public $student_capacity;
    public $stream;
    public $is_overflow;
    public $co_ordinator_rc;
     public $updateProfile = false;
    
    const SCENARIO_USER_UPDATE = 'update';
    const SCENARIO_CHANGE_PASSWORD = 'changePassword';
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['firstname', 'lastname', 'username', 'email', 'status'], 'required'],
            [['password', 'verifypassword','role_id' ], 'required', 'except' => self::SCENARIO_USER_UPDATE],
            [['password', 'verifypassword'], 'required', 'on' => self::SCENARIO_CHANGE_PASSWORD],
            [['id', 'exam_center_code','regional_code','study_center_id', 'public_exam_center_code', 'student_capacity', 'is_overflow'], 'integer'],
            ['regional_code', 'required', 'when' => function ($model) {
                    return ($model->role_id == '4' 
                            || $model->role_id == '9' 
                            || $model->role_id == '10') ? TRUE : FALSE;
            },
            'whenClient' => "function (attribute, value) {
                return ($('#userform-role_id').val() == '4' 
                || $('#userform-role_id').val() == '9'
                || $('#userform-role_id').val() == '10') ? true : false;
            }"
            , 'except' => self::SCENARIO_USER_UPDATE],
                    
            ['co_ordinator_rc', 'required', 'when' => function ($model) {
                    return ($model->role_id == '36') ? TRUE : FALSE;
            },
            'whenClient' => "function (attribute, value) {
                return ($('#userform-role_id').val() == '36') ? true : false;
            }", 
                'except' => self::SCENARIO_USER_UPDATE],
                    
            ['exam_center_code', 'required', 'when' => function ($model) {
                return ($model->role_id == '3') ? TRUE : FALSE;
            }, 
            'whenClient' => "function (attribute, value) {
                return ($('#userform-role_id').val() == '3');
            }",'except' => self::SCENARIO_USER_UPDATE],
                    
            ['public_exam_center_code', 'required', 'when' => function ($model) {
                return ($model->role_id == '17') ? TRUE : FALSE;
            }, 
            'whenClient' => "function (attribute, value) {
                return ($('#userform-role_id').val() == '17');
            }",'except' => self::SCENARIO_USER_UPDATE],
                    
            ['study_center_id', 'required', 'when' => function ($model) {
                return ($model->role_id == '12') ? TRUE : FALSE;
            }, 
            'whenClient' => "function (attribute, value) {
                return ($('#userform-role_id').val() == '12');
            }",'except' => self::SCENARIO_USER_UPDATE],
            
            [['student_capacity', 'stream', 'is_overflow'], 'required', 'when' => function ($model) {
                return ($model->role_id == '34' || $model->role_id == '35') ? TRUE : FALSE;
            }, 
            'whenClient' => "function (attribute, value) {
                return ($('#userform-role_id').val() == '34' || $('#userform-role_id').val() == '35');
            }",'except' => self::SCENARIO_USER_UPDATE],
                    
            [['guid'], 'string', 'max' => 39],
            [['firstname', 'lastname'], 'string', 'max' => 255],
            ['username', 'string', 'min' => 4, 'max' => 50],
            [['mobile'], 'string', 'max' => 10],
            ['username', 'match', 'pattern' => '/^[a-zA-Z0-9_]+$/', 'message' => 'Username can only contain alphabets and numbers.'],
            ['email', 'email'],
            ['password', 'match', 'pattern' => Helper::passwordRegex(), 'message' => 'Password must be 8 character long, contain at least one lower and upper case character, one special character and a digit.'],
            [['verifypassword'], 'compare', 'compareAttribute' => 'password', 'skipOnEmpty' => false, 'message' => 'Verify Password should exactly match Password'],
            [['stream', 'co_ordinator_rc'], 'safe']
        ];
    }
    
//    public function beforeValidate()
//    {
//        $roleModel = \common\models\Role::findById($this->role_id);
//        if (isset($roleModel['name']) && $roleModel['name'] == \common\models\Role::ROLE_SUPERADMIN) {
//            $this->addError('role_id', 'Oops! You have selected invalid Role.');
//        }
//        return parent::beforeValidate();
//    }
    
    public function attributeLabels()
    {
        return [
            'role_id' => 'Role',
        ];
    }

    public function save()
    {
        $userId = (int) $this->id;
        $userGuid = $this->guid;
        $transaction = \Yii::$app->db->beginTransaction();
        try {
            if ($userId > 0) {
                $model = User::findByGuid($userGuid, ['id' => $userId, 'resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
                if ($model === NULL) {
                    throw new \components\exceptions\AppException("Oops! You trying to access user model doesn't exist.");
                }
            }
            else {
                $model = new User;
                $model->loadDefaultValues(TRUE);
            }

            if (!$model->saveUser($this->attributes)) {
                $this->addErrors($model->getErrors());
                return FALSE;
            }
            
            $this->id = $model->id;
            $this->guid = $model->guid;
            
        if (!$this->updateProfile) {
                if (!empty($this->role_id)) {

                    $auth = Yii::$app->authManager;
                    $userRoles = $auth->getRolesByUser($this->id);
                    $assignedRoles = (array_keys($userRoles));

                    $rolesToRevoke = array_diff($assignedRoles, $this->role_id);
                    $rolesToAdd = array_diff($this->role_id, $assignedRoles);

                    foreach ($rolesToRevoke as $key => $val) {
                        $auth->revoke($auth->getRole($val), $this->id);
                    }
                    foreach ($rolesToAdd as $key => $val) {
                        $auth->assign($val, $this->id);
                    }
                }
                UserConnection::deleteAll(['user_id' => $model->id]);
                $userArr['user_id'] = $model->id;
                if(!empty($this->regional_code)){
                    $userArr['regional_code'] = $this->regional_code;
                }
                
                if(!empty($this->exam_center_code)){
                    $userArr['exam_center_code'] = $this->exam_center_code;
                }
                
                if(!empty($this->public_exam_center_code)){
                    $userArr['exam_centre_id'] = $this->exam_centre_id;
                }
                
                if(!empty($this->study_center_id)){
                    $userArr['study_center_id'] = $this->study_center_id;
                }
                
                if(!empty($this->stream)){
                    $userArr['stream'] = $this->stream;
                }
                
                if(!empty($this->co_ordinator_rc)){
                    $userArr['co_ordinator_rc'] = $this->co_ordinator_rc;
                }
                
                (new UserConnection)->saveConnection($userArr);               
            }
//            if ($this->role_id == \common\models\Role::ROLE_REGIONALCENTER && !empty($this->regional_code)) {
//                //Delete Attach Role Before adding new Role
//                \common\models\UserConnection::deleteAll(['user_id' => $model->id]);
//                (new \common\models\UserConnection)->saveConnection(['user_id' => $model->id, 'regional_code' => $this->regional_code]);
//            }
//
//            if ($this->role_id == \common\models\Role::ROLE_EXAMCENTER && !empty($this->exam_center_code)) {
//                //Delete Attach Role Before adding new Role
//                \common\models\UserConnection::deleteAll(['user_id' => $model->id]);
//                (new \common\models\UserConnection)->saveConnection(['user_id' => $model->id, 'exam_center_code' => $this->exam_center_code]);
//            }
//            
//            if ($this->role_id == \common\models\Role::ROLE_PUBLIC_EXAM_CENTER && !empty($this->public_exam_center_code)) {
//                //Delete Attach Role Before adding new Role
//                \common\models\UserConnection::deleteAll(['user_id' => $model->id]);
//                (new \common\models\UserConnection)->saveConnection(['user_id' => $model->id, 'public_exam_center_code' => $this->public_exam_center_code]);
//            }

//            if (($this->role_id == \common\models\Role::ROLE_VERIFIER || $this->role_id == \common\models\Role::ROLE_MAKER 
//                    || $this->role_id == \common\models\Role::ROLE_RC_EXAMINATION 
//                    || $this->role_id == \common\models\Role::ROLE_STUDENT_ESERVICE_MAKER 
//                    || $this->role_id == \common\models\Role::ROLE_STUDENT_ESERVICE_VERIFIER
//                    || $this->role_id == \common\models\Role::ROLE_TOC_MANAGER
//                    || $this->role_id == \common\models\Role::ROLE_STUDENT_ESERVICE_VIEWER
//                     || $this->role_id == \common\models\Role::ROLE_STUDENT_ESERVICE_APPROVER
//                    || $this->role_id == \common\models\Role::ROLE_RESULT_CORRECTION_VE
//                    || $this->role_id == \common\models\Role::ROLE_SPOT_EVALUATION_CENTRE
//                    ) && !empty($this->regional_code)) {
//                //Delete Attach Role Before adding new Role
//                \common\models\UserConnection::deleteAll(['user_id' => $model->id]);
//                (new \common\models\UserConnection)->saveConnection(['user_id' => $model->id, 'regional_code' => $this->regional_code]);
//            }
            
//            if (($this->role_id == \common\models\Role::ROLE_STUDYCENTER || $this->role_id == \common\models\Role::ROLE_NODAL_CENTER) && !empty($this->study_center_id)) {
//                //Delete Attach Role Before adding new Role
//                \common\models\UserConnection::deleteAll(['user_id' => $model->id]);
//                (new \common\models\UserConnection)->saveConnection(['user_id' => $model->id, 'study_center_id' => $this->study_center_id]);
//            }
            
//            if (($this->role_id == \common\models\Role::ROLE_ADMISSION_VERIFIER || $this->role_id == \common\models\Role::ROLE_ADMISSION_APPROVER) && !empty($this->stream)) {
//                //Delete Attach Role Before adding new Role
//                \common\models\UserConnection::deleteAll(['user_id' => $model->id]);
//                $stream = implode(',', $this->stream);
//                (new \common\models\UserConnection)->saveConnection(['user_id' => $model->id, 'stream' => $stream]);
//            }
            
//            if (($this->role_id == \common\models\Role::ROLE_COORDINATOR)) {
//                //Delete Attach Role Before adding new Role
//                \common\models\UserConnection::deleteAll(['user_id' => $model->id]);
//                if(!empty($this->co_ordinator_rc)){
//                    foreach ($this->co_ordinator_rc as $key => $regionalCenter) {
//                        (new \common\models\UserConnection)->saveConnection(['user_id' => $model->id, 'regional_code' => $regionalCenter]);
//                    }
//                }
//            }

            $transaction->commit();
            return TRUE;
        }
        catch (\Exception $ex) {
            $transaction->rollBack();
            throw $ex;
        }
    }
     /**
     * Resets password.
     *
     * @return bool if password was reset.
     */
    public function resetPassword($guid)
    {
        $user = User::findByGuid($guid, [
            'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
        ]);      
        $user->password = $this->password;
        $user->setPassword($this->password);
        return $user->save(true);
    }
    
}
