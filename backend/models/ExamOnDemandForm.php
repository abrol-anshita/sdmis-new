<?php

namespace backend\models;


use Yii;
use common\models\ExamOnDemand;
use common\models\caching\ModelCache;

/**
 * Description of ExamCenterForm
 *
 * @author Pawan Kumar
 */
class ExamOnDemandForm extends \yii\base\Model
{
    public $academic_year_code;
    public $block_code;
    public $exam_center_code;
    public $enrollment_no;
    public $subject_code;
    public $proposed_date;
    public $confirm_date;
    public $attendance;
    public $qr_attendance;
    public $unfair_type;
    public $remarks;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['academic_year_code', 'block_code', 'exam_center_code', 'enrollment_no', 'subject_code', 'proposed_date'], 'required'],
            [['academic_year_code', 'block_code', 'exam_center_code', 'enrollment_no', 'subject_code', 'qr_attendance', 'unfair_type'], 'integer'],
            [['proposed_date', 'confirm_date'], 'safe'],
            [['attendance'], 'string'],
            [['remarks'], 'string', 'max' => 255],
         ];
    }

    public function save()
    {

        $transaction = \Yii::$app->db->beginTransaction();
        try 
        {
            $model = new ExamOnDemand;
            $model->loadDefaultValues(TRUE);
            $model->setAttributes($this->attributes);
            $exam_center_code = (int) $this->exam_center_code;
            $student = \common\models\Student::findByEnrollment($this->enrollment_no);
            $data = [
                'studentId' => $student['id'],
                'examCenterCode' => $exam_center_code,
                'subjectCode' => $model->subject_code,
                'proposeDate' => $this->proposed_date,
            ];
            if (!$model->saveRecord($data)) {
                $this->addErrors($model->getErrors());
                $transaction->rollBack();
                return FALSE;
            }

            $transaction->commit();
        }
        catch (\Exception $ex) {
            $transaction->rollBack();
            throw $ex;
        }
        return TRUE;
    }

}
