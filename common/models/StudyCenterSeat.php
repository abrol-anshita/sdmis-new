<?php

namespace common\models;

use Yii;
use common\models\base\StudyCenterSeat as BaseStudyCenterSeat;

/**
 * Description of StudyCenterSeat
 *
 * @author Ravi Sikarwar
 */
class StudyCenterSeat extends BaseStudyCenterSeat
{
    private static function findByParams($params = []) 
    {
        $modelAQ = self::find();
        $tableName = self::tableName();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        } else {
            $modelAQ->select($tableName . '.*');
        }

        if (isset($params['streamCode'])) {
            $modelAQ->andWhere($tableName . '.stream_code =:streamCode', [':streamCode' => $params['streamCode']]);
        }

        if (isset($params['blockCode'])) {
            $modelAQ->andWhere($tableName . '.block_code =:blockCode', [':blockCode' => $params['blockCode']]);
        }

        if (isset($params['studyCenterCode'])) {
            $modelAQ->andWhere($tableName . '.study_center_id =:studyCenterCode', [':studyCenterCode' => $params['studyCenterCode']]);
        }

        if (isset($params['studyCenterId'])) {
            $modelAQ->andWhere($tableName . '.study_center_id =:studyCenterId', [':studyCenterId' => $params['studyCenterId']]);
        }
        if (isset($params['academicYearCode'])) {
            $modelAQ->andWhere($tableName . '.academic_year_code =:academicYearCode', [':academicYearCode' => $params['academicYearCode']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findByStudyCenterId($studyCenterId, $params = []) {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studyCenterId' => $studyCenterId], $params));
    }
    
    public function saveStudyCenterSeat($studyCenterCode, $seatArr)
    {

        try {
            StudyCenterSeat::deleteAll('study_center_code =:studyCenterCode', [':studyCenterCode' => $studyCenterCode]);

            $model = new StudyCenterSeat;
            $model->isNewRecord = TRUE;
            $model->study_center_code = $studyCenterCode;
            $model->stream_code = $seatArr['streamCode'];
            $model->block_code = $seatArr['blockCode'];
            $model->seats_available = $seatArr['seatsAvailable'];
            $model->seats_consumed = $seatArr['seatsConsumed'];
            $model->academic_year_code = $seatArr['academicYearCode'];
            $model->save();
            return TRUE;
        }
        catch (\Exception $ex) {
            throw $ex;
        }
        return FALSE;
    }
    
    public static function calculateSeats($studyCenterId) 
    {
        if (empty($studyCenterId)) {
            return;
        }
        $seatModel = self::findByStudyCenterId($studyCenterId, [
                    'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
        ]);
        if (empty($seatModel)) {
            return;
        }
        $seatModel->seats_consumed += 1;
        $seatModel->save(false);
    }
    
    
}
