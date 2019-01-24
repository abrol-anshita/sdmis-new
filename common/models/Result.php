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

    const RESULT_PASS = "PASS";
    const RESULT_FAILED = 'FAIL';
    const RESULT_UNFAIR = 'RW';
    const PENALITY_FC = 1;
    const PENALITY_MC = 2;
    const PENALITY_FA = 3;
    const PENALITY_IT = 4;
    const PENALITY_CN = 5;
    const PENALITY_OL = 6;
    const PENALITY_AW = 7;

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

    public static function getPenalitytMapping($key = null)
    {
        $list = [
            'FC' => self::PENALITY_FC,
            'MC' => self::PENALITY_MC,
            'FA' => self::PENALITY_FA,
            'IT' => self::PENALITY_IT,
            'CN' => self::PENALITY_CN,
            'OL' => self::PENALITY_OL,
            'AW' => self::PENALITY_AW
        ];

        return isset($list[$key]) ? $list[$key] : null;
    }

    public function getPenalityValues($key = null)
    {
        $list = [
            self::PENALITY_FC => 'Result withheld due to involved in Mass Copying/Group copying in the subjects.',
            self::PENALITY_MC => 'Result withheld due to involved in Mass Copying/Group copying in the subjects.',
            self::PENALITY_FA => 'Result withheld due to involved in Mass Copying/Group copying in the subjects.',
            self::PENALITY_IT => 'Result withheld due to involved in Copying/use of unfairmeans',
            self::PENALITY_CN => 'Result withheld due to Admission cancelled',
            self::PENALITY_OL => 'Result withheld',
            self::PENALITY_AW => 'AW Result withheld'
        ];

        return isset($list[$key]) ? $list[$key] : null;
    }

}
