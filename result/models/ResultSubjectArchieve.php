<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace result\models;

use Yii;
use yii\helpers\ArrayHelper;
use result\models\base\ResultSubjectArchieve as BaseResultSubjectArchieve;


/**
 * Description of ResultSubjectArchieve
 *
 * @author Pawan Kumar
 */
class ResultSubjectArchieve extends BaseResultSubjectArchieve
{

    const PASS = 1; // PASSED
    const ABSENT = 2;  //ABSENT
    const FAIL = 3;
    const EXAM_ATTEMPT_NO = 0;
    const EXAM_ATTEMPR_YES = 1;
    const EXAM_ATTEMPT_FOR_REVAL = 2;
    const EXAM_ATTEMPT_FOR_RECHECK = 3;
    const EXAM_ATTEMPT_FOR_BOTH = 4; // Recheck & Reval
    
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
        if (isset($params['joinSubject'])) {
            $modelAQ->{$params['joinSubject']}('subject', 'subject.code = result_subject.subject_code');
        }

        return (new \common\models\caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

}
