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
            'course_code', 'study_center_id'
        ];
    }
    
//    public function afterSave($insert, $changedAttributes)
//    {
//        Yii::$app->cache->removeModelCache(self::className());
//        return parent::afterSave($insert, $changedAttributes);
//    }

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

        if (isset($params['studyCenterId'])) {
            $modelAQ->andWhere($tableName . '.study_center_id =:studyCenterId', [':studyCenterId' => $params['studyCenterId']]);
        }

        if (isset($params['courseCode'])) {
            $modelAQ->andWhere($tableName . '.course_code =:courseCode', [':courseCode' => $params['courseCode']]);
        }
        
        if (isset($params['courseName']) && $params['courseName'] == true) {
            $modelAQ->innerJoin('course', 'course.code = study_center_course.course_code');
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findByStudyCenterId($studyCenterId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studyCenterId' => $studyCenterId], $params));
    }

    public function saveStudyCenterCode($studyCenterId, $courseArr)
    {
        try {
            StudyCenterCourse::deleteAll('study_center_id =:studyCenterId', [':studyCenterId' => $studyCenterId]);
            foreach ($courseArr as $course) {
                $model = new StudyCenterCourse;
                $model->isNewRecord = TRUE;
                $model->course_code = $course;
                $model->study_center_id = $studyCenterId;
                $model->save();
            }
            return TRUE;
        }
        catch (\Exception $ex) {
            throw $ex;
        }
        return FALSE;
    }
    
    
    public static function findCourseByStudyCenterId($courseGroupId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['courseGroupId' => $courseGroupId], $params));
    }
    
    public static function getCourseByStudyCenterId($studyCenterId = NULL)
    {
        $params = [
            'resultCount' => 'all',
            'selectCols' => 'course_code',
            'studyCenterId' => $studyCenterId
        ];
        $courses = self::findByParams($params);
        $list = [];
        foreach ($courses as $key => $value) {
            $list[] = $value['course_code'];
        }
        
        return $list;
    }

}
