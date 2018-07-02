<?php

namespace common\models;

use Yii;
use common\models\base\StudyCenterMedium as BaseStudyCenterMedium;

/**
 * Description of StudyCenterMedium
 *
 * @author Ravi Sikarwar
 */
class StudyCenterMedium extends BaseStudyCenterMedium
{

    public function saveStudyCenterMedium($studyCenterId, $studyMediumArr)
    {
        try {
            StudyCenterMedium::deleteAll('study_center_id =:studyCenterId', [':studyCenterId' => $studyCenterId]);
            foreach ($studyMediumArr as $medium) {
                $model = new StudyCenterMedium;
                $model->isNewRecord = TRUE;
                $model->study_center_id = $studyCenterId;
                $model->study_medium_code = $medium;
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
