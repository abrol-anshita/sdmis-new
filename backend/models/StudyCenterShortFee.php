<?php

namespace backend\models;

use Yii;
use yii\base\Model;
use common\models\OtherFee;
use common\models\OtherFeeDetail;

/**
 * Description of StudyCenterShortFee
 *
 * @author Nitish
 */
class StudyCenterShortFee extends Model
{
    /**
     * @var UploadedFile|Null file attribute
     */
    public $study_center_id;
    public $amount;

    /**
     * @return array the validation rules.
     */
    public function rules()
    {
        return [
            [['study_center_id', 'amount'], 'required'],
            [['study_center_id'], 'integer'],
            [['amount'], 'number']          
        ];
    }

    public function save()
    {
        $transaction = \Yii::$app->db->beginTransaction();
        try {
            
            $otherFeeModel = OtherFee::findByReferenceId($this->study_center_id, [
                        'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
                        'payStatus' => OtherFee::STATUS_UNPAID,
                        'module' => OtherFee::MODULE_SHORT_FEE
            ]);
            if ($otherFeeModel === NULL) {
                $otherFeeModel = new OtherFee;
                $otherFeeModel->created_by = Yii::$app->user->id;
            }

            $otherFeeModel->reference_id = $this->study_center_id;
            $otherFeeModel->reference_type = OtherFee::SHORT_FEES;
            $otherFeeModel->module = OtherFee::MODULE_SHORT_FEE;
            $otherFeeModel->total_fee = $this->amount + OtherFeeDetail::ONLINE_FEES;
            $otherFeeModel->modified_by = !$otherFeeModel->isNewRecord ? Yii::$app->user->id : NULL;
            $otherFeeModel->save();
            $transaction->commit();
            return true;
        }
        catch (\Exception $ex) {
            $transaction->rollBack();
            print_r($ex->getMessage());
            die;
            throw $ex;
        }
        return false;
    }
}
