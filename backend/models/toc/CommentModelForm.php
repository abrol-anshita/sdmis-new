<?php

namespace backend\models\toc;

use Yii;
use yii\base\Model;

/**
 * Description of CommentModelForm
 *
 * @author Nitish
 */
class CommentModelForm extends Model
{
    /**
     * @var UploadedFile|Null file attribute
     */
    public $student_id;
    public $comment;
    
    /**
     * @return array the validation rules.
     */
    public function rules()
    {
        return [
            [['student_id', 'comment'], 'required'],
            [['student_id'], 'integer'],
            [['comment'], 'string'],
        ];
    }
    
    public function save()
    {
        $transaction = \Yii::$app->db->beginTransaction();
        try {
            if(empty($this->student_id) || empty($this->comment)){
                return false;
            }
            $data = [
                'student_id' => $this->student_id,
                'message' => $this->comment,
                'type' => \common\models\Notification::TYPE_TOC_UPDATE,
                'user_created_by' => Yii::$app->user->id
            ];
            (new \common\models\Notification)->saveNotification($data);
            
            $transaction->commit();
            
            return TRUE;
        }
        catch (\Exception $ex) {
            $transaction->rollBack();
            throw $ex;
        }
    }
}
