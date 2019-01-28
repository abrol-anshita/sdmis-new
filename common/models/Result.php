<?php

namespace common\models;

use Yii;
use common\models\base\Result as BaseResult;

/**
 * Description of Result
 *
 * @author Pawan Kumar
 */
class Result extends BaseResult
{
    const EXAM_TYPE_PUBLIC = 1;
    const EXAM_TYPE_ONDEMAND = 2;
    
    const RESULT_PASS = 1;
    const RESULT_FAILED = 2;
    const RESULT_UNFAIR = 3;
    
    const PENALITY_FC_MC_FA = 1;
    const PENALITY_IT = 2;
    const PENALITY_CN = 3;
    const PENALITY_OL_AW = 4;
    
    const IS_IMPROVEMENT_YES = 1;
    const IS_IMPROVEMENT_NO = 0;
    
    //JUN-18A
   // const JAN15 = 101; 
    //const JAN15 = 201; 

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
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

    private static function findByParams($params = [])
    {
        $modelAQ = self::find();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        else {
            $modelAQ->select(self::tableName() . '.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere(self::tableName() . '.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere(self::tableName() . '.guid =:guid', [':guid' => $params['guid']]);
        }
        
        if (isset($params['enrollment'])) {
            $modelAQ->andWhere(self::tableName() . '.enrollment_no =:enrollment', [':enrollment' => $params['enrollment']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public static function findByGuid($guid, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }
    
    public static function findByEnrollment($enrollment, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['enrollment' => $enrollment], $params));
    }

    public static function getPenalitytMapping($key = null)
    {
        $list = [
            'FC' => self::PENALITY_FC_MC_FA,
            'MC' => self::PENALITY_FC_MC_FA,
            'FA' => self::PENALITY_FC_MC_FA,
            'IT' => self::PENALITY_IT,
            'CN' => self::PENALITY_CN,
            'OL' => self::PENALITY_OL_AW,
            'AW' => self::PENALITY_OL_AW
        ];

        return isset($list[$key]) ? $list[$key] : null;
    }

    public function getPenalityValues($key = null)
    {
        $list = [
            self::PENALITY_FC_MC_FA => 'Result withheld due to involved in Mass Copying/Group copying in the subjects.',
            self::PENALITY_IT => 'Result withheld due to involved in Copying/use of unfairmeans',
            self::PENALITY_CN => 'Result withheld due to Admission cancelled',
            self::PENALITY_OL_AW => 'Result withheld'
        ];

        return isset($list[$key]) ? $list[$key] : null;
    }
    
}
