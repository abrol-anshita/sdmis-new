<?php

namespace common\models;

use Yii;
use common\models\base\PublicExamCenterAttendanceSummary as BasePublicExamCenterAttendanceSummary;

/**
 * This is the description of AttendanceView
 * 
 * @author Nitish Mallick
 */
class AttendanceView extends BasePublicExamCenterAttendanceSummary
{
    const ATTENDANCE_FREEZED_YES = 1;
    const ATTENDANCE_FREEZED_NO = 0;
    public $regional_code;

    public $publicExamCenterName;
    public $publicSubExamCenterCode;
    public $theoryExamDate;
    public $subjectCode;
    public $publicExamCenterRegionalCode;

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

        if (isset($params['publicExamCenterId'])) {
            $modelAQ->andWhere($tableName.'.public_exam_center_id =:publicExamCenterId', [':publicExamCenterId' => $params['publicExamCenterId']]);
        }
        
        if (isset($params['publicSubExamCenterId'])) {
            $modelAQ->andWhere($tableName.'.public_sub_exam_center_id =:publicSubExamCenterId', [':publicSubExamCenterId' => $params['publicSubExamCenterId']]);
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
}
