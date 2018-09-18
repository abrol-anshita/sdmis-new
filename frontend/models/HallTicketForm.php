<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace frontend\models;

/**
 * Description of HallTicketForm
 *
 * @author Pawan
 */
class HallTicketForm extends \yii\base\Model
{

    public $roll_number;
    public $type;

    const TYPE_THEORY = 'theory';
    const TYPE_PRACTICAL = 'practical';

    public $enablePracticalHallTicket = TRUE;
    public $enableTheroyHallTicket = FALSE;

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
            return $modelAQ->asArray()->one();
        }
        else {

            $model = \common\models\PracticalHallTicket::find()
                    ->select(['practical_hall_ticket.*', 'hall_ticket_center.*'])
                    ->where('ROLLNO_N = :rollNumber', [':rollNumber' => $this->roll_number])
                    ->innerJoin('hall_ticket_center', 'hall_ticket_center.AINO_P = practical_hall_ticket.AINO_P')
                    ->asArray()
                    ->one();

            return $model;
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
            if($documentModel !== NULL) {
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

}
