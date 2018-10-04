<?php

namespace common\models;

use Yii;
use common\models\base\StudentExamAttendance as BaseStudentExamAttendance;

class StudentExamAttendance extends BaseStudentExamAttendance
{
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
    
}
