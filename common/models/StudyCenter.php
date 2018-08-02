<?php

namespace common\models;

use Yii;
use common\models\base\StudyCenter as BaseStudyCenter;

/**
 * Description of StudyCenter
 *
 * @author Ravi Sikarwar
 */
class StudyCenter extends BaseStudyCenter {

    /**
     * @inheritdoc
     */
    public function behaviors() {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['modified_on', 'created_on'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['modified_on'],
                ],
            ],
            \components\behaviors\GuidBehavior::className()
        ];
    }

    private static function findByParams($params = []) {
        $modelAQ = self::find();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        } else {
            $modelAQ->select(self::tableName() . '.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere(self::tableName() . '.id =:id', [':id' => $params['id']]);
        }
        
        if (isset($params['code'])) {
            $modelAQ->andWhere(self::tableName() . '.code =:code', [':code' => $params['code']]);
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere(self::tableName() . '.guid =:guid', [':guid' => $params['guid']]);
        }
        
        if (isset($params['regionalCenterCode'])) {
            $modelAQ->andWhere(self::tableName() . '.regional_center_code =:regionalCenterCode', [':regionalCenterCode' => $params['regionalCenterCode']]);
        }
        
        if (isset($params['joinWithStudyCenterSeat']) && in_array($params['joinWithStudyCenterSeat'], ['innerJoin', 'leftJoin', 'rightJoin'])) {
            $modelAQ->{$params['joinWithStudyCenterSeat']}('study_center_seat', 'study_center.id = study_center_seat.study_center_id');
        }
        if (isset($params['districtCode'])) {
            $modelAQ->andWhere(self::tableName() . '.district_code =:districtCode', [':districtCode' => $params['districtCode']]);
        }
        if (isset($params['streamCode'])) {
            $modelAQ->andWhere('study_center_seat.stream_code =:streamCode', [':streamCode' => $params['streamCode']]);
        }
        if (isset($params['blockCode'])) {
            $modelAQ->andWhere('study_center_seat.block_code=:blockCode', [':blockCode' => $params['blockCode']]);
        }
        if (isset($params['academicYearCode'])) {
            $modelAQ->andWhere('study_center_seat.academic_year_code=:academicYearCode', [':academicYearCode' => $params['academicYearCode']]);
        }
        
        if (isset($params['countryCode'])) {
            $modelAQ->andWhere(self::tableName() . '.country_code =:countryCode', [':countryCode' => $params['countryCode']]);
        }
        
        if (isset($params['stateCode'])) {
            $modelAQ->andWhere(self::tableName() . '.state_code =:stateCode', [':stateCode' => $params['stateCode']]);
        }
        
        if (isset($params['isActive'])) {
            $modelAQ->andWhere(self::tableName() . '.is_active =:isActive', [':isActive' => $params['isActive']]);
        }
        
        if (isset($params['isJail'])) {
            $modelAQ->andWhere(self::tableName() . '.jail =:isJail', [':isJail' => $params['isJail']]);
        }
        
//        var_dump($modelAQ->createCommand()->getRawSql());die;
        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findById($id, $params = []) {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public static function findByGuid($guid, $params = []) {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }

    public static function findByCode($code, $params = []) {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['code' => $code], $params));
    }
    public static function buildStudyCenterData($params = []) 
    {
        $cache = new BaseCache();
        $cache->key = self::className() . '-' . md5(base64_encode(serialize($params)));
        
        if (!$cache->exists()) {
            $data =  self::findByParams($params);
            if(empty($data)){
                return [];
            }

            foreach($data as $key => $value){
                $seats = \common\models\StudyCenterSeat::find()->where('study_center_id=:studyCnterId', [':studyCnterId' => $value['id']])->asArray()->one();
                $mediums = \common\models\StudyCenterMedium::find()->where('study_center_id=:studyCnterId', [':studyCnterId' => $value['id']])->asArray()->all();
                $courses = \common\models\StudyCenterCourse::find()->where('study_center_id=:studyCnterId', [':studyCnterId' => $value['id']])->asArray()->all();

                $data[$key]['seat']['total'] = 0;
                $data[$key]['seat']['consumed'] = 0;
                $data[$key]['medium'] = '';
                $data[$key]['course'] = '';
                if(!empty($seats)){
                    $data[$key]['seat']['total'] = $seats['seats_available'];
                    $data[$key]['seat']['consumed'] = $seats['seats_consumed'];
                }

                if(!empty($mediums)){
                    foreach ($mediums as $medium) {
                        $data[$key]['medium'] .= \common\models\Medium::getName($medium['study_medium_code']). ', ';
                    }
                }

                if(!empty($courses)){
                    foreach ($courses as $course) {
                        $data[$key]['course'] .= \common\models\Course::getNameByCode($course['course_code']). ', ';
                    }
                }
            }
            $cache->set(base64_encode(serialize($data)));
        }
        else {
            $data = unserialize(base64_decode($cache->get()));
        }
        return $data;
        
    }

    public static function findByRegionalCenterCode($districtCode, $params = []) 
    {
        $params = [
            'selectCols' => 'study_center.*, study_center_seat.seats_available, study_center_seat.seats_consumed, study_center_seat.preference1',
            'joinWithStudyCenterSeat' => 'leftJoin',
            'isActive' => 1,
            'isJail' => 'N',
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
            'districtCode' => $districtCode,
            'streamCode' => Yii::$app->student->identity->stream_code,
            'blockCode' => Yii::$app->student->identity->block_code,
            'academicYearCode' => Yii::$app->student->identity->academic_year_code,
            'orderBy' => ['study_center.name' => SORT_ASC],
        ];
        
        
        $data = self::findByParams($params);

        foreach ($data as $key => $value) {
            $studentStudyCenter = \common\models\StudentStudyCenter::findByStudentId(Yii::$app->student->identity->id, [
                        'studyCenterId' => $value['id'],
            ]);
            if(!empty($studentStudyCenter)){
                $data[$key]['perference'] = $studentStudyCenter['perference'];
            }else{
                $data[$key]['perference'] = NULL;
            }
        }
        return $data;
    }
    
    public static function getName($id)
    {
        $data = self::findById($id);
        if(empty($data)){
            return 'Invalid Id';
        }
        return $data['name'];
    }

}
