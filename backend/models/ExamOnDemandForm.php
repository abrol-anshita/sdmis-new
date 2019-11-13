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
            [['exam_center_code', 'enrollment_no', 'subject_code', 'proposed_date'], 'required'],
            [['exam_center_code', 'enrollment_no', 'subject_code', 'qr_attendance', 'unfair_type'], 'integer'],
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
            $examCenterCode = (int) $this->exam_center_code;
            $proposedDate = date('Y-m-d', strtotime($this->proposed_date));
            $confirmDate = date('Y-m-d', strtotime($this->confirm_date));
            if(!empty($examCenterCode)){
                $model = \common\models\ExamCenterCalendar::findByExamCenterCode($examCenterCode, ['resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT]);
                if ($model === NULL) {
                    throw new \components\exceptions\AppException("Sorry, You trying to access exam center doesn't exist or deleted.");
                }
            }
            if(!empty($proposedDate)){
                $model = \common\models\ExamCenterCalendar::findByExamDate($proposedDate, ['resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT]);
                if ($model === NULL) {
                    throw new \components\exceptions\AppException("Sorry, You trying to access exam center doesn't exist or deleted.");
                }
            }
            $examOnDemandModel = new ExamOnDemand;
            $examOnDemandModel->loadDefaultValues(TRUE);
            $examOnDemandModel->setAttributes($this->attributes);
            $studentModel = \common\models\Student::findByEnrollment($this->enrollment_no);
            if ($studentModel === NULL) {
                throw new \components\exceptions\AppException("Oops! You are trying to access this student doesn't exist or deleted.");
            }
            $data = [
                'studentId' => $studentModel['id'],
                'subjectCode' => $examOnDemandModel->subject_code,
                'examCenterCode' => $examCenterCode,
                'proposeDate' => $proposedDate,
                'confirmDate' => $confirmDate
            ];
            if (!$examOnDemandModel->saveRecord($data)) {
                $this->addErrors($examOnDemandModel->getErrors());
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
