<?php

namespace common\models;

use Yii;
use common\models\base\StudentBookTrack as BaseStudentBookTrack;

/**
 * Description of StudentBookTrack
 *
 * @author Nitish Mallick
 */
class StudentBookTrack extends BaseStudentBookTrack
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

        if (isset($params['studentId'])) {
            $modelAQ->andWhere($tableName.'.student_id =:studentId', [':studentId' => $params['studentId']]);
        }
        
        if (isset($params['referenceNo'])) {
            $modelAQ->andWhere($tableName.'.reference_no =:referenceNo', [':referenceNo' => $params['referenceNo']]);
        }

        if (isset($params['trackingNo'])) {
            $modelAQ->andWhere($tableName.'.trackingno =:trackingNo', [':trackingNo' => $params['trackingNo']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }
    
    public static function findByStudentId($studentId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId], $params));
    }
    
    public static function findByReferenceNo($referenceNo, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['referenceNo' => $referenceNo], $params));
    }

    public static function findByTrackingNo($trackingNo, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['trackingNo' => $trackingNo], $params));
    }
    
    public static function getTrackingNo($studentId)
    {
        $studentBookTrackModel = self::findByStudentId($studentId);
        if(empty($studentBookTrackModel)){
            return false;
        }
        
        return $studentBookTrackModel['trackingno'];
    }
}
