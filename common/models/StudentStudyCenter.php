<?php

namespace common\models;

use Yii;
use common\models\base\StudentStudyCenter As BaseStudentStudyCenter;

/**
 * Description of StudentStudyCenter
 *
 * @author Pawan Kumar
 */
class StudentStudyCenter extends BaseStudentStudyCenter  
{
    const PREFERENCE_1 = 1;
    const PREFERENCE_2 = 2;
    const PREFERENCE_3 = 3;
    
    public function saveStudyCenter($data)
    {
        try {
            $model = new StudentStudyCenter;
            $model->isNewRecord = TRUE;
            $model->setAttributes($data);
            if ($model->save()) {
                return TRUE;
            }
        }
        catch (\Exception $ex) {
            throw $ex;
        }
        return FALSE;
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
        
        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName . '.id =:id', [':id' => $params['id']]);
        }
        
        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName . '.guid =:guid', [':guid' => $params['guid']]);
        }

        if (isset($params['studentId'])) {
            $modelAQ->andWhere($tableName . '.student_id =:studentId', [':studentId' => $params['studentId']]);
        }

        if (isset($params['studyCenterId'])) {
            $modelAQ->andWhere($tableName . '.study_center_id =:studyCenterId', [':studyCenterId' => $params['studyCenterId']]);
        }
        
        if (isset($params['perference'])) {
            $modelAQ->andWhere($tableName . '.perference =:perference', [':perference' => $params['perference']]);
        }
        
        if (isset($params['joinStudyCenter'])) {
            $modelAQ->innerJoin('study_center', 'study_center.id = student_study_center.study_center_id');
            $modelAQ->andWhere('study_center.is_active =:isActive', ['isActive' => caching\ModelCache::IS_ACTIVE_YES]);
        }
        
        $rawSql = $modelAQ->createCommand()->getRawSql();
        if($rawSql == 'SELECT `student_study_center`.* FROM `student_study_center`'){
            throw new \components\exceptions\AppException('Student Study Center Model parameter empty case.');
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findByStudentId($studentId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId], $params));
    }
    
    public static function findByStudyCenterId($studyCenterId, $params = [])
    {
        $params['resultCount'] = caching\ModelCache::RETURN_ALL;
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studyCenterId' => $studyCenterId], $params));
    }
    
    public static function getSelectedCenters($studentId, $params = [])
    {
        $data =  self::find()
                ->select('student_study_center.*, study_center.code, study_center.name, study_center.address1, study_center.address2, study_center.address3, study_center.state_code, study_center.district_code')
                ->leftJoin('study_center', 'student_study_center.study_center_id = study_center.id')
                ->where('student_study_center.student_id=:studentId', [':studentId' => $studentId])
                ->orderBy(['student_study_center.perference' => SORT_ASC])
                ->asArray()
                ->all();
        if (!empty($data)) {
            return $data;
        }
        return [];
    }
    

    public static function checkStudyCenterSeats($studentId = NULL, $streamCode = NULL, $blockCode = NULL, $academicYearCode = NULL)
    {
        $model = self::findByStudentId($studentId, [
                    'resultCount' => caching\ModelCache::RETURN_ALL,
                    'orderBy' => [
                        'student_study_center.perference' => SORT_ASC
                    ]
        ]);
        
        if (empty($model)) {
            throw new \components\exceptions\AppException('Please fill the study center preference.');
        }
        
        foreach ($model as $key => $value) {
            if($value['perference'] == 1){
                $studyCenterSeat = \common\models\StudyCenterSeat::findByStudyCenterId($value['study_center_id'],[
                    'streamCode' => $streamCode,
                    'blockCode' => $blockCode,
                    'academicYearCode' => $academicYearCode

                ]);
                if (empty($studyCenterSeat)) {
                    throw new \components\exceptions\AppException("No study center seat found for Study Center- {$value['study_center_id']} for stream -{$streamCode} and block - {$blockCode}");
                }
                if ($studyCenterSeat['seats_available'] <= ($studyCenterSeat['seats_consumed'] + $studyCenterSeat['preference1'])) {
                    throw new \components\exceptions\AppException('Seats in selected study center (' . \common\models\StudyCenter::getName($value['study_center_id']) . ') has been filled. Please change your study center Preference');
                }
            }
        }
        return true;
    }

    public static function getStudentStudyCenter($studentId = NULL)
    {
        $studentModel = Student::findById($studentId);
        
        $model = self::findByStudentId($studentId, [
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
            'orderBy' => ['student_study_center.perference' => SORT_ASC]
        ]);
        
        if(empty($model)){
            throw new \components\exceptions\AppException('Please fill the study center preference!!');
        }
        
        foreach ($model as $key => $value) {
            $studyCenterSeat = \common\models\StudyCenterSeat::findByStudyCenterId($value['study_center_id'], [
                'blockCode' => $studentModel['block_code'], 
                'academicYearCode' => $studentModel['academic_year_code']
            ]);
            
            if($studyCenterSeat['seats_available'] > ($studyCenterSeat['seats_consumed'] + $studyCenterSeat['preference1'])){
                return $value['study_center_id'];
            }
        }
    }
    
    public static function checkStudyCenterData()
    {
        // if(empty(Yii::$app->student->identity->study_center_district)){
        //     return true;
        // }
        
        $studentData = self::findByStudentId(Yii::$app->student->identity->id, [
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
            'orderBy' => ['student_study_center.perference' => SORT_ASC]
        ]);
        
        if(in_array(Yii::$app->student->identity->is_special_category, [Student::SPECIAL_CATEGORY_AGNIVEER_ID_AIRFORCE, Student::SPECIAL_CATEGORY_AGNIVEER_ID_ARMY, Student::SPECIAL_CATEGORY_AGNIVEER_ID_NAVY])){
            $studyCenter = \common\models\StudyCenter::findBySpecialCategory(Yii::$app->student->identity->is_special_category);
        }
        else{
            $studentModel = \common\models\Student::findById(Yii::$app->student->identity->id,[
                'selectCols' => ['study_center_district']
            ]);
            $studyCenter = \common\models\StudyCenter::findByDistrictCode($studentModel['study_center_district']);
        }
        
        $studyCenterIds = \yii\helpers\ArrayHelper::getColumn($studyCenter, 'id');
        foreach ($studentData as $key => $value) {
            if(!in_array($value['study_center_id'], $studyCenterIds)){
                self::clearData(Yii::$app->student->identity->id);
                throw new \components\exceptions\AppException('There are some discrepencies in study center section. Please fill the study center section properly !!');
            }
        }
    }
    
    public static function clearData($studentId = NULL)
    {
        if($studentId === NULL){
            return;
        }
        
        $studentData = self::findByStudentId($studentId, [
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
            'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
        ]);
        
        if(empty($studentData)){
            return;
        }
        foreach ($studentData as $key => $value) {
            $value->delete();
        }
    }
}
