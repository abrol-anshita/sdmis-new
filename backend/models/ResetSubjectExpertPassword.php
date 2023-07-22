<?php

namespace backend\models;

use Yii;
use yii\base\Model;
use common\models\User;
use components\Helper;

/**
 * Description of ResetSubjectExpertPassword
 *
 * @author Jaspreet
 */
class ResetSubjectExpertPassword extends Model
{
    public $user_id;
    public $new_password;
    public $confirm_new_password;
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['user_id', 'new_password', 'confirm_new_password'], 'required'],
            [['confirm_new_password'], 'compare', 'compareAttribute' => 'new_password', 'skipOnEmpty' => false, 'message' => 'confirm new password should exactly match new password'],
            ['new_password', 'match', 'pattern' => Helper::passwordRegex(), 'message' => 'Password must be 8 character long, contain at least one lower and upper case character, one special character and a digit.'],
         ];
    }
    
    public function save()
    {
        $transaction = \Yii::$app->db->beginTransaction();
        try {
            
            $userModel = User::findById($this->user_id, [
                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
            ]);
             $userModel->password=$this->confirm_new_password;
            $userModel->setPassword($this->new_password);
            if($userModel->save(true)){
                $transaction->commit();
            }
            
        }
        catch (\Exception $ex) {
            $transaction->rollBack();
            throw $ex;
        }
        return TRUE;
    }
}
