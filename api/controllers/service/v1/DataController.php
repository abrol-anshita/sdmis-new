<?php

namespace api\controllers\service\v1;

use Yii;
use common\models\caching\ModelCache;
/**
 * Description of AuthController
 *
 * @author Nitish Mallick
 */
class DataController extends \api\controllers\service\base\BaseApiController
{
    protected $authentication = FALSE;
    
    public function actionIndex()
    {
        $postParams = Yii::$app->request->post();
        if (empty($postParams['authToken'])) {
            return $this->outputResponse($this->badRequest, ['message' => 'Auth token can not be blank'], []);
        }
        
        if (empty($postParams['enrollmentNo'])) {
            return $this->outputResponse($this->badRequest, ['message' => 'Enrollment number can not be blank'], []);
        }
        
        if($postParams['authToken'] != Yii::$app->params['apiAuthToken']){
            return $this->outputResponse($this->badRequest, ['message' => 'Invalid Auth Token'], []);
        }
        
        $studentModelExist = $this->getStudentData($postParams['enrollmentNo'], true);

        if(!$studentModelExist){
            return $this->outputResponse($this->badRequest, ['message' => 'Invalid enrollment number'], []);
        }
        
        return $this->outputResponse($this->statusCode, [], $this->getStudentData($postParams['enrollmentNo']));
        
    }
    
    public function  actionStudentExist()
    {
        $postParams = Yii::$app->request->post();
        if (empty($postParams['authToken'])) {
            return $this->outputResponse($this->badRequest, ['message' => 'Auth token can not be blank'], []);
        }
        
        if (empty($postParams['enrollmentNo'])) {
            return $this->outputResponse($this->badRequest, ['message' => 'Enrollment number can not be blank'], []);
        }
        
        if($postParams['authToken'] != Yii::$app->params['apiAuthToken']){
            return $this->outputResponse($this->badRequest, ['message' => 'Invalid Auth Token'], []);
        }
        
        $studentModelExist = \common\models\Student::findByEnrollment($postParams['enrollmentNo']);

        if(!$studentModelExist){
            return $this->outputResponse($this->badRequest, ['message' => 'Invalid enrollment number'], []);
        }
        
        return $this->outputResponse($this->statusCode, [], ['studentExist' => TRUE]);
        
        
    }
    public function getStudentData($enrollmentNo, $preview = false)
    {
        $list = [];
        $result = \common\models\StudentRecheckSubject::getResult($enrollmentNo, true, false);
        if (empty($result['data'])) {
            $result = \common\models\StudentRecheckSubject::getResult($enrollmentNo, false, true);
        }
        if($preview == true){
            if(empty($result['data'])){
                return false;
            }
            $courseCode = $this->getCourseName($enrollmentNo);
            if($courseCode != \common\models\Course::SENIOR_SECONDARY){
                return false;
            }
        }
        if(empty($result['data'])){
            return $list = [];
        }
        $studentModel = $result['data'];
        $list['exam_year'] = $studentModel['EX_YR'];
        $list['enrollment_no'] = $studentModel['OLROLL'];
        $nameArr = explode(' ', $studentModel['NAME']);
        if(!empty($nameArr[0])){
            $list['first_name'] = $nameArr[0];
        }
        if(!empty($nameArr[1])){
            $list['middle_name'] = $nameArr[1];
        }
        if(!empty($nameArr[2])){
            $list['last_name'] = $nameArr[2];
        }
        $list['father_name'] = $studentModel['FNAME'];
        $list['mother_name'] = $studentModel['MNAME'];
        $list['dob'] = $studentModel['BDATE'];
        $list['gender'] = NULL;
        $list['category'] = NULL;
        if(empty($list['dob'])){
            $studentData = \common\models\Student::findByEnrollment($enrollmentNo);
            if(!empty($studentData)){
                $list['dob'] = $studentData['date_of_birth'];
                $list['gender'] = $studentData['gender'];
                if(!empty($studentData['social_class_id'])){
                    $list['category'] = \common\models\ListType::getListTypeName($studentData['social_class_id']);
                }    
            }else {
                $studentData = \common\models\ExistingStudent::findByEnrollmentNo($enrollmentNo);
                if(!empty($studentData)){
                    $list['dob'] = date('Y-m-d', strtotime($studentData['BDATE']));
                    if ($studentData['SEX'] == 1) {
                        $list['gender'] = 'male';
                    }
                    elseif ($studentData['SEX'] == 2) {
                        $list['gender'] = 'female';
                    }
                    elseif ($studentData['SEX'] == 3) {
                        $list['gender'] = 'transgender';
                    }
                }
            }
        }
        if($studentModel['OLTOT1'] > 0){
            $list['result']['subject1']['code'] = trim($studentModel['OLSUB1']);
            $list['result']['subject1']['name'] = trim($studentModel['SUBNAME1']);
            $list['result']['subject1']['marks'] = trim($studentModel['OLTOT1']);
        }
        
        if($studentModel['OLTOT2'] > 0){
            $list['result']['subject2']['code'] = trim($studentModel['OLSUB2']);
            $list['result']['subject2']['name'] = trim($studentModel['SUBNAME2']);
            $list['result']['subject2']['marks'] = trim($studentModel['OLTOT2']);
        }
        if($studentModel['OLTOT3'] > 0){
            $list['result']['subject3']['code'] = trim($studentModel['OLSUB3']);
            $list['result']['subject3']['name'] = trim($studentModel['SUBNAME3']);
            $list['result']['subject3']['marks'] = trim($studentModel['OLTOT3']);
        }
        if($studentModel['OLTOT4'] > 0){
            $list['result']['subject4']['code'] = trim($studentModel['OLSUB4']);
            $list['result']['subject4']['name'] = trim($studentModel['SUBNAME4']);
            $list['result']['subject4']['marks'] = trim($studentModel['OLTOT4']);
        }
        if($studentModel['OLTOT5'] > 0){
            $list['result']['subject5']['code'] = trim($studentModel['OLSUB5']);
            $list['result']['subject5']['name'] = trim($studentModel['SUBNAME5']);
            $list['result']['subject5']['marks'] = trim($studentModel['OLTOT5']);
        }
        if($studentModel['OLTOT6'] > 0){
            $list['result']['subject6']['code'] = trim($studentModel['OLSUB6']);
            $list['result']['subject6']['name'] = trim($studentModel['SUBNAME6']);
            $list['result']['subject6']['marks'] = trim($studentModel['OLTOT6']);
        }
        if($studentModel['OLTOT7'] > 0){
            $list['result']['subject7']['code'] = trim($studentModel['OLSUB7']);
            $list['result']['subject7']['name'] = trim($studentModel['SUBNAME7']);
            $list['result']['subject7']['marks'] = trim($studentModel['OLTOT7']);
        }
        
        if(in_array($studentModel['OLTRES'], ['PASS', 'ADDL', 'IMPR', 'IM', '4P', '8I', 'IN'])){
            $list['result']['status'] = 'Passed';
        }elseif(in_array($studentModel['OLTRES'], ['XXXX'])){
            $list['result']['status'] = 'Failed';
        }elseif(in_array($studentModel['OLTRES'], ['RW', 'RL', 'CN', NULL])){
            $list['result']['status'] = 'Withheld';
        }
        return $list;
    }
    
    public function getCourseName($enrollmentNo)
    {
        $courseCode = 0;
        if(strlen($enrollmentNo) == 9){
            $courseCode = $enrollmentNo[5];
        }elseif(strlen($enrollmentNo) == 11){
            $code = substr($enrollmentNo, 0, 2);
            if($code == '90' || $code == '91' || $code == '92' || $code == '93'){
                $courseCode = $enrollmentNo[5];
            }else{
                $courseCode = $enrollmentNo[7];
            } 
        }elseif(strlen($enrollmentNo) == 12){
            $code = substr($enrollmentNo, 0, 2);
            if($code == '90' || $code == '92' || $code == '93'){
                $courseCode = $enrollmentNo[6];
            }else{
                $courseCode = $enrollmentNo[8];
            }
        }
        return $courseCode;
    }
    
     public function actionVerifyStudent(){
        $postParams = Yii::$app->request->post();
        if (empty($postParams)) {
            return $this->outputResponse($this->badRequest, ['message' => 'empty parameters.']);
        }
        if (empty($postParams['apiAuthToken']) || ($postParams['apiAuthToken'] != Yii::$app->params['apiAuthToken'])) {
            return $this->outputResponse($this->badRequest, ['message' => 'Invalid auth token.']);
        }
        
        if (empty($postParams['studentIdentity'])) {
            return $this->outputResponse($this->badRequest, ['message' => 'Enrollment no / Reference No cannot be empty']);
        }
        
        // Fetching from current srudents
         $studentModel = \common\models\Student::findByEnrollOrRef($postParams['studentIdentity'],[
            'selectCols' => ['id','name', 'gender', 'social_class_id', 'email', 'mobile_no',
                'date_of_birth', 'reference_no', 'enrollment_no', 'course_code','regional_code'],
            //'resultFormat'=> ModelCache::RETURN_TYPE_OBJECT
        ]);
        
        if (!empty($studentModel)) {
            $list = array();
            $list = $studentModel;

            $subjects = \common\models\StudentSubject::findByStudentId($studentModel['id'],
                    ['resultCount' => ModelCache::RETURN_ALL]);
            if(!empty($subjects)){
                foreach($subjects as $key => $val){
                    $list['subjects'][] = $val['subject_code'];
                }
            }
           return $this->outputResponse(200, [], $list);
        }
        
        // Fetching from existing students
        $studentModel = \common\models\ExistingStudent::findByEnrollOrRef($postParams['studentIdentity'],[
        'selectCols' => ['id','NAME', 'SEX', 'social_class_id', 'EMAIL', 'MOBILE',
            'BDATE', 'ENROL', 'ENROL_N', 'COURSE','REGION'],
        ]);
        if (empty($studentModel)) {
             return $this->outputResponse($this->badRequest, ['message' => 'Invalid student details']);
        }
       
        
        $list = array();

        //Mapping of Fields 
        $list['id'] = $studentModel['id'];
        $list['name'] = $studentModel['NAME'];
        $list['gender'] = $studentModel['SEX'] == 1 ? "male": "female";
        $list['social_class_id'] = $studentModel['social_class_id'];
        $list['email'] = $studentModel['EMAIL'];
        $list['mobile_no'] = $studentModel['MOBILE'];
        $list['date_of_birth'] = $studentModel['BDATE'];
        $list['reference_no'] = $studentModel['ENROL'];
        $list['enrollment_no'] = $studentModel['ENROL_N'];
        $list['course_code'] = $studentModel['COURSE'];
        $list['regional_code'] = $studentModel['REGION'];
        
        $subjects = \common\models\ExistingStudentSubject::findByStudentId($studentModel['id'],
                ['resultCount' => ModelCache::RETURN_ALL]);
        if(!empty($subjects)){
            foreach($subjects as $key => $val){
                $list['subjects'][] = $val['subject_code'];
            }
        }
      
        return $this->outputResponse(200, [], $list);
    }
}
