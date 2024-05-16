<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace backend\models;

use Yii;

/**
 * Description of ShortFee
 *
 * @author Pawan
 */
class RenewalForm extends \yii\base\Model
{

    /**
     * @var UploadedFile|Null file attribute
     */
    public $total_fees;

    /**
     * @return array the validation rules.
     */
    public function rules()
    {
        return [
            [['total_fees'], 'required'],
            [['total_fees'], 'number'],
        ];
    }

    public function save()
    {
        $transaction = \Yii::$app->db->beginTransaction();
        try {

            $studentFeeModel = \common\models\StudentFee::findByStudentId($this->student_id, [
                        'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
                        'payStatus' => \common\models\Student::PAY_STATUS_UNPAID,
                        'module' => \common\models\StudentFee::MODULE_SHORT_FEE
            ]);
            if ($studentFeeModel === NULL) {
                $studentFeeModel = new \common\models\StudentFee;
                $studentFeeModel->created_by = Yii::$app->user->id;
            }

            $studentFeeModel->student_id = $this->student_id;
            $studentFeeModel->stream_code = $this->stream_code;
            $studentFeeModel->module = \common\models\StudentFee::MODULE_SHORT_FEE;
            $studentFeeModel->total_fee = $this->amount;
            $studentFeeModel->modified_by = Yii::$app->user->id;
            
            if(!$studentFeeModel->save()) {
                throw new \components\exceptions\AppException('Oops! Unable to save ' . json_encode($studentFeeModel->errors));
            }

            if (!empty($this->comment)) {
                $notification = new \common\models\Notification();
                $notification->student_id = $this->student_id;
                $notification->user_id = Yii::$app->user->identity->id;
                $notification->message = $this->comment;
                $notification->type = 'SHORT_FEE';
                $notification->save();
            }
            
            //print_r($studentFeeModel->errors); die;

            $transaction->commit();
            return true;
        }
        catch (\Exception $ex) {
            $transaction->rollBack();
            print_r($ex->getMessage());die;
            throw $ex;
        }
        return false;
    }

}
