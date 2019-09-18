<?php

namespace frontend\models;

use Yii;
use common\models\StudentEservice;
use common\models\Eservice;

/**
 * Description of ChangeExamCenterModel
 *
 * @author Nitish
 */
class ChangeExamCenterModel extends \yii\base\Model
{

    public $current_exam_center_id;
    public $exam_center_id;
    public $student_id;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['exam_center_id'], 'required', 'message' => 'Exam Centre can\'t be blank'],
            [['exam_center_id', 'current_exam_center_id', 'student_id'], 'integer'],
        ];
    }

    public function save()
    {
        try {
            $transaction = Yii::$app->db->beginTransaction();
            
            $model = new StudentEservice();
            $model->eservice_id = Eservice::CHANGE_EXAM_CENTER;
            $model->student_id = $this->student_id;
            $model->updated_details = $this->exam_center_id;
            $model->previous_details = $this->current_exam_center_id;
            $model->media_id = NULL;
            $model->previous_media_id = NULL;
            $model->comments = NULL;
            $model->document = NULL;
            $model->delivery_mode = NULL;
            $model->student_fees_id = NULL;
            $model->document =NULL;
            $model->created_by = $this->student_id;
            $model->modified_by = $this->student_id;
            $model->status = StudentEservice::IS_NOT_PROCESS;
            if ($model->save()) {
                $studentEserviceId = $model->id;
                StudentEservice::generateRequestId($model->eservice_id, $studentEserviceId);
            }
            $transaction->commit();
        }
        catch (\Exception $ex) {
            $transaction->rollBack();
            throw new \components\exceptions\AppException($ex->getMessage());
        }
        return true;
    }

}
