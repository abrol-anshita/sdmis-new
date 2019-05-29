<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace result\models;

use Yii;
use result\models\base\ResultArchieve as BaseResultArchieve;
/**
 * Description of ResultArchieve
 *
 * @author Pawan Kumar
 */
class ResultArchieve extends BaseResultArchieve
{

    const EXAM_TYPE_PUBLIC = 1;
    const EXAM_TYPE_ONDEMAND = 2;
    const RESULT_PASS = 1;
    const RESULT_FAILED = 2;
    const RESULT_RW_RL = 3;
    const RESULT_PASSED_APPEARED = 4;
    const RESULT_ADDITIONAL_EXAM = 5;
    const IS_IMPROVEMENT_YES = 1;
    const IS_IMPROVEMENT_NO = 0;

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

        if (isset($params['examYear'])) {
            $modelAQ->andWhere(self::tableName() . '.exam_year =:examYear', [':examYear' => $params['examYear']]);
        }

        if (isset($params['examMonth'])) {
            $modelAQ->andWhere(self::tableName() . '.exam_month =:examMonth', [':examMonth' => $params['examMonth']]);
        }

        if (isset($params['academicYearCode'])) {
            $modelAQ->andWhere(self::tableName() . '.academic_year_code =:academicYearCode', [':academicYearCode' => $params['academicYearCode']]);
        }

        return (new \common\models\caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

}
