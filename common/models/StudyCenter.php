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

        return (new caching\ModelCache)->getOrSetByParams($modelAQ, $params);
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

    public static function findByRegionalCenterCode($regionalCenterCode, $params = []) {
        $data = self::find()
                ->select('study_center.*, study_center_seat.seats_available, study_center_seat.seats_consumed')
                ->leftJoin('study_center_seat', 'study_center.code = study_center_seat.study_center_code')
                ->where('study_center.regional_center_code=:regionalCenterCode', [':regionalCenterCode' => $regionalCenterCode])
                ->andWhere('study_center_seat.stream_code=:streamCode', [':streamCode' => Yii::$app->student->identity->stream_code])
                ->andWhere('study_center_seat.block_code=:blockCode', [':blockCode' => Yii::$app->student->identity->block_code])
                ->andWhere('study_center_seat.academic_year_code=:academicYearCode', [':academicYearCode' => Yii::$app->student->identity->academic_year_code])
                ->orderBy(['study_center.name' => SORT_ASC])
                ->asArray()
                ->all();

        foreach ($data as $key => $value) {
            $studentStudyCenter = \common\models\StudentStudyCenter::findByStudentId(Yii::$app->student->identity->id, [
                        'studyCenterCode' => $value['code'],
            ]);
            if(!empty($studentStudyCenter)){
                $data[$key]['perference'] = $studentStudyCenter['perference'];
            }else{
                $data[$key]['perference'] = NULL;
            }
        }
        return $data;
    }

}
