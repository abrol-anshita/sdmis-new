<?php

namespace api\models;

use Yii;
use yii\base\Model;
use common\models\Course;
use components\Security;
use common\models\Student;
use common\models\caching\ModelCache;

/**
 * Description of HallTicketForm
 *
 * @author Nitish Mallick
 */
class HallTicketForm extends Model
{

    public $roll_number;
    public $type;
    public $data = '';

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
                return Yii::$app->amazons3->getPrivateMediaUrl($documentModel['cdn_path']);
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
        
        $list = [];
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
            $list['enrollmentNo'] = $student['ROLLNO_N'];
        }
        if(!empty($student['COURSE_CODE'])){
            $list['Course'] = Course::getNameByCode($student['COURSE_CODE']);
        }
        if(!empty($student['NAME'])){
            $list['Name'] = $student['NAME'];
        }
        if(!empty($student['FNAME'])){
            $list['FatherName'] = $student['FNAME'];
        }
        if(!empty($student['CENT'])){
            $list['ExamCenterCode'] = $student['CENT'];
        }
        if(!empty($studentPhoto)){
            $list['Photo'] = $studentPhoto;
        }
        if(!empty($student['EX_SUB1'])){
            $list['subject1'] = $student['EX_SUB1'].'-'.$student['SUBNAME1'];
        }
        if(!empty($student['EX_SUB2'])){
            $list['subject2'] = $student['EX_SUB2'].'-'.$student['SUBNAME2'];
        }
        if(!empty($student['EX_SUB3'])){
            $list['subject3'] = $student['EX_SUB3'].'-'.$student['SUBNAME3'];
        }
        if(!empty($student['EX_SUB4'])){
            $list['subject4'] = $student['EX_SUB4'].'-'.$student['SUBNAME4'];
        }
        if(!empty($student['EX_SUB5'])){
            $list['subject5'] = $student['EX_SUB5'].'-'.$student['SUBNAME5'];
        }
        if(!empty($student['EX_SUB6'])){
            $list['subject6'] = $student['EX_SUB6'].'-'.$student['SUBNAME6'];
        }
        if(!empty($student['EX_SUB7'])){
            $list['subject7'] = $student['EX_SUB7'].'-'.$student['SUBNAME7'];
        }
        
        foreach ($list as $key => $value) {
            $this->data .= "{$key}={$value}|";
        }
        $encrypt = Security::encrypt(Yii::$app->params['hashKey'], $this->data);
        $this->data = $encrypt->getData();
    }
    
    public function searchOndemand()
    {
        $student = Student::findByEnrollment($this->roll_number);
        if(empty($student)){
            return false;
        }
        if (!\yii\helpers\ArrayHelper::isIn($student['application_status'], [Student::APPLICATION_STATUS_APPROVED, Student::APPLICATION_STATUS_PROVISIONAL_APPROVED])) {
            return false;
        }
        
        $queryParams = [];
        $queryParams['resultCount'] = ModelCache::RETURN_ALL;
        $queryParams['resultFormat'] = ModelCache::RETURN_TYPE_OBJECT;
        $queryParams['joinStudent'] = 'student';
        $queryParams['joinSubject'] = 'subject';
        $queryParams['joinCourse'] = 'course';
        $queryParams['payStatus'] = Student::PAY_STATUS_PAID;
        $queryParams['applicationStatus'] = Student::APPLICATION_STATUS_APPROVED;
        $queryParams['enrollmentIsNotNull'] = TRUE;
        $queryParams['orderBy'] = ['exam_on_demand.proposed_date' => SORT_ASC];
        $queryParams['proposedFromDate'] = date('Y-m-d');

        $examOnDemandModel = \common\models\ExamOnDemand::findByStudentId($student['id'], $queryParams);

        $option['type'] = \common\models\StudentDocument::PHOTO;
        $studentPhoto = \common\models\StudentDocument::getStudentPhotoForAttendance($student['id'], $option);
        
        $list = [];
        
        if(!empty($student['enrollment_no'])){
            $list['enrollmentNo'] = $student['enrollment_no'];
        }
        
        if(!empty($student['name'])){
            $list['name'] = $student['name'];
        }
        if(!empty($student['father_name'])){
            $list['fatherName'] = $student['father_name'];
        }
        if(!empty($student['mother_name'])){
            $list['motherName'] = $student['mother_name'];
        }
        if(!empty($student['gender'])){
            $list['gender'] = $student['gender'];
        }
        if(!empty($student['date_of_birth'])){
            $list['dob'] = date('d-m-Y', strtotime($student['date_of_birth']));
        }
        if(!empty($student['course_code'])){
            $list['course'] = Course::getNameByCode($student['course_code']);
        }
        if(!empty($studentPhoto)){
            $list['photo'] = $studentPhoto;
        }
        
        $examCentreModel = NULL;
        foreach ($examOnDemandModel as $key => $value){
            $examCentreModel = $value->examCenterCode;
            $list['subjects'][] = [
                'name' => $value->subject_code.'-'.$value->subjectCode->name,
                'date' => date('d-m-Y', strtotime($value->confirm_date)),
                'restricted_category' => 0
            ];
        }
        
        if(!empty($examCentreModel)){
            $list['examCenter'] = [
                'code' => $examCentreModel->code,
                'name' => $examCentreModel->name,
                'address1' => $examCentreModel->address,
                'address2' => $examCentreModel->address1,
                'address3' => $examCentreModel->address2,
                'districtName' => $examCentreModel->stateCode->name,
                'stateName' => $examCentreModel->stateCode->stateCode->name,
                'countryName' => $examCentreModel->countryCode->name,
                'pincode' => $examCentreModel->pincode,
                'stdCode' => NULL,
                'phone' => NULL,
                'mobile' => NULL,
            ];
        }
        
//        foreach ($list as $key => $value) {
//            $this->data .= "{$key}={$value}|";
//        }
        
//        $encrypt = Security::encrypt(Yii::$app->params['hashKey'], $this->data);
        $this->data = $list;
        
        return true;
    }
}
