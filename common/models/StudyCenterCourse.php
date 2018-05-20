<?php

namespace common\models;

use Yii;
use common\models\base\StudyCenterCourse as BaseStudyCenterCourse;

/**
 * Description of StudyCenterCourse
 *
 * @author Ravi Sikarwar
 */
class StudyCenterCourse extends BaseStudyCenterCourse
{

    public static function primaryKey()
    {
        return [
            'course_code', 'study_center_code'
        ];
    }

    public function saveStudyCenterCode($studyCenterCode, $courseArr)
    {
        try {
            StudyCenterCourse::deleteAll('study_center_code =:studyCenterCode', [':studyCenterCode' => $studyCenterCode]);
            foreach ($courseArr as $course) {
                $model = new StudyCenterCourse;
                $model->isNewRecord = TRUE;
                $model->course_code = $course;
                $model->study_center_code = $studyCenterCode;
                $model->save();
            }
            return TRUE;
        }
        catch (\Exception $ex) {
            throw $ex;
        }
        return FALSE;
    }

}
