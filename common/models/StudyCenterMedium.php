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
    public static function primaryKey()
    {
        return [
            'study_center_id','study_medium_code'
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

        if (isset($params['studyMediumCode'])) {
            $modelAQ->andWhere($tableName . '.study_medium_code =:studyMediumCode', [':studyMediumCode' => $params['studyMediumCode']]);
        }
        
        if (isset($params['mediumName']) && $params['mediumName'] == true) {
            $modelAQ->innerJoin('medium', 'medium.code = study_center_medium.study_medium_code');
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }
    
    public static function findByStudyCenterId($studyCenterId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studyCenterId' => $studyCenterId], $params));
    }
    
    public static function findMediumByStudyCenterId($mediumId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['mediumId' => $mediumId], $params));
    }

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
