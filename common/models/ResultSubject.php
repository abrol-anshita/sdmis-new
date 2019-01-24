<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace common\models;

use Yii;
use common\models\base\ResultSubject as BaseResultSubject;


/**
 * Description of ResultSubject
 *
 * @author Pawan Kumar
 */
class ResultSubject extends BaseResultSubject
{
    const PASS = 1; // PASSED
    const ABSENT = 2;  //ABSENT
    const SUBJECT_YET_TO_CLEAR = 3; // Subject Yet to Clear
    const SUBJECT_YET_TO_CLEAR_THEORY = 4; //Subject Yet to Clear in Theory
    const SUBJECT_YET_TO_CLEAR_PRACTICAL = 5; //Subject Yet to Clear in Practical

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

        if (isset($params['resultId'])) {
            $modelAQ->andWhere(self::tableName() . '.result_id =:resultId', [':resultId' => $params['resultId']]);
        }

        if (isset($params['subjectCode'])) {
            $modelAQ->andWhere(self::tableName() . '.subject_code =:subjectCode', [':subjectCode' => $params['subjectCode']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }
    
    public static function findByResultId($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['resultId' => $id], $params));
    }
    
    public static function findBySubjectCode($code, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['subjectCode' => $code], $params));
    }
    
    public static function constantMapping($key = null)
    {
        $list = [
            'P' => self::PASS,
            'AB' => self::ABSENT,
            'SYC' => self::SUBJECT_YET_TO_CLEAR,
            'SYCT' => self::SUBJECT_YET_TO_CLEAR_THEORY,
            'SYCP' => self::SUBJECT_YET_TO_CLEAR_PRACTICAL
        ];

        return isset($list[$key]) ? $list[$key] : null;
    }

}
