<?php

namespace frontend\modules\admin\models;

use Yii;
use common\models\User;
use common\models\caching\ModelCache;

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
    
    public $role_id;
    
    const SCENARIO_USER_INSERT = 'insert';
    const SCENARIO_USER_UPDATE = 'update';
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['firstname', 'lastname', 'username', 'email', 'status', 'role_id'], 'required'],
            [['password', 'verifypassword', ], 'required', 'on' => self::SCENARIO_USER_INSERT],
            [['id'], 'integer'],
            [['guid'], 'string', 'max' => 39],
            [['firstname', 'lastname', 'role_id'], 'string', 'max' => 255],
            ['username', 'string', 'min' => 5, 'max' => 15],
            ['username', 'match', 'pattern' => '/^[a-zA-Z0-9]+$/', 'message' => 'Username can only contain alphabets and numbers.'],
            ['email', 'email'],
            ['password', 'string', 'min' => 6],
            [['verifypassword'], 'compare', 'compareAttribute' => 'password', 'skipOnEmpty' => false, 'message' => 'Verify Password should exactly match Password'],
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
            }

            if (!$model->saveUser($this->attributes)) {
                $this->addErrors($model->getErrors());
                return FALSE;
            }
            
            // Assgin Role for new user
            if ($userId <= 0 && !empty($this->role_id)) {
                $authmanager = \Yii::$app->authManager;
                $userRole = $authmanager->getRole($this->role_id);
                $authmanager->assign($userRole, $model->id);
            }

            $transaction->commit();
            return TRUE;
        }
        catch (\Exception $ex) {
            $transaction->rollBack();
            throw $ex;
        }
    }
}
