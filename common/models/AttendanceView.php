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
    public static function primaryKey()
    {
        return ['regional_code', 'public_exam_center', 'public_sub_exam_center'];
    }
    
    
}
