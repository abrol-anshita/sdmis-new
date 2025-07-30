<?php

namespace api\controllers\service\v1;

use common\models\caching\ModelCache;
use common\models\Student;
use common\models\LogStudentApi;
use common\models\LogStudentProfile;
use Yii;

/**
 * Description of AuthController
 *
 * @author Nitish Mallick
 */
class DataController extends \api\controllers\service\base\BaseApiController
{
    protected $authentication = false;
    protected $studentDataApiAuthentication = false;

    public function beforeAction($action)
    {
        if (Yii::$app->controller->action->id == 'push-students-data' ) {
            $this->studentDataApiAuthentication = true;
        }
        $this->encryption = true;
        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        $postParams = Yii::$app->request->post();
        if (empty($postParams['authToken'])) {
            return $this->outputResponse($this->badRequest, ['message' => 'Auth token can not be blank'], []);
        }

        if (empty($postParams['enrollmentNo'])) {
            return $this->outputResponse($this->badRequest, ['message' => 'Enrollment number can not be blank'], []);
        }

        if ($postParams['authToken'] != Yii::$app->params['apiAuthToken']) {
            return $this->outputResponse($this->badRequest, ['message' => 'Invalid Auth Token'], []);
        }

        $studentModelExist = $this->getStudentData($postParams['enrollmentNo'], true);

        if (!$studentModelExist) {
            return $this->outputResponse($this->badRequest, ['message' => 'Invalid enrollment number'], []);
        }

        return $this->outputResponse($this->statusCode, [], $this->getStudentData($postParams['enrollmentNo']));

    }

    public function actionStudentExist()
    {
        $postParams = Yii::$app->request->post();
        if (empty($postParams['authToken'])) {
            return $this->outputResponse($this->badRequest, ['message' => 'Auth token can not be blank'], []);
        }

        if (empty($postParams['enrollmentNo'])) {
            return $this->outputResponse($this->badRequest, ['message' => 'Enrollment number can not be blank'], []);
        }

        if ($postParams['authToken'] != Yii::$app->params['apiAuthToken']) {
            return $this->outputResponse($this->badRequest, ['message' => 'Invalid Auth Token'], []);
        }

        $studentModelExist = Student::findByEnrollment($postParams['enrollmentNo']);

        if (!$studentModelExist) {
            return $this->outputResponse($this->badRequest, ['message' => 'Invalid enrollment number'], []);
        }

        return $this->outputResponse($this->statusCode, [], ['studentExist' => true]);

    }
    public function getStudentData($enrollmentNo, $preview = false)
    {
        $list = [];
        $result = \common\models\StudentRecheckSubject::getResult($enrollmentNo, true, false);
        if (empty($result['data'])) {
            $result = \common\models\StudentRecheckSubject::getResult($enrollmentNo, false, true);
        }
        if ($preview == true) {
            if (empty($result['data'])) {
                return false;
            }
            $courseCode = $this->getCourseName($enrollmentNo);
            if ($courseCode != \common\models\Course::SENIOR_SECONDARY) {
                return false;
            }
        }
        if (empty($result['data'])) {
            return $list = [];
        }
        $studentModel = $result['data'];
        $list['exam_year'] = $studentModel['EX_YR'];
        $list['enrollment_no'] = $studentModel['OLROLL'];
        $nameArr = explode(' ', $studentModel['NAME']);
        if (!empty($nameArr[0])) {
            $list['first_name'] = $nameArr[0];
        }
        if (!empty($nameArr[1])) {
            $list['middle_name'] = $nameArr[1];
        }
        if (!empty($nameArr[2])) {
            $list['last_name'] = $nameArr[2];
        }
        $list['father_name'] = $studentModel['FNAME'];
        $list['mother_name'] = $studentModel['MNAME'];
        $list['dob'] = $studentModel['BDATE'];
        $list['gender'] = null;
        $list['category'] = null;
        if (empty($list['dob'])) {
            $studentData = Student::findByEnrollment($enrollmentNo);
            if (!empty($studentData)) {
                $list['dob'] = $studentData['date_of_birth'];
                $list['gender'] = $studentData['gender'];
                if (!empty($studentData['social_class_id'])) {
                    $list['category'] = \common\models\ListType::getListTypeName($studentData['social_class_id']);
                }
            } else {
                $studentData = \common\models\ExistingStudent::findByEnrollmentNo($enrollmentNo);
                if (!empty($studentData)) {
                    $list['dob'] = date('Y-m-d', strtotime($studentData['BDATE']));
                    if ($studentData['SEX'] == 1) {
                        $list['gender'] = 'male';
                    } elseif ($studentData['SEX'] == 2) {
                        $list['gender'] = 'female';
                    } elseif ($studentData['SEX'] == 3) {
                        $list['gender'] = 'transgender';
                    }
                }
            }
        }
        if ($studentModel['OLTOT1'] > 0) {
            $list['result']['subject1']['code'] = trim($studentModel['OLSUB1']);
            $list['result']['subject1']['name'] = trim($studentModel['SUBNAME1']);
            $list['result']['subject1']['marks'] = trim($studentModel['OLTOT1']);
        }

        if ($studentModel['OLTOT2'] > 0) {
            $list['result']['subject2']['code'] = trim($studentModel['OLSUB2']);
            $list['result']['subject2']['name'] = trim($studentModel['SUBNAME2']);
            $list['result']['subject2']['marks'] = trim($studentModel['OLTOT2']);
        }
        if ($studentModel['OLTOT3'] > 0) {
            $list['result']['subject3']['code'] = trim($studentModel['OLSUB3']);
            $list['result']['subject3']['name'] = trim($studentModel['SUBNAME3']);
            $list['result']['subject3']['marks'] = trim($studentModel['OLTOT3']);
        }
        if ($studentModel['OLTOT4'] > 0) {
            $list['result']['subject4']['code'] = trim($studentModel['OLSUB4']);
            $list['result']['subject4']['name'] = trim($studentModel['SUBNAME4']);
            $list['result']['subject4']['marks'] = trim($studentModel['OLTOT4']);
        }
        if ($studentModel['OLTOT5'] > 0) {
            $list['result']['subject5']['code'] = trim($studentModel['OLSUB5']);
            $list['result']['subject5']['name'] = trim($studentModel['SUBNAME5']);
            $list['result']['subject5']['marks'] = trim($studentModel['OLTOT5']);
        }
        if ($studentModel['OLTOT6'] > 0) {
            $list['result']['subject6']['code'] = trim($studentModel['OLSUB6']);
            $list['result']['subject6']['name'] = trim($studentModel['SUBNAME6']);
            $list['result']['subject6']['marks'] = trim($studentModel['OLTOT6']);
        }
        if ($studentModel['OLTOT7'] > 0) {
            $list['result']['subject7']['code'] = trim($studentModel['OLSUB7']);
            $list['result']['subject7']['name'] = trim($studentModel['SUBNAME7']);
            $list['result']['subject7']['marks'] = trim($studentModel['OLTOT7']);
        }

        if (in_array($studentModel['OLTRES'], ['PASS', 'ADDL', 'IMPR', 'IM', '4P', '8I', 'IN'])) {
            $list['result']['status'] = 'Passed';
        } elseif (in_array($studentModel['OLTRES'], ['XXXX'])) {
            $list['result']['status'] = 'Failed';
        } elseif (in_array($studentModel['OLTRES'], ['RW', 'RL', 'CN', null])) {
            $list['result']['status'] = 'Withheld';
        }
        return $list;
    }

    public function getCourseName($enrollmentNo)
    {
        $courseCode = 0;
        if (strlen($enrollmentNo) == 9) {
            $courseCode = $enrollmentNo[5];
        } elseif (strlen($enrollmentNo) == 11) {
            $code = substr($enrollmentNo, 0, 2);
            if ($code == '90' || $code == '91' || $code == '92' || $code == '93') {
                $courseCode = $enrollmentNo[5];
            } else {
                $courseCode = $enrollmentNo[7];
            }
        } elseif (strlen($enrollmentNo) == 12) {
            $code = substr($enrollmentNo, 0, 2);
            if ($code == '90' || $code == '92' || $code == '93') {
                $courseCode = $enrollmentNo[6];
            } else {
                $courseCode = $enrollmentNo[8];
            }
        }
        return $courseCode;
    }

    public function actionVerifyStudent()
    {
        $postParams = Yii::$app->request->post();

        if (empty($postParams)) {
            return $this->outputResponse($this->badRequest, ['message' => 'empty parameters.'], null);
        }
        if (empty($postParams['apiAuthToken']) || ($postParams['apiAuthToken'] != Yii::$app->params['apiAuthToken'] && $postParams['apiAuthToken'] != Yii::$app->params['bleapAuthToken'])) {
            return $this->outputResponse($this->badRequest, ['message' => 'Invalid auth token.'], null);
        }

        if (empty($postParams['studentIdentity'])) {
            return $this->outputResponse($this->badRequest, ['message' => 'Enrollment no / Reference No cannot be empty'], null);
        }

        // Fetching from current srudents
        $studentModel = Student::findByEnrollOrRef($postParams['studentIdentity'], [
            'selectCols' => ['id', 'name', 'reference_no', 'enrollment_no', 'course_code', 'regional_code'],
            //'resultFormat'=> ModelCache::RETURN_TYPE_OBJECT
        ]);

        if (empty($studentModel)) {
            // Fetching from existing students
            $studentModel = \common\models\ExistingStudent::findByEnrollOrRef($postParams['studentIdentity'], [
                'selectCols' => ['id', 'NAME as name', 'ENROL as enrollment_no', 'ENROL_N as reference_no', 'COURSE as course_code', 'REGION as regional_code'],
            ]);
        }

        if (empty($studentModel)) {
            return $this->outputResponse($this->badRequest, ['message' => 'Invalid student details'], null);
        }

        $list = array();
        $list = $studentModel;

        $subjects = \common\models\StudentSubject::findByStudentId($studentModel['id'],
            ['resultCount' => ModelCache::RETURN_ALL]);

        if (!empty($subjects)) {
            foreach ($subjects as $key => $val) {
                $list['subjects'][] = $val['subject_code'];
            }
        }

        $bleapStudentLogModel = new \common\models\BleapStudentLog();
        $bleapStudentLogModel->student_id = $studentModel['id'];
        $bleapStudentLogModel->type = \common\models\BleapStudentLog::TYPE_PULL;
        if ($postParams['apiAuthToken'] == Yii::$app->params['bleapAuthToken']) {
            $bleapStudentLogModel->source = \common\models\BleapStudentLog::SOURCE_BLEAP;
        } else {
            $bleapStudentLogModel->source = \common\models\BleapStudentLog::SOURCE_VIRTUAL;
        }
        $bleapStudentLogModel->request = json_encode($postParams);
        $bleapStudentLogModel->response = json_encode($list);
        $bleapStudentLogModel->save();

        unset($list['id']);
        return $this->outputResponse(200, null, $list);
    }

    public function actionStudentTmaSubjects()
    {
        $postParams = Yii::$app->request->post();

        if (empty($postParams)) {
            return $this->outputResponse($this->badRequest, ['message' => 'empty parameters.'], null);
        }
        if (empty($postParams['apiAuthToken']) || ($postParams['apiAuthToken'] != Yii::$app->params['apiAuthToken'] && $postParams['apiAuthToken'] != Yii::$app->params['bleapAuthToken'])) {
            return $this->outputResponse($this->badRequest, ['message' => 'Invalid auth token.'], null);
        }

        if (empty($postParams['studentIdentity'])) {
            return $this->outputResponse($this->badRequest, ['message' => 'Enrollment no / Reference No cannot be empty'], null);
        }

        // Fetching from current srudents
        $studentModel = Student::findByEnrollOrRef($postParams['studentIdentity'], [
            'selectCols' => ['student.id', 'student.name', 'student.reference_no', 'student.enrollment_no', 'student.course_code', 'student.block_code', 'student.stream_code', 'student.academic_year_code', 'student.pay_status', 'student.application_status', 'study_center.code as study_centre_code'],
            'joinStudyCenter' => 'innerJoin',
            // 'payStatus' => Student::PAY_STATUS_PAID,
            // 'isNotNullEnrollment' => true,
            // 'applicationStatus' => Student::APPLICATION_STATUS_APPROVED,
            // 'blockCode' => \common\models\Block::BLOCK_1CODE,
            // 'streamCode' => \common\models\Stream::STREAM_1CODE,
            // 'academicYearCode' => \common\models\AcademicYear::ACADEMIC_YEAR_2021,
            //'resultFormat'=> ModelCache::RETURN_TYPE_OBJECT
        ]);

        if (empty($studentModel)) {
            return $this->outputResponse($this->badRequest, ['message' => 'Invalid student details'], null);
        }

        if ($studentModel['application_status'] != Student::APPLICATION_STATUS_APPROVED) {
            return $this->outputResponse($this->badRequest, ['message' => 'Invalid payment status - ' . Student::getApplicationStatusNameById($studentModel)], null);
        }

        if ($studentModel['pay_status'] != Student::PAY_STATUS_PAID) {
            return $this->outputResponse($this->badRequest, ['message' => 'Invalid payment status - ' . Student::getPaymentStatus($studentModel['pay_status'])], null);
        }
        if (!in_array($studentModel['academic_year_code'], [
            \common\models\AcademicYear::ACADEMIC_YEAR_2017,
            \common\models\AcademicYear::ACADEMIC_YEAR_2018,
            \common\models\AcademicYear::ACADEMIC_YEAR_2019,
            \common\models\AcademicYear::ACADEMIC_YEAR_2020, \common\models\AcademicYear::ACADEMIC_YEAR_2021,
        ])) {
            return $this->outputResponse($this->badRequest, ['message' => 'Invalid academic year code - ' . $studentModel['academic_year_code']], null);
        }

        if ($studentModel['stream_code'] != \common\models\Stream::STREAM_1CODE) {
            return $this->outputResponse($this->badRequest, ['message' => 'Invalid stream code - ' . $studentModel['stream_code']], null);
        }

        if (!in_array($studentModel['block_code'], [\common\models\Block::BLOCK_1CODE, \common\models\Block::BLOCK_2CODE])) {
            return $this->outputResponse($this->badRequest, ['message' => 'Invalid block code - ' . $studentModel['block_code']], null);
        }

        $list = array();
        $list = $studentModel;

        $subjects = \common\models\StudentSubject::findByStudentId($studentModel['id'], [
            'isNullTMAMarks' => true,
            'isNullTMAReceived' => true,
            'resultCount' => ModelCache::RETURN_ALL,
        ]);
        $list['subjects'] = null;
        if (!empty($subjects)) {
            foreach ($subjects as $key => $val) {
                $list['subjects'][] = $val['subject_code'];
            }
        } else {
            return $this->outputResponse($this->badRequest, ['message' => 'No subject available for TMA'], null);
        }

        $bleapStudentLogModel = new \common\models\BleapStudentLog();
        $bleapStudentLogModel->student_id = $studentModel['id'];
        $bleapStudentLogModel->type = \common\models\BleapStudentLog::TYPE_PULL;
        if ($postParams['apiAuthToken'] == Yii::$app->params['bleapAuthToken']) {
            $bleapStudentLogModel->source = \common\models\BleapStudentLog::SOURCE_BLEAP;
        } else {
            $bleapStudentLogModel->source = \common\models\BleapStudentLog::SOURCE_VIRTUAL;
        }
        $bleapStudentLogModel->request = json_encode($postParams);
        $bleapStudentLogModel->response = json_encode($list);
        $bleapStudentLogModel->save();

        unset($list['id']);
        return $this->outputResponse(200, null, $list);
    }

    public function actionPushStudentsData()
    {
        $postData = Yii::$app->request->post();
        if (empty($postData)) {
            return $this->outputResponse($this->badRequest, ['message' => 'Invalid data.']);
        }

        try {
            // $postData = json_decode($postParams, true);

            $model = new LogStudentApi();
            if (empty($postData['sourceId'])) {
                return $this->outputResponse($this->badRequest, ['message' => 'Source Id is required.']);
            }

            $sourceIds = LogStudentProfile::sourceTypeIds();
            if ((!in_array($postData['sourceId'],$sourceIds ))) { // || ($postData['sourceId'] != $this->sourceType)
                return $this->outputResponse($this->badRequest, ['message' => 'Invalid Source Id.']);
            }

            $status = $model->logApiData($postData['sourceId'],$postData['data']);
            if($status === true){
                $savingStatus = \common\models\LogStudentProfile::saveStudentApiData($postData['sourceId'] , $postData['data'] );
                $message = !empty($savingStatus['success']) ? 'Data Upload Successful' : 'No data saved';
                $output = [];
                if(!empty($savingStatus['failed'])){
                    $output['failed'] = $savingStatus['failed'];
                }
                return $this->outputResponse($this->success, $output, [ 'message' => $message]);
            }
    
            return $this->outputResponse($status['status'],[], [
                'message' => $status['message']
            ]);
            
        } catch (\Exception $ex) {
            return $this->outputResponse($this->internalServerError, [
                'error' => $ex->getMessage()
            ]); 
        }
    }
}
