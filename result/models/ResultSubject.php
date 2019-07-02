<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace result\models;

use Yii;
use yii\helpers\ArrayHelper;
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
    const FAIL = 3;
    
    const EXAM_ATTEMPT_NO = 0;
    const EXAM_ATTEMPR_YES = 1;
    const EXAM_ATTEMPT_FOR_REVAL = 2;
    const EXAM_ATTEMPT_FOR_RECHECK = 3;
    const EXAM_ATTEMPT_FOR_BOTH = 4; // Recheck & Reval
    
    public function afterSave($insert, $changedAttributes)
    {
        if ($insert) {
            $model = new ResultSubjectArchieve;
            $model->attributes = $this->attributes;
            $model->save();
        }
        return parent::afterSave($insert, $changedAttributes);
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
    
    public static function getResultOutcome($key)
    {
        $list = [
            self::PASS => 'Pass',
            self::ABSENT => 'Absent',
            self::FAIL => 'Fail'
        ];
        return isset($list[$key]) ? $list[$key] : null;
    }

    public static function getResultPassFlags()
    {
        $listType = \common\models\ListType::findByListType(\common\models\ListType::RESULT_SUBJECT_PASS);
        return ArrayHelper::getColumn($listType, 'name');
    }

    public static function getResultFailFlags()
    {
        $listType = \common\models\ListType::findByListType(\common\models\ListType::RESULT_SUBJECT_FAIL);
        return ArrayHelper::getColumn($listType, 'name');
    }

    public static function getResultAbsentFlags()
    {
        $listType = \common\models\ListType::findByListType(\common\models\ListType::RESULT_SUBJECT_ABSENT);
        return ArrayHelper::getColumn($listType, 'name');
    }
    
    public static function getResultPrevAttemptExamFlags()
    {
        $listType = \common\models\ListType::findByListType(\common\models\ListType::RESULT_PREV_PASSED);
        return ArrayHelper::getColumn($listType, 'name');
    }
}
