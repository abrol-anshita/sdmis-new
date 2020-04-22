<?php

namespace backend\models;


use Yii;
use yii\base\Model;

/**
 * Description of RefundForm
 *
 * @author Nitish
 */
class RefundForm extends Model
{
    public $transaction_id;
    public $csc_transaction_id;
    public $csc_id;
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['transaction_id', 'csc_transaction_id', 'csc_id'], 'required'],
            [['transaction_id', 'csc_transaction_id', 'csc_id'], 'string'],
        ];
    }
}
