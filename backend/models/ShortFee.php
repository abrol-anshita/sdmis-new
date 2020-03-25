<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace backend\models;

use Yii;
use common\models\AccountHead;

/**
 * Description of ShortFee
 *
 * @author Pawan
 */
class ShortFee extends \yii\base\Model
{

    /**
     * @var UploadedFile|Null file attribute
     */
    public $student_id;
    public $amount;
    public $stream_code;
    public $account_head;
    public $short_fee_type;
    public $public_exam_month;
    public $e_service;
    public $comment;
    public $result_account_sub_head;

    /**
     * @return array the validation rules.
     */
    public function rules()
    {
        return [
            [['student_id', 'amount','account_head'], 'required'],
            [['student_id', 'stream_code','account_head','short_fee_type','public_exam_month','e_service','result_account_sub_head'], 'integer'],
            [['amount'], 'number'],
            [['comment'], 'string'],
            [['short_fee_type', 'public_exam_month'], 'required', 'when' => function ($model) {
                return ($model->account_head == AccountHead::TYPE_PUBLIC_EXAMINATION) ? TRUE : FALSE;
            }, 
            'whenClient' => "function (attribute, value) {
                return ($('#shortfee-account_head').val() == '13');
            }"],   
            [['result_account_sub_head'], 'required', 'when' => function ($model) {
                return ($model->account_head == AccountHead::TYPE_RESULT) ? TRUE : FALSE;
            }, 
            'whenClient' => "function (attribute, value) {
                return ($('#shortfee-account_head').val() == '14');
            }"],   
            [['short_fee_type', 'e_service'], 'required', 'when' => function ($model) {
                return ($model->account_head == AccountHead::TYPE_E_SERVICES) ? TRUE : FALSE;
            }, 
            'whenClient' => "function (attribute, value) {
                return ($('#shortfee-account_head').val() == '15');
            }"],           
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
            $studentModel = \common\models\Student::findById($this->student_id, [
                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
            ]);
            if (empty($this->account_head)) {
                throw new \components\exceptions\AppException('Oops !! account head data is missing');
            }
            $params = [
                'accountHead' => $this->account_head,
                'shortFeeType' => $this->short_fee_type
            ];
            if ($this->account_head == AccountHead::TYPE_PUBLIC_EXAMINATION) {
                $params['publicExamMonth'] = $this->public_exam_month;
            }  
            if ($this->account_head == AccountHead::TYPE_E_SERVICES) {
                $params['eservice'] = $this->e_service;
            } 
            if ($this->account_head == AccountHead::TYPE_RESULT) {
                $params['result_account_sub_head'] = $this->result_account_sub_head;
            }  
            $studentFeeModel->account_head= $this->account_head;
            $accountSubHead = AccountHead::getShortFeeAccountHeadData($studentModel,$params);
            $studentFeeModel->account_sub_head = $accountSubHead;
            $academicYearCode = \common\models\AcademicYear::getActiveAcademicYearCode($this->stream_code);
            $studentFeeModel->academic_year_code = $academicYearCode;
            if (!$studentFeeModel->save()) {
                print_r($studentFeeModel->getErrors());die;
            }

            if (!empty($this->comment)) {
                $notification = new \common\models\Notification();
                $notification->student_id = $this->student_id;
                $notification->user_id = Yii::$app->user->identity->id;
                $notification->message = $this->comment;
                $notification->type = 'SHORT_FEE';
                $notification->save();
            }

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
