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
    
    public function saveStudyCenterSeat($studyCenterCode, $seatArr)
    {

        try {
            StudyCenterSeat::deleteAll('study_center_code =:studyCenterCode', [':studyCenterCode' => $studyCenterCode]);

            $model = new StudyCenterSeat;
            $model->isNewRecord = TRUE;
            $model->study_center_code = $studyCenterCode;
            $model->stream_code = $seats['streamCode'];
            $model->block_code = $seats['blockCode'];
            $model->seats_available = $seats['seatsAvailable'];
            $model->seats_consumed = $seats['seatsConsumed'];
            $model->academic_year_code = $seats['academicYearCode'];
            $model->save();
            return TRUE;
        }
        catch (\Exception $ex) {
            throw $ex;
        }
        return FALSE;
    }



}
