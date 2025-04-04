<?php
namespace common\models;

use Yii;
use yii\base\NotSupportedException;
use yii\web\IdentityInterface;
use common\models\base\User as BaseUser;

/**
 * User model
 *
 * @property integer $id
 * @property string $username
 * @property string $password_hash
 * @property string $password_reset_token
 * @property string $email
 * @property string $auth_key
 * @property integer $status
 * @property integer $created_at
 * @property integer $updated_at
 * @property string $password write-only password
 */
class User extends BaseUser implements IdentityInterface
{
    const STATUS_INACTIVE = 0;
    const STATUS_ACTIVE = 10;
    
    const SEARCH_BY_USERNAME = 'username';
    const SEARCH_BY_EMAIL = 'email';
    const USERNAME_REGEX = '^a-zA-Z0-9_-';
    
    const BACKEND_FIXATION_COOKIE = 'backend_fixation_cookie';
    const BACKEND_LOGIN_KEY = 'backend_login_authentication';
    const BACKEND_SESSION_VALUE = 9870011;
    
    public $reservedUsernames = ['admin'];
    
    public $password;
    public $verifypassword;

    public $authAssignmentsName;

    const ADMIN_USER_ID = '1';

    const UNMASK_VERIFICATION_CODE_SESSION_KEY = 'unmaskVerificationCode';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%user}}';
    }

    /**
     * @inheritdoc
    */
    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['modified_on', 'created_on'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['modified_on'],
                ],
            ],
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['username', 'password_hash', 'password_reset_token', 'api_auth_token', 'api_auth_token_expiry', 'firstname', 'lastname', 'email', 'auth_key', 'access_token']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'username' => 'cleanEncodeUTF8',
                        'password_hash' => 'cleanEncodeUTF8',
                        'password_reset_token' => 'cleanEncodeUTF8',
                        'api_auth_token' => 'cleanEncodeUTF8',
                        'api_auth_token_expiry' => 'cleanEncodeUTF8',
                        'firstname' => 'cleanEncodeUTF8',
                        'lastname' => 'cleanEncodeUTF8',
                        'email' => 'cleanEncodeUTF8',
                        'auth_key' => 'cleanEncodeUTF8',
                        'access_token' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'username' => 'cleanEncodeUTF8',
                        'password_hash' => 'cleanEncodeUTF8',
                        'password_reset_token' => 'cleanEncodeUTF8',
                        'api_auth_token' => 'cleanEncodeUTF8',
                        'api_auth_token_expiry' => 'cleanEncodeUTF8',
                        'firstname' => 'cleanEncodeUTF8',
                        'lastname' => 'cleanEncodeUTF8',
                        'email' => 'cleanEncodeUTF8',
                        'auth_key' => 'cleanEncodeUTF8',
                        'access_token' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
            \components\behaviors\GuidBehavior::className()
        ];
    }
    
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        $baseRules = parent::rules();

        $myRules = [
            ['status', 'default', 'value' => self::STATUS_ACTIVE],
            ['status', 'in', 'range' => [self::STATUS_ACTIVE, self::STATUS_INACTIVE]],
            ['username', 'string', 'min' => 4, 'max' => 50],
            [['username'], 'match', 'pattern' => '/[' . self::USERNAME_REGEX . ']/', 'not' => true, 'message' => 'Username contains invalid characters. Only alphanumeric - _ are allowed.'],
            ['username', 'filter', 'filter' => function($value) {
                    return preg_replace("/[" . self::USERNAME_REGEX . "]/", '', $value);
                }],
            ['email', 'email'],
            [['password'], 'required', 'when' => function ($model, $attribute) {
                    return ((int) $model->id <= 0 ) ? TRUE : FALSE;
                }],
            //['password', 'match', 'pattern' => Helper::passwordRegex(), 'message' => 'Password must be 8 character long, contain at least one lower and upper case character, one special character and a digit.'],

            [['verifypassword'], 'compare', 'compareAttribute' => 'password', 'message' => 'Verify Password should exactly match Password'],
        ];
        return \yii\helpers\ArrayHelper::merge($baseRules, $myRules);
    }

    public function beforeValidate()
    {
        
        $username = $this->username;
        $checkUsername = FALSE;
        
        //if no username, then lets create one
        if (empty($username)) {
            $username = str_replace(' ', '', strtolower($this->firstname . $this->lastname));
            $checkUsername = TRUE;
        }
        
        if(\yii\helpers\ArrayHelper::isIn($username, $this->reservedUsernames)) {
            $username .= \Yii::$app->security->generateRandomString(4);
            $checkUsername = TRUE;
        }
                
        if ($checkUsername) {
            $usernameTruncated = strlen($username) > 45 ? substr($username, 0, 45) : $username;        
            while(true) {
                $username = $usernameTruncated . rand(1000, 9999);
                $username = self::cleanUsername($username);

                $userModel = User::find()->where('username = :username', [':username' => $username]);
                if ($this->id > 0) {
                    $userModel->andWhere('id != :userId', [':userId' => $this->id]);
                }
                $exists = $userModel->exists();
                if (!$exists) {
                    $this->username = $username;
                    break;
                }
            }
        }
        
        return parent::beforeValidate();
    }
    
    public function afterValidate()
    {
        //for new record only
        if ($this->id <= 0) {
            //Username & email should be unique across the whole system
            if (!empty($this->username)) {
                $existsAlready = User::find()
                        ->where('username=:username', [':username' => $this->username])
                        ->exists();

                if ($existsAlready) {
                    $this->addError('username', 'This username has already been taken.');
                    return FALSE;
                }
            }
            if (!empty($this->email)) {
                $emailExistsAlready = User::find()
                        ->where('email=:email', [':email' => $this->email])
                        ->exists();
                if ($emailExistsAlready) {
                    $this->addError('email', 'Email already exists. Please provide another email.');
                    return FALSE;
                }
            }
        }else {
           
            $user = User::findById($this->id);
            if(!empty($user) && !empty($this->password_hash)) {  
               
                if(!empty($user['old_password1']) &&  md5($this->password)  === $user['old_password1']) {
                    $this->addError('password', 'Sorry,  System cannot be allowed to use last 3 password again.'); 
                    return FALSE;
                }
                if(!empty($user['old_password2'])  &&  md5($this->password)  === $user['old_password2']) {
                    $this->addError('password', 'Sorry,  System cannot be allowed to use last 3 password again.'); 
                    return FALSE;
                }
                if(!empty($user['old_password3']) &&  md5($this->password)  === $user['old_password3']) {
                    $this->addError('password', 'Sorry,  System cannot be allowed to use last 3 password again.'); 
                    return FALSE;
                }
            }
        }

        return parent::afterValidate();
    }
    
    public function afterSave($insert, $changedAttributes) 
    {
        if(!$insert) {
            if(in_array($this->role_id, [Role::ROLE_STUDYCENTER, Role::ROLE_NODAL_CENTER]) && array_key_exists('password_hash', $changedAttributes)){
                $this->updateExamCentrePassword($this->username, $changedAttributes['password_hash']);
            }
            if (!empty($this->password)) {
                $this->old_password3 = $this->old_password2;
                $this->old_password2 = $this->old_password1;
                $this->old_password1 = md5($this->password);
                $this->save(true, ['old_password1', 'old_password2', 'old_password3']);
            }
        }
        return parent::afterSave($insert, $changedAttributes);
    }
    
    public static function cleanUsername($username)
    {
        return preg_replace("/[". self::USERNAME_REGEX ."]/", '', strtolower($username));
    }

    /**
     * {@inheritdoc}
     */
    public static function findIdentity($id)
    {
        return static::findOne(['id' => $id, 'status' => self::STATUS_ACTIVE]);
    }

    /**
     * {@inheritdoc}
     */
    public static function findIdentityByAccessToken($token, $type = null)
    {
        return static::findOne(['access_token' => $token]);
    }

    /**
     * Finds user by username
     *
     * @param string $username
     * @return static|null
     */
    public static function findByUsername($username, $cols = '')
    {
        return static::findOne(['username' => $username, 'status' => self::STATUS_ACTIVE]);
    }

    /**
     * Finds user by password reset token
     *
     * @param string $token password reset token
     * @return static|null
     */
    public static function findByPasswordResetToken($token)
    {
        if (!static::isPasswordResetTokenValid($token)) {
            return null;
        }

        return static::findOne([
            'password_reset_token' => $token,
            'status' => self::STATUS_ACTIVE,
        ]);
    }

    /**
     * Finds out if password reset token is valid
     *
     * @param string $token password reset token
     * @return bool
     */
    public static function isPasswordResetTokenValid($token)
    {
        if (empty($token)) {
            return false;
        }

        $timestamp = (int) substr($token, strrpos($token, '_') + 1);
        $expire = Yii::$app->params['user.passwordResetTokenExpire'];
        return $timestamp + $expire >= time();
    }
    
    /**
     * Generate OTP Token for a user
     * 
     * @param int $userId
     * @param int $otpTimeOut minutes
     */
    public static function setApiAuthToken($userId, $otpTimeOut = 30)
    {
        $userModel = User::findOne($userId);

        //Generate OTP to use in login to admin module
        if ($userModel !== NULL) {
            $token = Yii::$app->security->generateRandomString();
            $userModel->api_auth_token = $token;
            $userModel->api_auth_token_expiry = time() + (60 * $otpTimeOut);
            $userModel->save(FALSE, ['api_auth_token', 'api_auth_token_expiry']);

            return $token;
        }

        return false;
    }
    
    public static function findByToken($token, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['apiAuthToken' => $token], $params));
    }

    public static function findByVerificationToken($authKey, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['authKey' => $authKey], $params));
    }

    /**
     * {@inheritdoc}
     */
    public function getId()
    {
        return $this->getPrimaryKey();
    }

    /**
     * {@inheritdoc}
     */
    public function getAuthKey()
    {
        return $this->auth_key;
    }

    /**
     * {@inheritdoc}
     */
    public function validateAuthKey($authKey)
    {
        return $this->getAuthKey() === $authKey;
    }

    /**
     * Validates password
     *
     * @param string $password password to validate
     * @return bool if password provided is valid for current user
     */
    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword($password, $this->password_hash);
    }

    /**
     * Generates password hash from password and sets it to the model
     *
     * @param string $password
     */
    public function setPassword($password)
    {
        $this->password_hash = Yii::$app->security->generatePasswordHash($password);
    }

    /**
     * Generates "remember me" authentication key
     */
    public function generateAuthKey()
    {
        $this->auth_key = Yii::$app->security->generateRandomString();
    }

    /**
     * Generates new password reset token
     */
    public function generatePasswordResetToken()
    {
        $this->password_reset_token = Yii::$app->security->generateRandomString() . '_' . time();
    }

    /**
     * Removes password reset token
     */
    public function removePasswordResetToken()
    {
        $this->password_reset_token = null;
    }

    /**
     * Removes auth_key
     */
    public function removeAuthKey()
    {
        $this->auth_key = null;
    }
    
    public function isUserLocked()
    {
        if( (int)$this->failed_timestamp > time()) {
            return TRUE;
        }
        
        return FALSE;
    }
    
    public function beforeSave($insert)
    {
        if ($insert) {
            if (empty($this->access_token)) {
                $this->access_token = Yii::$app->getSecurity()->generateRandomString();
            }
        }
        
        return parent::beforeSave($insert);
    }
    
    public static function beforeUserLogin() 
    {
        $session = Yii::$app->session;
        $session->destroy();
        $session->open();
        $session->regenerateID();
        
        return true;
    }
    
    public static function afterUserLogin(IdentityInterface $identity)
    {
        if ($identity->id > 0) {
            //Session hijacking prevention logic
            \Yii::$app->session->set('niosAdmin', 1);
            self::initSessionHijackingPreventions();
        }
        
        return true;
    }

    public static function initSessionHijackingPreventions()
    {
        $appId = Yii::$app->id;
        
        if($appId === '_nios-backend') {
            self::setSessionHijackingPreventions(self::BACKEND_LOGIN_KEY, self::BACKEND_SESSION_VALUE, self::BACKEND_FIXATION_COOKIE);
        }
    }
    
    public static function setSessionHijackingPreventions($sessionKey, $sessionValue, $cookieKey)
    {
        $cookies = Yii::$app->response->cookies;
        
        // Create a cookie and store in session to prevent man in the middle attack
        $randomSecurityString = Yii::$app->getSecurity()->generateRandomString(32);
        
        // Set Network Id in session prevent session hijacking
        Yii::$app->session->set($sessionKey, $sessionValue);
        Yii::$app->session->set($cookieKey, $randomSecurityString);
        
        $cookieParams = [
            'name' => $cookieKey,
            'value' => $randomSecurityString,
            'expire' => time() + 7 * 24 * 60 * 60
        ];
        
        if (Yii::$app->id == '_nios-backend') {
            $sessionObj = Yii::$app->get('session');
            $sessionCookieParams = $sessionObj->getCookieParams();
            $cookieParams['domain'] = $sessionCookieParams['domain'];
        }
        
        $cookies->add(new \yii\web\Cookie($cookieParams));
        
        return true;
    }
    
    public static function afterUserLogout(IdentityInterface $identity)
    {
        if ($identity->id > 0) {
            
            $cookies = Yii::$app->response->cookies;
            $cookieName = "";
            if (Yii::$app->id == '_nios-backend') {
                $cookieName = self::BACKEND_FIXATION_COOKIE;
            }
            
            if (!empty($cookieName)) {
                $cookies->remove($cookieName, true);
            }
        }
        
        return true;
    }

    public static function checkSessionHijackingPreventions($sessionKey, $cookieKey, $sessionValueToCheck = 1) 
    {

        $cookies = Yii::$app->request->cookies;
        $session = Yii::$app->session;
        
        // Check for seesion and cookie key 
        if(!$session->has($sessionKey) || !$session->has($cookieKey) || !$cookies->has($cookieKey)) {
            return false;
        }
        
        if ($session->get($sessionKey) != $sessionValueToCheck) {
            return false;
        }
        
        // check if cookie value and session value are same
        if($cookies->get($cookieKey)->value != $session->get($cookieKey)) {
            return false;
        }
        
        return true;
    }

    public static function getUserByEmailOrUsername($usernameOrEmail, $field = self::SEARCH_BY_USERNAME, $params =[])
    {
        $params['resultFormat'] = caching\ModelCache::RETURN_TYPE_OBJECT;
        if ($field == self::SEARCH_BY_USERNAME) {
            $params['username'] = $usernameOrEmail;
        } else {
            $params['email'] = $usernameOrEmail;
        }

        return self::findByParams($params);
    }
    
    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }
    
    public static function findByGuid($guid, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }
    
    public static function findByEmail($email, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['email' => $email], $params));
    }

    private static function findByParams($params = [])
    {
        $modelAQ = User::find();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        else {
            $modelAQ->select('user.*');
        }

        if (!empty($params['id'])) {
            if(is_array($params['id'])){
                $modelAQ->andWhere(['IN','user.id', $params['id']]);
            } else {
                $modelAQ->andWhere('user.id =:id', [':id' => $params['id']]);
            }
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere('user.guid =:guid', [':guid' => $params['guid']]);
        }
        
        if (isset($params['email'])) {
            $modelAQ->andWhere('user.email =:email', [':email' => $params['email']]);
        }
        
        if (isset($params['username'])) {
            $modelAQ->andWhere('user.username =:username', [':username' => $params['username']]);
        }

        if (isset($params['authKey'])) {
            $modelAQ->andWhere('user.auth_key =:authKey', [':authKey' => $params['authKey']]);
        }
        
        if (isset($params['roleId'])) {
            if(is_array($params['roleId'])){
                $modelAQ->andWhere(['in', 'user.role_id', $params['roleId']]);
            }else{
                $modelAQ->andWhere('user.role_id =:roleId', [':roleId' => $params['roleId']]);
            }
            
        }
        if(array_key_exists('verifierClock', $params)){
            $modelAQ->andWhere('user.verifier_clock =:verifierClock', [':verifierClock' => $params['verifierClock']]);
        }
        
        if(array_key_exists('approverClock', $params)){
            $modelAQ->andWhere('user.approver_clock =:approverClock', [':approverClock' => $params['approverClock']]);
        }
        
        if (isset($params['joinUserConnection'])) {
            $modelAQ->innerJoin('user_connection', 'user_connection.user_id = user.id');
            
            if (isset($params['stream'])) {
                $modelAQ->andWhere(['like', 'user_connection.stream', $params['stream']]);
            }
        }
        
        if (isset($params['apiAuthToken'])) {
            $modelAQ->andWhere('user.api_auth_token =:apiAuthToken', [':apiAuthToken' => $params['apiAuthToken']]);
        }

        if (isset($params['joinAuthAssignment'])) {
            $modelAQ->{$params['joinAuthAssignment']}('auth_assignment', 'auth_assignment.user_id = user.id');

            if (isset($params['itemName'])) {
                $modelAQ->andWhere('auth_assignment.item_name = :itemName', [':itemName' => $params['itemName']]);
            }
        }
        
        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }
    
    public static function findByRoleId($roleId, $params =[])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['roleId' => $roleId], $params));
    }
    
    /**
     * Assign passed attributes & save user record
     * @param array $attributes
     * @return boolean
     */
    public function saveUser($attributes)
    {
        if(empty($attributes)) {
            return FALSE;
        }

        //new user
        if(!isset($attributes['id']) || (int)$attributes['id'] <= 0) {
            $this->loadDefaultValues(TRUE);
            $this->generateAuthKey();
            $this->attributes = $attributes;
            $this->setAttribute('status', User::STATUS_ACTIVE);  
            $this->setPassword($attributes['password']);
        }
        //existing user
        else if((int)$attributes['id'] > 0){
            
            $this->setAttribute('firstname', $attributes['firstname']);
            $this->setAttribute('lastname', $attributes['lastname']);
            if(isset($attributes['username']) && !empty($attributes['username'])) {
                 $this->setAttribute('username', $attributes['username']);
            }
            if(isset($attributes['email']) && !empty($attributes['email'])) {
                $this->setAttribute('email', $attributes['email']);
            }
            if(isset($attributes['status']) && in_array($attributes['status'], [self::STATUS_INACTIVE, self::STATUS_ACTIVE]) ) {
                $this->setAttribute('status', (int)$attributes['status']);
            }
            
            if(isset($attributes['role_id'])) {
                $this->setAttribute('role_id', (int)$attributes['role_id']);
            }
            if(isset($attributes['mobile'])) {
                $this->setAttribute('mobile', $attributes['mobile']);
            }
            if(isset($attributes['student_capacity'])) {
                $this->setAttribute('student_capacity', (int)$attributes['student_capacity']);
            }
            if(isset($attributes['is_overflow'])) {
                $this->setAttribute('is_overflow', (int)$attributes['is_overflow']);
            }
            
            if(isset($attributes['password']) && !empty($attributes['password'])) {
                $this->setPassword($attributes['password']);
                $this->password = $attributes['password'];
            }
        }
       
        if(!$this->validate() || !$this->save()) {
            return false;
        }

        if (!empty($attributes['roles'])) {

            $auth = Yii::$app->authManager;
            $userRoles = $auth->getRolesByUser($this->id);
            $assignedRoles = (array_keys($userRoles));

            $rolesToRevoke = array_diff($assignedRoles, $attributes['roles']);
            $rolesToAdd = array_diff($attributes['roles'], $assignedRoles);

            foreach ($rolesToRevoke as $key => $val) {
                $auth->revoke($auth->getRole($val), $this->id);
            }
            foreach ($rolesToAdd as $key => $val) {
                $auth->assign($val, $this->id);
            }

        }
        
        return $this;
    }
    
    public static function getUserNameById($userId = NULL)
    {
        if($userId == NULL){
            return '';
        }
        
        $model = self::findById($userId);
        if(!empty($model)){
           return $model['username'];
        }
        
        return '';
    }
    
    public static function getUserDropdown($params)
    {
        $queryParams = [
            'resultCount' => caching\ModelCache::RETURN_ALL,
        ];
        $users = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        
        $list = [];
        foreach ($users as $value) {
            $list[$value['id']] = $value['username'];
        }
        return $list;
    }
    
    public static function isMakerOrAdminRights()
    {
        if (Yii::$app->user->hasMakerRole() || Yii::$app->user->hasAdmissionApproverRole() || Yii::$app->user->hasOnDemandMakerRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasAdminRole() || Yii::$app->user->hasNepiaMakerRole()) {
            return TRUE;
        }
        return FALSE;
    }
    
    /**
     * Get the verifierId | NULL for students.
     * @param type $params
     * @return type NULL|UserId
     */
    
    public static function getVerifier($stream, $params = [])
    {
        $users = self::findByParams([
            'roleId' => Role::ROLE_ADMISSION_VERIFIER,
            'resultCount' => caching\ModelCache::RETURN_ALL,
            'resultFormat' => caching\ModelCache::RETURN_TYPE_OBJECT,
            'orderBy' => ['user.id' => SORT_ASC],
            'joinUserConnection' => true,
            'stream' => $stream
        ]);
        if(empty($users)){
            return NULL;
        }
        $keys = array_keys($users);
        $first = current($keys);
        $last = end($keys);
        foreach ($users as $key => $user) {
            $eligible = false;
            if($user->is_overflow){
                $eligible = true;
            }elseif ($user->student_capacity > $user->student_count) {
                $eligible = true;
            }
            
            if($user->verifier_clock == 1 && $user->student_capacity > 0 && $eligible){
                if($key == $last){
                    $nextUser = $users[$first];
                    $nextUser->verifier_clock = 1;
                    $nextUser->save(true, ['verifier_clock']);
                }else{
                    $nextUser = $users[$key+1];
                    $nextUser->verifier_clock = 1;
                    $nextUser->save(true, ['verifier_clock']);
                }
                $user->verifier_clock = 0;
                $user->student_count += 1;
                $user->save(true, ['verifier_clock', 'student_count']);
                return $user->id;
                break;
            }else{
                $user->verifier_clock = 0;
                $user->save(true, ['verifier_clock']);
            }
        }
        
        foreach ($users as $key => $user) {
            $eligible = false;
            if($user->is_overflow){
                $eligible = true;
            }elseif ($user->student_capacity > $user->student_count) {
                $eligible = true;
            }
            if($user->student_capacity > 0 && $eligible){
                $user->verifier_clock = 1;
                $user->student_count += 1;
                $user->save(true, ['verifier_clock', 'student_count']);
                return $user->id;
                break;
            }
        }
        
    }
    
    /**
     * Get the verifierId | NULL for students.
     * @param type $params
     * @return type NULL|UserId
     */
    
    public static function getApprover($stream, $params = [])
    {
        $users = self::findByParams([
            'roleId' => Role::ROLE_ADMISSION_APPROVER,
            'resultCount' => caching\ModelCache::RETURN_ALL,
            'resultFormat' => caching\ModelCache::RETURN_TYPE_OBJECT,
            'orderBy' => ['user.id' => SORT_ASC],
            'joinUserConnection' => true,
            'stream' => $stream
        ]);
        if(empty($users)){
            return NULL;
        }
        $keys = array_keys($users);
        $first = current($keys);
        $last = end($keys);
        foreach ($users as $key => $user) {
            $eligible = false;
            if($user->is_overflow){
                $eligible = true;
            }elseif ($user->student_capacity > $user->student_count) {
                $eligible = true;
            }
            
            if($user->approver_clock == 1 && $user->student_capacity > 0 && $eligible){
                if($key == $last){
                    $nextUser = $users[$first];
                    $nextUser->approver_clock = 1;
                    $nextUser->save(true, ['approver_clock']);
                }else{
                    $nextUser = $users[$key+1];
                    $nextUser->approver_clock = 1;
                    $nextUser->save(true, ['approver_clock']);
                }
                $user->approver_clock = 0;
                $user->student_count += 1;
                $user->save(true, ['approver_clock', 'student_count']);
                return $user->id;
                break;
            }else{
                $user->approver_clock = 0;
                $user->save(true, ['approver_clock']);
            }
        }
        
        foreach ($users as $key => $user) {
            $eligible = false;
            if($user->is_overflow){
                $eligible = true;
            }elseif ($user->student_capacity > $user->student_count) {
                $eligible = true;
            }
            
            if($user->student_capacity > 0 && $eligible){
                $user->approver_clock = 1;
                $user->student_count += 1;
                $user->save(true, ['approver_clock', 'student_count']);
                return $user->id;
                break;
            }
        }
        
    }
    
    public function updateExamCentrePassword($username, $password)
    {
        $curl = curl_init();
        curl_setopt_array($curl, array(
          CURLOPT_URL => Yii::$app->params['update.examai.password'],
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => "",
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => "POST",
          CURLOPT_POSTFIELDS => "username={$username}&password={$password}",
          CURLOPT_HTTPHEADER => array(
            "Content-Type: application/x-www-form-urlencoded"
          ),
        ));

        $response = curl_exec($curl);
        curl_close($curl);
        // echo $response;
        return true;
    }

    public static function generateRandomPassword($email)
    {
        if (empty($email)) {
            throw new \components\exceptions\AppException('Email can\'t be empty');
        }

        $model = self::findByEmail($email, [
            'resultFormat' => 'object'
        ]);
        if(empty($model)){
            throw new \components\exceptions\AppException('Some Issue Occured');
        }
        $password = Yii::$app->security->generateRandomString(8);
        
        $model->setPassword($password);
        
        if ($model->save()) {
            return [
             'model' =>  $model,
             'password' => $password
            ];
        }
    }

    public static function getRoleUsers($params = [], $model)
    {
        $query = User::find()
        ->innerJoin("auth_assignment", 'auth_assignment.user_id = user.id')
        ->where('auth_assignment.item_name =:itemName', [':itemName' => $model->name])                
        ->asArray(); 

        if (isset($params['username']) && !empty($params['username'])) {
           $query->andWhere('user.username =:username', [':username' => $params['username']]);
        }

        if (isset($params['email']) && !empty($params['email'])) {
            $query->andWhere('user.email =:email', [':email' => $params['email']]);
        }
        
        if (isset($params['offset']) && $params['offset'] >= 0) {
            $query->offset($params['offset']);
        }

        if (isset($params['limit']) && $params['limit'] > 0) {
            $query->limit($params['limit']);
        }

        if (isset($params['countOnly']) && $params['countOnly']) {
            return $query->count();
        }
        
        return $query->all();       
    }

    /**
     * Checks if the logged in user has to be verified with google authenticator code
     * Note: add role check for other role users if and when required
     * @return boolean
     */
    public static function requireCodeVerification($testing = false){
        return (!Yii::$app->user->can(AuthItem::UN_MASK_DETAILS_WITHOUT_AUTHENTICATION)) || $testing;
    }
    
}
