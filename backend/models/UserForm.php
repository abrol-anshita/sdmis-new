<?php

namespace backend\models;

use Yii;
use common\models\User;
use common\models\caching\ModelCache;
use components\Helper;
use common\models\AuthItem;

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
    //public $public_exam_center_code;
    public $regional_code;
    public $study_center_id;
    public $student_capacity;
    public $stream;
    public $is_overflow;
    public $co_ordinator_rc;
    public $project_id;
    
    const SCENARIO_USER_UPDATE = 'update';
    const SCENARIO_CHANGE_PASSWORD = 'changePassword';
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['firstname', 'lastname', 'username', 'email', 'status'], 'required'],
            ['role_id', 'each', 'rule' => ['string']],
            [['password', 'verifypassword','role_id' ], 'required', 'except' => self::SCENARIO_USER_UPDATE],
            [['password', 'verifypassword'], 'required', 'on' => self::SCENARIO_CHANGE_PASSWORD],
            [['id', 'exam_center_code','regional_code', 'study_center_id', 'student_capacity', 'is_overflow','project_id'], 'integer'],
            ['regional_code', 'required', 'when' => function ($model) {
                    return (count(array_intersect($model->role_id, [AuthItem::ROLE_REGIONALCENTER, AuthItem::ROLE_VERIFIER, AuthItem::ROLE_MAKER]))>0) ? TRUE : FALSE;
            },
            'whenClient' => "function (attribute, value) {
                return ($('#userform-role_id').val().indexOf('REGIONALCENTER') != -1
                || $('#userform-role_id').val().indexOf('VERIFIER')!= -1
                || $('#userform-role_id').val().indexOf('MAKER') != -1 ) ? true : false;
            }"
            , 'except' => self::SCENARIO_USER_UPDATE],
                    
            ['co_ordinator_rc', 'required', 'when' => function ($model) {
                    return (in_array(AuthItem::ROLE_COORDINATOR, $model->role_id)) ? TRUE : FALSE;
            },
            'whenClient' => "function (attribute, value) {
                return ($('#userform-role_id').val().indexOf('COORDINATOR') != -1 ) ? true : false;
            }", 
                'except' => self::SCENARIO_USER_UPDATE],
                    
            ['exam_center_code', 'required', 'when' => function ($model) {
                return (in_array(AuthItem::ROLE_EXAMCENTER, $model->role_id)) ? TRUE : FALSE;
            }, 
            'whenClient' => "function (attribute, value) {
                return ($('#userform-role_id').val().indexOf('EXAMCENTER') != -1);
            }",'except' => self::SCENARIO_USER_UPDATE],
                    
            // ['public_exam_center_code', 'required', 'when' => function ($model) {
            //     return (in_array(AuthItem::ROLE_PUBLIC_EXAM_CENTER, $model->role_id)) ? TRUE : FALSE;
            // }, 
            // 'whenClient' => "function (attribute, value) {
            //     return ($('#userform-role_id').val().indexOf('PUBLIC_EXAM_CENTER') != -1);
            // }",'except' => self::SCENARIO_USER_UPDATE],
                    
            ['study_center_id', 'required', 'when' => function ($model) {
                return (in_array(AuthItem::ROLE_STUDYCENTER, $model->role_id)) ? TRUE : FALSE;
            }, 
            'whenClient' => "function (attribute, value) {
                return ($('#userform-role_id').val().indexOf('STUDYCENTER') != -1);
            }",'except' => self::SCENARIO_USER_UPDATE],
            
            [['student_capacity', 'stream', 'is_overflow'], 'required', 'when' => function ($model) {
                return (in_array(AuthItem::ROLE_ADMISSION_VERIFIER, $model->role_id) || in_array(AuthItem::ROLE_ADMISSION_APPROVER, $model->role_id)) ? TRUE : FALSE;
            }, 
            'whenClient' => "function (attribute, value) {
                return ($('#userform-role_id').val().indexOf('ADMISSION_VERIFIER') != -1
                || $('#userform-role_id').val().indexOf('ADMISSION_APPROVER') != -1);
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
    
    public function beforeValidate()
    {
        // $roleModel = \common\models\Role::findById($this->role_id);
        // if (isset($roleModel['name']) && $roleModel['name'] == \common\models\Role::ROLE_SUPERADMIN) {
        //     $this->addError('role_id', 'Oops! You have selected invalid Role.');
        // }
        return parent::beforeValidate();
    }
    
    public function attributeLabels()
    {
        return [
            'regional_code' => 'Regional Center',
            'exam_center_code' => 'Exam Center',
            'study_center_id' => 'Study Center',
            //'public_exam_center_code' => 'Public Exam Center' 
        ];
    }

    public function save()
    {
        
        $userId = (int) $this->id;
        $userGuid = $this->guid;
        $transaction = \Yii::$app->db->beginTransaction();
        try {
            $role_id = null;
            if ($userId > 0) {
                $model = User::findByGuid($userGuid, ['id' => $userId, 'resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
                if ($model === NULL) {
                    throw new \components\exceptions\AppException("Oops! You trying to access user model doesn't exist.");
                }
                $role_id = $model->role_id;
            }
            else {
                $model = new User;
                $model->loadDefaultValues(TRUE);
            }

            $attributes = $this->attributes;
            unset($attributes['role_id']);
            $attributes['role_id'] = $role_id;
            $attributes['roles'] = $this->role_id;
            if (!$model->saveUser($attributes)) {
                $this->addErrors($model->getErrors());
                return FALSE;
            }

            if (in_array(AuthItem::ROLE_REGIONALCENTER, $this->role_id) && !empty($this->regional_code)) {
                //Delete Attach Role Before adding new Role
                \common\models\UserConnection::deleteAll(['user_id' => $model->id]);
                (new \common\models\UserConnection)->saveConnection(['user_id' => $model->id, 'regional_code' => $this->regional_code]);
            }

            if (in_array(AuthItem::ROLE_EXAMCENTER, $this->role_id) && !empty($this->exam_center_code)) {
                //Delete Attach Role Before adding new Role
                \common\models\UserConnection::deleteAll(['user_id' => $model->id]);
                (new \common\models\UserConnection)->saveConnection(['user_id' => $model->id, 'exam_center_code' => $this->exam_center_code]);
            }
            
            // if (in_array(AuthItem::ROLE_PUBLIC_EXAM_CENTER, $this->role_id) && !empty($this->public_exam_center_code)) {
            //     //Delete Attach Role Before adding new Role
            //     \common\models\UserConnection::deleteAll(['user_id' => $model->id]);
            //     (new \common\models\UserConnection)->saveConnection(['user_id' => $model->id, 'public_exam_center_code' => $this->public_exam_center_code]);
            // }

            if (count(array_intersect($this->role_id, [AuthItem::ROLE_VERIFIER, AuthItem::ROLE_MAKER,AuthItem::ROLE_RC_EXAMINATION, AuthItem::ROLE_STUDENT_ESERVICE_MAKER, AuthItem::ROLE_STUDENT_ESERVICE_VERIFIER, AuthItem::ROLE_TOC_MANAGER, AuthItem::ROLE_STUDENT_ESERVICE_VIEWER, AuthItem::ROLE_STUDENT_ESERVICE_APPROVER, AuthItem::ROLE_RESULT_CORRECTION_VE, AuthItem::ROLE_SPOT_EVALUATION_CENTRE])) > 0 && !empty($this->regional_code)) {
                //Delete Attach Role Before adding new Role
                \common\models\UserConnection::deleteAll(['user_id' => $model->id]);
                (new \common\models\UserConnection)->saveConnection(['user_id' => $model->id, 'regional_code' => $this->regional_code]);
            }
            
            if (count(array_intersect($this->role_id, [AuthItem::ROLE_STUDYCENTER, AuthItem::ROLE_NODAL_CENTER, AuthItem::ROLE_AGNIVEER_VERIFIER])) > 0 && !empty($this->study_center_id)) {
                //Delete Attach Role Before adding new Role
                \common\models\UserConnection::deleteAll(['user_id' => $model->id]);
                (new \common\models\UserConnection)->saveConnection(['user_id' => $model->id, 'study_center_id' => $this->study_center_id]);
            }
            
            if (count(array_intersect($this->role_id, [AuthItem::ROLE_ADMISSION_VERIFIER, AuthItem::ROLE_ADMISSION_APPROVER])) > 0 && !empty($this->stream)) {
                //Delete Attach Role Before adding new Role
                \common\models\UserConnection::deleteAll(['user_id' => $model->id]);
                $stream = implode(',', $this->stream);
                (new \common\models\UserConnection)->saveConnection(['user_id' => $model->id, 'stream' => $stream]);
            }
            
            if (in_array(AuthItem::ROLE_COORDINATOR, $this->role_id)) {
                //Delete Attach Role Before adding new Role
                \common\models\UserConnection::deleteAll(['user_id' => $model->id]);
                if(!empty($this->co_ordinator_rc)){
                    foreach ($this->co_ordinator_rc as $key => $regionalCenter) {
                        (new \common\models\UserConnection)->saveConnection(['user_id' => $model->id, 'regional_code' => $regionalCenter]);
                    }
                }
            }

            if (in_array(AuthItem::ROLE_PROJECT_MANAGER, $this->role_id) && !empty($this->project_id)) {
                //Delete Attach Role Before adding new Role
                \common\models\UserConnection::deleteAll(['user_id' => $model->id]);
                (new \common\models\UserConnection)->saveConnection(['user_id' => $model->id, 'project_id' => $this->project_id, 'regional_code' => $this->regional_code]);
            }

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
