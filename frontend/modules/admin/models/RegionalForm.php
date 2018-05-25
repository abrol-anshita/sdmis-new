<?php

namespace frontend\modules\admin\models;

use Yii;
use common\models\RegionalCenter;
use common\models\caching\ModelCache;
/**
 * Description of RegionalCenterForm
 *
 * @author Pawan Kumar
 */
class RegionalForm extends \yii\base\Model
{
    public $id;
    public $guid;
    public $name;
    
    // user login information
    public $firstname;
    public $lastname;
    public $email;
    public $username;
    public $password;
    public $verifypassword;

    public $is_active;
    public $modified_by;
    public $created_by;

      /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['firstname', 'lastname', 'username', 'email'], 'required'],
            [['password', 'verifypassword', ], 'required', 'on' => self::SCENARIO_USER_INSERT],
            [['id'], 'integer'],
            [['guid'], 'string', 'max' => 39],
            [['firstname', 'lastname'], 'string', 'max' => 255],
            ['username', 'string', 'min' => 5, 'max' => 15],
            ['username', 'match', 'pattern' => '/^[a-zA-Z0-9]+$/', 'message' => 'Username can only contain alphabets and numbers.'],
            ['email', 'email'],
            ['password', 'string', 'min' => 6],
            [['verifypassword'], 'compare', 'compareAttribute' => 'password', 'skipOnEmpty' => false, 'message' => 'Verify Password should exactly match Password'],
        ];
    }
    
    public function newSave()
    {
        //@todo add Regional Center
        //@todo add user on user table with regional center login
        //@todo update regional center user_id.
        $transaction = \Yii::$app->db->beginTransaction();
        try {
            if ($this->id > 0) {
                $model = Regional::findByCode($this->code, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
                if ($model === NULL) {
                    throw new \components\exceptions\AppException("Forbidden Access.");
                }
            }
            else {
                $model = new Regional;
                $model->loadDefaultValues(TRUE);
            }

            $model->setAttributes($this->attributes);
            if (empty($model->created_by)) {
                $model->setAttribute('created_by', Yii::$app->user->id);
            }

            if (!empty($this->name)) {
                $model->setAttribute('name', preg_replace("/\s+/", " ", $this->name));
            }
            
            if (!$model->save()) {
                $this->addErrors($model->getErrors());
                $transaction->rollBack();
                return FALSE;
            }
            
            $userModel = new \common\models\User;
            if ($this->id <= 0 && !$userModel->saveUser($this->attributes)) {
                $this->addErrors($model->getErrors());
                return FALSE;
            }
            
            // Assign user to user 
            if($this->id <= 0) {
                $authmanager = \Yii::$app->authManager;
                $userRole = $authmanager->getRole('Publisher');
                $authmanager->assign($userRole, $userModel->id);
            }
            
            
            
            
            
        }
        catch (\Exception $ex) {
            $transaction->rollBack();
            throw $ex;
        }
    }

    public function save()
    {
        $transaction = \Yii::$app->db->beginTransaction();
        try {
            if ($this->id > 0) {
                $model = RegionalCenter::findById($this->id, ['guid' => $this->guid, 'resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
                if ($model === NULL) {
                    throw new Exception("Forbidden access.");
                }
            }
            else {
                $model = new RegionalCenter;
                $model->loadDefaultValues(TRUE);
            }

            $model->setAttributes($this->attributes);
            if (empty($model->created_by)) {
                $model->setAttribute('created_by', Yii::$app->user->id);
            }

            if (!empty($this->name)) {
                $model->setAttribute('name', preg_replace("/\s+/", " ", $this->name));
            }

            if (!$model->save()) {
                $this->addErrors($model->getErrors());
                $transaction->rollBack();
                return FALSE;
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
