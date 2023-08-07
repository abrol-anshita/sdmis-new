<?php

namespace backend\models;

use Yii;
use yii\base\Model;
use common\models\User;
use components\Helper;

/**
 * Description of ResetStudyCenterPassword
 *
 * @author Nitish
 */
class ResetStudyCenterPassword extends Model
{
    public $study_center_id;
    public $new_password;
    public $confirm_new_password;
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['study_center_id', 'new_password', 'confirm_new_password'], 'required'],
            [['confirm_new_password'], 'compare', 'compareAttribute' => 'new_password', 'skipOnEmpty' => false, 'message' => 'confirm new password should exactly match new password'],
            ['new_password', 'match', 'pattern' => Helper::passwordRegex(), 'message' => 'Password must be 8 character long, contain at least one lower and upper case character, one special character and a digit.'],
         ];
    }
    
    public function save()
    {
        $transaction = \Yii::$app->db->beginTransaction();
        try {
            $userConnectionModel = \common\models\UserConnection::findByStudyCenterId($this->study_center_id);
            if(empty($userConnectionModel)){
                return false;
            }
            $userModel = User::findById($userConnectionModel['user_id'], [
                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
            ]);
            $userModel->password=$this->confirm_new_password;
            $userModel->setPassword($this->new_password);
            $userModel->save(true);
            $transaction->commit();
        }
        catch (\Exception $ex) {
            $transaction->rollBack();
            throw $ex;
        }
        return TRUE;
    }
}
