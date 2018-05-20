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

    public function saveStudyCenterMedium($studyCenterCode, $studyMediumArr)
    {
        try {
            StudyCenterMedium::deleteAll('study_center_code =:studyCenterCode', [':studyCenterCode' => $studyCenterCode]);
            foreach ($studyMediumArr as $medium) {
                $model = new StudyCenterMedium;
                $model->isNewRecord = TRUE;
                $model->study_center_code = $studyCenterCode;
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
