<?php

namespace common\models;

use Yii;
use common\models\base\StudentExamAttendance as BaseStudentExamAttendance;
use common\models\caching\ModelCache;

class StudentExamAttendance extends BaseStudentExamAttendance
{
    const IS_QR_ATTENDANCE_YES = 1;
    const IS_QR_ATTENDANCE_NO = 0;
    
    const ATTENDNACE_TYPE_PRESENT = 'Present';
    const ATTENDNACE_TYPE_ABSENT = 'Absent';
    const ATTENDNACE_TYPE_UNFAIR = 'Unfair';
    
    const ATTENDANCE_RECORD_LIMIT = 100;
    
    private static function findByParams($params = [])
    {
        $modelAQ = self::find();
        $tableName = self::tableName();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        else {
            $modelAQ->select($tableName.'.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName.'.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName.'.guid =:guid', [':guid' => $params['guid']]);
        }
        
        if (isset($params['enrollmentNo'])) {
            $modelAQ->andWhere($tableName.'.enrollment_no =:enrollmentNo', [':enrollmentNo' => $params['enrollmentNo']]);
        }
        
        if (isset($params['examDate'])) {
            $modelAQ->andWhere($tableName.'.exam_date =:examDate', [':examDate' => $params['examDate']]);
        }
        
        //////////////////////// PLEASE DO NOT USE THIS 2 CONDITIONS //////////////////////
        
        if (isset($params['parentExamCenter'])) {
            $modelAQ->andWhere($tableName.'.public_exam_center_code =:publicExamCenterCode', [':publicExamCenterCode' => $params['parentExamCenter']]);
        }
        
        if (isset($params['examCenterCode'])) {
            $modelAQ->andWhere($tableName.'.public_sub_exam_center_code =:publicSubExamCenterCode', [':publicSubExamCenterCode' => $params['publicSubExamCenterCode']]);
        }
        ///////////////////////
        
        if (isset($params['publicExamCenterCode'])) {
            $modelAQ->andWhere($tableName.'.public_exam_center_code =:publicExamCenterCode', [':publicExamCenterCode' => $params['publicExamCenterCode']]);
        }
        
        if (isset($params['publicSubExamCenterCode'])) {
            $modelAQ->andWhere($tableName.'.public_sub_exam_center_code =:publicSubExamCenterCode', [':publicSubExamCenterCode' => $params['publicSubExamCenterCode']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }
    
    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }
    
    public static function findByGuid($guid, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }
    
    public static function findByEnrollmentNo($enrollmentNo, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['enrollmentNo' => $enrollmentNo], $params));
    }
    
    public static function findByParentExamCenterCode($parentExamCenter, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['publicExamCenterCode' => $parentExamCenter], $params));
    }
    
    public static function findByExamCenterCode($examCenterCode, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['publicSubExamCenterCode' => $examCenterCode], $params));
    }
    
    public static function findBySubExamCenterCode($examCenterCode, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['publicSubExamCenterCode' => $examCenterCode], $params));
    }
    
    /**
     * Update Student Data
     * @param type $data
     * @return boolean
     */
    
    public static function UpdateAttendanceData($data = [])
    {
        $transaction = Yii::$app->db->beginTransaction();
        try {
            foreach($data as $key => $value){
                $model = self::findByEnrollmentNo($value['enrollmentNo'], [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
                ]);
                if($model == NULL || empty($model)){
                    continue;
                }

                $model->attendance = $value['attendance'];
                $model->qr_attendance = self::IS_QR_ATTENDANCE_YES;
                $model->save(true, ['attendance', 'qr_attendance']);
            }
            $transaction->commit();
            return true;
        } catch (Exception $ex) {
            $transaction->rollBack();
            return false;
        } 
    }
    
}
