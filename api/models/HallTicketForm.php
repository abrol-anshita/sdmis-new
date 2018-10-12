<?php

namespace api\models;

use Yii;
use yii\base\Model;
use common\models\Course;
use components\Security;

/**
 * Description of HallTicketForm
 *
 * @author Nitish Mallick
 */
class HallTicketForm extends Model
{

    public $roll_number;
    public $type;
    public $data = [];

    const TYPE_THEORY = 'theory';
    const TYPE_PRACTICAL = 'practical';

    public $enablePracticalHallTicket = TRUE;
    public $enableTheroyHallTicket = TRUE;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['roll_number', 'type'], 'required'],
            [['type'], 'string'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'roll_number' => 'Enrollment Number',
            'type' => 'Hall Ticket Type'
        ];
    }

    public function beforeValidate()
    {
        if ($this->type == self::TYPE_THEORY) {
            if (!$this->enableTheroyHallTicket) {
                $this->addError('type', 'Sorry, Theory hall ticket not uploaded yet.');
            }
            if (!$this->__findTheoryModel()) {
                $this->addError('roll_number', 'Invalid Roll Number.');
            }
        }
        else {
            if (!$this->enablePracticalHallTicket) {
                $this->addError('type', 'Sorry, Practical hall ticket not uploaded yet.');
            }
            if (!$this->__findPracticalModel()) {
                $this->addError('roll_number', 'Invalid Roll Number.');
            }
        }

        return parent::beforeValidate();
    }

    public function search()
    {
        if ($this->type == self::TYPE_THEORY) {

            $studentModel = $this->__findTheoryModel();

            $modelAQ = \common\models\TheoryHallTicket::find()
                    ->select(['theory_hall_ticket.*', 'hall_ticket_center.*'])
                    ->where('ROLLNO_N = :rollNumber', [':rollNumber' => $this->roll_number]);
            if ($studentModel['COURSE_CODE'] == \common\models\Course::SECONDARY) {
                $modelAQ->innerJoin('hall_ticket_center', 'hall_ticket_center.CENT_NOX = theory_hall_ticket.CENT_NO');
            }
            else {
                $modelAQ->innerJoin('hall_ticket_center', 'hall_ticket_center.CENT_NOXII = theory_hall_ticket.CENT_NO');
            }
            $model = $modelAQ->asArray()->one();
            if (empty($model)) {
                return false;
            }
            $this->buildStudentData($model);
            return true;
        }
        else if(($this->type == self::TYPE_PRACTICAL)) {

            $model = \common\models\PracticalHallTicket::find()
                    ->select(['practical_hall_ticket.*', 'hall_ticket_center.*'])
                    ->where('ROLLNO_N = :rollNumber', [':rollNumber' => $this->roll_number])
                    ->innerJoin('hall_ticket_center', 'hall_ticket_center.AINO_P = practical_hall_ticket.AINO_P')
                    ->asArray()
                    ->one();
            if (empty($model)) {
                return false;
            }
            
            $this->buildStudentData($model);
            return true;
        }else{
            return false;
        }
    }

    public static function findStudentPhoto($rollNumber)
    {
        $studentModel = \common\models\Student::findByEnrollment($rollNumber);
        if ($studentModel !== NULL) {
            $params = [
                'selectCols' => ['media.cdn_path'],
                'type' => \common\models\StudentDocument::PHOTO,
                'joinMedia' => 'innerJoin',
            ];
            $documentModel = \common\models\StudentDocument::findByStudentId($studentModel['id'], $params);
            if ($documentModel !== NULL) {
                return $documentModel['cdn_path'];
            }
        }

        return FALSE;
    }

    private function __findTheoryModel()
    {
        $model = \common\models\TheoryHallTicket::find()
                ->where('ROLLNO_N = :rollNumber', [':rollNumber' => $this->roll_number])
                ->asArray()
                ->one();
        if ($model === NULL) {
            return FALSE;
        }
        return $model;
    }

    private function __findPracticalModel()
    {
        $model = \common\models\PracticalHallTicket::find()
                ->where('ROLLNO_N = :rollNumber', [':rollNumber' => $this->roll_number])
                ->asArray()
                ->one();
        if ($model === NULL) {
            return FALSE;
        }
        return $model;
    }

    public function buildStudentData($student)
    {
        if(empty($student)){
            return false;
        }
        
        $studentPhoto = self::findStudentPhoto($student['ROLLNO_N']);
        if(!$studentPhoto) {
            if($student['COURSE_CODE'] == Course::SECONDARY) {
               $studentPhoto = Yii::$app->params['existing_learner.s3.uri']. Yii::$app->params['existing_learner.s3.sec_photo'].'/'.strtolower($student['ROLLNO_N']).'.jpg'; 
            }
            else {
               $studentPhoto = Yii::$app->params['existing_learner.s3.uri']. Yii::$app->params['existing_learner.s3.sr_sec_photo'].'/'.strtolower($student['ROLLNO_N']).'.jpg'; 
            }
        }
        
        if(!empty($student['ROLLNO_N'])){
            $encrypt = Security::encrypt(Yii::$app->params['hashKey'], $student['ROLLNO_N']);
            $this->data ['enrollmentNo'] = $encrypt->getData();
        }
        if(!empty($student['COURSE_CODE'])){
            $encrypt = Security::encrypt(Yii::$app->params['hashKey'], Course::getNameByCode($student['COURSE_CODE']));
            $this->data ['Course'] = $encrypt->getData();
        }
        if(!empty($student['NAME'])){
            $encrypt = Security::encrypt(Yii::$app->params['hashKey'], $student['NAME']);
            $this->data ['Name'] = $encrypt->getData();
        }
        if(!empty($student['FNAME'])){
            $encrypt = Security::encrypt(Yii::$app->params['hashKey'], $student['FNAME']);
            $this->data ['FatherName'] = $encrypt->getData();
        }
        if(!empty($student['CENT'])){
            $encrypt = Security::encrypt(Yii::$app->params['hashKey'], $student['CENT']);
            $this->data ['ExamCenterCode'] = $encrypt->getData();
        }
        if(!empty($studentPhoto)){
            $encrypt = Security::encrypt(Yii::$app->params['hashKey'], $studentPhoto);
            $this->data ['Photo'] = $encrypt->getData();
        }
        if(!empty($student['EX_SUB1'])){
            $encrypt = Security::encrypt(Yii::$app->params['hashKey'], $student['EX_SUB1'].'-'.$student['SUBNAME1']);
            $this->data ['subject1'] = $encrypt->getData();
        }
        if(!empty($student['EX_SUB2'])){
            $encrypt = Security::encrypt(Yii::$app->params['hashKey'], $student['EX_SUB2'].'-'.$student['SUBNAME2']);
            $this->data ['subject2'] = $encrypt->getData();
        }
        if(!empty($student['EX_SUB3'])){
            $encrypt = Security::encrypt(Yii::$app->params['hashKey'], $student['EX_SUB3'].'-'.$student['SUBNAME3']);
            $this->data ['subject3'] = $encrypt->getData();
        }
        if(!empty($student['EX_SUB4'])){
            $encrypt = Security::encrypt(Yii::$app->params['hashKey'], $student['EX_SUB4'].'-'.$student['SUBNAME4']);
            $this->data ['subject4'] = $encrypt->getData();
        }
        if(!empty($student['EX_SUB5'])){
            $encrypt = Security::encrypt(Yii::$app->params['hashKey'], $student['EX_SUB5'].'-'.$student['SUBNAME5']);
            $this->data ['subject5'] = $encrypt->getData();
        }
        if(!empty($student['EX_SUB6'])){
            $encrypt = Security::encrypt(Yii::$app->params['hashKey'], $student['EX_SUB6'].'-'.$student['SUBNAME6']);
            $this->data ['subject6'] = $encrypt->getData();
        }
        if(!empty($student['EX_SUB7'])){
            $encrypt = Security::encrypt(Yii::$app->params['hashKey'], $student['EX_SUB7'].'-'.$student['SUBNAME7']);
            $this->data ['subject7'] = $encrypt->getData();
        }
    }

}
