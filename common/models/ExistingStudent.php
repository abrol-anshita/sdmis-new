<?php

namespace common\models;

use Yii;
use components\Security;

use common\models\base\ExistingStudent as BaseExistingStudent;

/**
 * Description of ExistingStudent
 *
 * @author Pawan Kumar
 */
class ExistingStudent extends BaseExistingStudent
{
    const SECONDARY = 1;
    const SENIOR_SECONDARY = 2;
    const EXAM_FEE_YEAR_VALIDITY = 2019;
    const TYPE_RW = 'RW';
    const IS_TMA_STUDENT_YES = 1;
    const IS_TMA_STUDENT_NO = 0;

    public static function primaryKey()
    {
        return ['ENROL_N'];
    }

    private static function findByParams($params = [])
    {
        $modelAQ = self::find();
        $tableName = self::tableName();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        else {
            $modelAQ->select($tableName . '.*');
        }

        if (isset($params['enrollmentNo'])) {
            $modelAQ->andWhere($tableName . '.ENROL_N =:enrollmentNo', [':enrollmentNo' => $params['enrollmentNo']]);
        }
        
        if (isset($params['EnrollORRef'])) {
            $modelAQ->andWhere($tableName . '.ENROL_N =:EnrollORRef', [':EnrollORRef' => $params['EnrollORRef']]);
            $modelAQ->orWhere($tableName . '.ENROL =:EnrollORRef', [':EnrollORRef' => $params['EnrollORRef']]);
        }
        
        $rawSql = $modelAQ->createCommand()->getRawSql();
        if($rawSql == 'SELECT `existing_student`.* FROM `existing_student`'){
            throw new \components\exceptions\AppException('Existing Student Model parameter empty case.');
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findByEnrollmentNo($enrollmentNo, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['enrollmentNo' => $enrollmentNo], $params));
    }
    
    public static function findByEnrollOrRef($keyValue, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['EnrollORRef' => $keyValue], $params));
    }

    public static function getSubjects($enrollmentNo = NULL)
    {
        $list = [];
        if (empty($enrollmentNo)) {
            return $list;
        }
        
        $data = self::findByEnrollmentNo($enrollmentNo);
        if (empty($data)) {
            return $list;
        }

        if (!empty($data['SUBJECT1'])) {
            $list[] = $data['SUBJECT1'];
        }
        if (!empty($data['SUBJECT2'])) {
            $list[] = $data['SUBJECT2'];
        }
        if (!empty($data['SUBJECT3'])) {
            $list[] = $data['SUBJECT3'];
        }
        if (!empty($data['SUBJECT4'])) {
            $list[] = $data['SUBJECT4'];
        }
        if (!empty($data['SUBJECT5'])) {
            $list[] = $data['SUBJECT5'];
        }
        if (!empty($data['ADDSUB1'])) {
            $list[] = $data['ADDSUB1'];
        }
        if (!empty($data['ADDSUB2'])) {
            $list[] = $data['ADDSUB2'];
        }

        return $list;
    }
    
    public static function getSubjectWithName($enrollmentNo)
    {
        $list = [];
        $subjectList = self::getSubjects($enrollmentNo);
        if(empty($subjectList)){
            return $list;
        }
        foreach ($subjectList as $subjectCode) {
            $list[$subjectCode] = Subject::getName($subjectCode).'-'.$subjectCode;
        }
        return $list;
    }

    public static function getValidSubjects($enrollmentNo = NULL)
    {
        $list = [];
        if (empty($enrollmentNo)) {
            return $list;
        }
        $data = self::findByEnrollmentNo($enrollmentNo);

        if (empty($data)) {
            return $list;
        }

        if (!empty($data['SUBJECT1'])) {
            $list[$data['SUBJECT1']] = $data['EXT_STAT_1'];
        }
        if (!empty($data['SUBJECT2'])) {
            $list[$data['SUBJECT2']] = $data['EXT_STAT_2'];
        }
        if (!empty($data['SUBJECT3'])) {
            $list[$data['SUBJECT3']] = $data['EXT_STAT_3'];
        }
        if (!empty($data['SUBJECT4'])) {
            $list[$data['SUBJECT4']] = $data['EXT_STAT_4'];
        }
        if (!empty($data['SUBJECT5'])) {
            $list[$data['SUBJECT5']] = $data['EXT_STAT_5'];
        }
        if (!empty($data['ADDSUB1'])) {
            $list[$data['ADDSUB1']] = $data['EXT_STAT_6'];
        }
        if (!empty($data['ADDSUB2'])) {
            $list[$data['ADDSUB2']] = $data['EXT_STAT_7'];
        }

        return $list;
    }

    public static function checkValidity($params = [])
    {
        if (empty($params['enrollmentNo']) || empty($params['courseCode'])) {
            return 0;
        }
        $enrollmentNo = Security::cryptoAesDecrypt($params['enrollmentNo'], Yii::$app->params['hashKey']);
        $course = Security::cryptoAesDecrypt($params['courseCode'], Yii::$app->params['hashKey']);
        $data = \common\models\Student::findByKeys([
                    'enrolmentNo' => $enrollmentNo,
                    'existOnly' => true,
        ]);
        
        if ($data) {
            return 2;
        }

        $student = self::findByEnrollmentNo($enrollmentNo);

        if (empty($student)) {
            return 0;
        }
//        print"<pre>";var_dump($student['COURSE']);die;
        if ($student['TOT_RES'] == 'RW') {
            return 0;
        }
        if ($course == 2) {
            $courseCode = 1;
        }
        else if ($course == 3) {
            $courseCode = 2;
        }

        if ($student['COURSE'] != $courseCode) {
            return 0;
        }

        $currentDate = date("Y-m-d");
        $exam = $student['ExamValidUpto'];
        $odes = $student['ODESValidUpto'];

        if (!empty($exam) && !empty($odes)) {
//            
            $examMonth = substr($exam, 0, 2);
            $examYear = substr($exam, 2, 5);
            $odesMonth = substr($odes, 0, 2);
            $odesYear = substr($odes, 2, 5);
            $examDate = date("Y-m-d", mktime(0, 0, 0, $examMonth + 1, 0, $examYear));
            $odesDate = date("Y-m-d", mktime(0, 0, 0, $odesMonth + 1, 0, $odesYear));
//            print"<pre>";var_dump($examDate, $odesDate, $currentDate, $examDate < $odesDate);die;
            $odes = $student['ODESValidUpto'];

            if ($examDate > $currentDate) {
                return 1;
            }

            if ($odesDate > $currentDate) {
                return 1;
            }

            if ($examDate < $odesDate) {
                return 0;
            }

            if ($examDate < $currentDate) {
                return 0;
            }

            return 1;
        }
        if (!empty($exam)) {
            $examMonth = substr($exam, 0, 2);
            $examYear = substr($exam, 2, 5);
            $examDate = date("Y-m-d", mktime(0, 0, 0, $examMonth + 1, 0, $examYear));
            if ($examDate < $currentDate) {
                return 0;
            }
            return 1;
        }

        if (!empty($odes)) {
            $odesMonth = substr($odes, 0, 2);
            $odesYear = substr($odes, 2, 5);
            $odesDate = date("Y-m-d", mktime(0, 0, 0, $odesMonth + 1, 0, $odesYear));
            if ($odesDate < $currentDate) {
                return 0;
            }
            return 1;
        }
    }

    public static function checkValidityExam($params = [])
    {
        $studentModel = \common\models\Student::findByKeys([
                    'enrolmentNo' => $params['enrollmentNo']
        ]);
        if (!empty($studentModel)) {
            $result = StudentExamSubject::hasPaymentAccess($studentModel['id']);
            
            if (!$result) {
                return [
                    'status' => 0,
                    'message' => 'You are not allowed to pay public examination fee.'
                ];
            }
            return [
                'status' => 0,
                'studentGuid' => $studentModel['guid']
            ];
        }

        return self::checkValidityExamFee($params['enrollmentNo']);
    }

    public static function checkValidityExamFa($params = [])
    {
        $studentModel = \common\models\Student::findByKeys([
                    'enrolmentNo' => $params['enrollmentNo']
        ]);
        if (!empty($studentModel)) {
            $result = StudentExamSubject::hasExamFaPaymentAccess($studentModel['id']);
            
            if (!$result) {
                return [
                    'status' => 0,
                    'message' => 'You are not allowed to pay public examination fee.'
                ];
            }
            return [
                'status' => 0,
                'studentGuid' => $studentModel['guid']
            ];
        }

        return self::checkValidityExamFee($params['enrollmentNo']);
    }

    public static function checkValidityExamFee($enrollmentNo)
    {
        $student = self::findByEnrollmentNo($enrollmentNo);
        
        if (empty($student)) {
            return [
                'status' => 0,
                'message' => 'No student found with the enrollment number- ' . $enrollmentNo
            ];
        }
        $examValidUpto = substr($student['ExamValidUpto'], -4);

        if (empty($student['PREX']) && $examValidUpto >= self::EXAM_FEE_YEAR_VALIDITY && $student['PREX'] != 'NA') {
            return [
                'status' => 1,
                'student' => $student
            ];
        }
        else {
            $message = '';
            if ($student['PREX'] == 'RW' || $student['TOT_RES'] == 'RW') {
                $message .= 'Your result has been withheld. Please Contact your regional center. <br/>';
            }
            if (!empty($student['PREX'])) {
                $message .= 'You are not eligible for public examination <br/>';
            }
            if ($examValidUpto < self::EXAM_FEE_YEAR_VALIDITY) {
                $message .= 'You are not eligible for public examination <br/>';
            }
            return [
                'status' => 0,
                'message' => $message
            ];
        }
    }
    
    
    public static function checkValidityEservice($params = [])
    {
        $studentModel = \common\models\Student::findByKeys([
                    'enrolmentNo' => $params['enrollmentNo']
        ]);
        if (!empty($studentModel)) {
            
            return [
                'status' => 2,
                'message' => 'Please login to access eservices',
                'studentGuid' => $studentModel['guid']
            ];
        }

        return self::checkValidityEserviceRegistration($params['enrollmentNo']);
    }
    
    public static function checkValidityEserviceRegistration($enrollmentNo)
    {
        $student = self::findByEnrollmentNo($enrollmentNo);

        if (empty($student)) {
            return [
                'status' => 0,
                'message' => 'No student found with the enrollment number- ' . $enrollmentNo
            ];
        }
        return [
                'status' => 1,
                'student' => $student
        ];
//        $year = $student['YEAR'];
//        $validYear = $year + 5;
//
//        if ($validYear >= date('Y')) {
//            return [
//                'status' => 1,
//                'student' => $student
//            ];
//        }
//        else {
//            return [
//                'status' => 0,
//                'message' => 'You are not eligible for eservices <br/>'
//            ];
//        }
    }

}
