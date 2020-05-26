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
            if(empty($this->student_id)){
                return false;
            }
            $studentModel = Student::findById($this->student_id, [
                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
            ]);
            $studentModel->marksheet_received = $this->status;
            $studentModel->save(true, ['marksheet_received']);
            $transaction->commit();
            return TRUE;
        }
        catch (\Exception $ex) {
            $transaction->rollBack();
            throw $ex;
        }
    }
}
