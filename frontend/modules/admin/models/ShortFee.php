<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace frontend\modules\admin\models;

use Yii;
use common\models\ExaminationPaper;

/**
 * Description of UploadForm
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
        $studentFeeModel = \common\models\StudentFee::findByStudentId($this->student_id, [
            'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
            'payStatus' => 0,
            'module' => \common\models\StudentFee::MODULE_SHORT_FEE
        ]);
        
        if(empty($studentFeeModel)){
            $studentFeeModel = new \common\models\StudentFee;
            $studentFeeModel->created_by = Yii::$app->user->identity->id;
        }
        
        $studentFeeModel->student_id = $this->student_id;
        $studentFeeModel->stream_code = $this->stream_code;
        $studentFeeModel->module = \common\models\StudentFee::MODULE_SHORT_FEE;
        $studentFeeModel->total_fee = $this->amount;
        $studentFeeModel->modified_by = Yii::$app->user->identity->id;
        
        if($studentFeeModel->save() && !empty($this->comment)){
            $notification = new \common\models\Notification();
            $notification->student_id = $this->student_id;
            $notification->user_id = Yii::$app->user->identity->id;
            $notification->message = $this->comment;
            $notification->save();
            
            return true;
        }
        return true;
    }

}
