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



}
