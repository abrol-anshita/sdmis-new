<?php

namespace common\models;

use Yii;
use common\models\base\AttendanceView as BaseAttendanceView;

/**
 * This is the description of AttendanceView
 * 
 * @author Nitish Mallick
 */
class AttendanceView extends BaseAttendanceView
{
    const STATUS_ATTENDANCE_FREEZED = 1;
    public $regional_code;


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

        if (isset($params['regionalCode'])) {
            $modelAQ->andWhere($tableName.'.regional_code =:regionalCode', [':regionalCode' => $params['regionalCode']]);
        }

        if (isset($params['publicExamCenter'])) {
            $modelAQ->andWhere($tableName.'.public_exam_center_code =:publicExamCenter', [':publicExamCenter' => $params['publicExamCenter']]);
        }
        
        if (isset($params['publicSubExamCenter'])) {
            $modelAQ->andWhere($tableName.'.public_sub_exam_center_code =:publicSubExamCenter', [':publicSubExamCenter' => $params['publicSubExamCenter']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }
    
    public static function findByRegionalCode($regionalCode, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['regionalCode' => $regionalCode], $params));
    }
    
    public static function findByPublicExamCenter($publicExamCenter, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['publicExamCenter' => $publicExamCenter], $params));
    }
    
    public static function findByPublicSubExamCenter($publicSubExamCenter, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['publicSubExamCenter' => $publicSubExamCenter], $params));
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
//    public function getRegionalCenterCode()
//    {
//        return $this->hasOne(Regional::className(), ['code' => 'regional_code']);
//    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
//    public function getPublicExamCenter()
//    {
//        return $this->hasOne(PublicExamCenter::className(), ['code' => 'parent_examcenter_code']);
//    }
    
    
}
