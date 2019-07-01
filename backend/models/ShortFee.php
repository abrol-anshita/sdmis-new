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
    public $comment;

    /**
     * @return array the validation rules.
     */
    public function rules()
    {
        return [
            [['student_id', 'amount'], 'required'],
            [['student_id', 'stream_code'], 'integer'],
            [['amount'], 'number'],
            [['comment'], 'string']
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
            $accountHeadArr = AccountHead::getShortFeeAccountHeadData($studentModel);
            if (empty($accountHeadArr)) {
                throw new \components\exceptions\AppException('Oops !! account head data is missing');
            }
            $studentFeeModel->account_head = $accountHeadArr['accountHead'];
            $studentFeeModel->account_sub_head = $accountHeadArr['accountSubHead'];
            $academicYearCode = \common\models\AcademicYear::getActiveAcademicYearCode($this->stream_code);
            $studentFeeModel->academic_year_code = $academicYearCode;
            if (!$studentFeeModel->save()) {
                throw $ex;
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
            print_r($ex->getMessage());
            die;
            throw $ex;
        }
        return false;
    }

}
