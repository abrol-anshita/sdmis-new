<?php

namespace common\models;

use Yii;
use common\models\base\ExistingStudent as BaseExistingStudent;

/**
 * Description of ExistingStudent
 *
 * @author Pawan Kumar
 */
class ExistingStudent extends BaseExistingStudent
{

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

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findByEnrollmentNo($enrollmentNo, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['enrollmentNo' => $enrollmentNo], $params));
    }

    public static function getSubjects($enrollmentNo = NULL)
    {
        $list = [];
        if ($enrollmentNo == NULL) {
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
        if (!empty($data['SUBJECT6'])) {
            $list[] = $data['SUBJECT6'];
        }
        if (!empty($data['SUBJECT7'])) {
            $list[] = $data['SUBJECT7'];
        }

        return $list;
    }

    public static function checkValidity($params = [])
    {
        if ($params['enrollmentNo'] == NULL) {
            return false;
        }

        if ($params['courseCode'] == NULL) {
            return false;
        }
        $data = \common\models\Student::findByKeys([
                    'enrolmentNo' => $params['enrollmentNo'],
                    'existOnly' => true,
        ]);
        if ($data) {
            return false;
        }

        $student = self::findByEnrollmentNo($params['enrollmentNo']);

        if (empty($student)) {
            return false;
        }
//        print"<pre>";var_dump($student['COURSE']);die;
        if ($student['TOT_RES'] == 'RW') {
            return false;
        }
        if($params['courseCode'] == 2){
            $courseCode = 1;
        }else if($params['courseCode'] == 3){
            $courseCode = 2;
        }
        
        if ($student['COURSE'] != $courseCode) {
            return false;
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
                return true;
            }
            
            if ($odesDate > $currentDate) {
                return true;
            }
            
            if ($examDate < $odesDate) {
                return false;
            }

            if ($examDate < $currentDate) {
                return false;
            }

            return true;
        }
        if (!empty($exam)) {
            $examMonth = substr($exam, 0, 2);
            $examYear = substr($exam, 2, 5);
            $examDate = date("Y-m-d", mktime(0, 0, 0, $examMonth + 1, 0, $examYear));
            if ($examDate < $currentDate) {
                return false;
            }
            return true;
        }

        if (!empty($odes)) {
            $odesMonth = substr($odes, 0, 2);
            $odesYear = substr($odes, 2, 5);
            $odesDate = date("Y-m-d", mktime(0, 0, 0, $odesMonth + 1, 0, $odesYear));
            if ($odesDate < $currentDate) {
                return false;
            }
            return true;
        }
    }

}
