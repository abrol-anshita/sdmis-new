<?php

namespace result\models;

use Yii;
use common\models\base\Result as BaseResult;

/**
 * Description of Result
 *
 * @author Pawan Kumar
 */
class Result extends BaseResult
{
    const RESULT_PASS = 1;
    const RESULT_FAILED = 2;
    const RESULT_RW_RL = 3;
    const RESULT_PASSED_APPEARED = 4;
    const RESULT_ADDITIONAL_EXAM = 5;
    
    const IS_IMPROVEMENT_YES = 1;
    const IS_IMPROVEMENT_NO = 0;
    
    const RESULT_TYPE_PUBLIC = 1;
    const RESULT_TYPE_ONDEMAND = 2;
    
    public $mediaId = null;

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

        if (isset($params['regionalCode'])) {
            $modelAQ->andWhere(self::tableName() . '.regional_code =:regionalCode', [':regionalCode' => $params['regionalCode']]);
        }

        if (isset($params['examCenterCode'])) {
            $modelAQ->andWhere(self::tableName() . '.exam_center_code =:examCenterCode', [':examCenterCode' => $params['examCenterCode']]);
        }

        if (isset($params['studyCenterCode'])) {
            $modelAQ->andWhere(self::tableName() . '.study_center_code =:studyCenterCode', [':studyCenterCode' => $params['studyCenterCode']]);
        }

        if (isset($params['joinResultSubject'])) {
            $modelAQ->{$params['joinResultSubject']}('result_subject', 'result_subject.result_id = result.id');
        }

        if (isset($params['joinRegionalCenter'])) {
            $modelAQ->{$params['joinRegionalCenter']}('regional', 'regional.code = result.regional_code');
        }

        if (isset($params['joinExamCenter'])) {
            $modelAQ->{$params['joinExamCenter']}('exam_center', 'exam_center.code = result.exam_center_code');
        }

        if (isset($params['joinStudyCenter'])) {
            $modelAQ->{$params['joinStudyCenter']}('study_center', 'study_center.code = result.study_center_code');
        }

        return (new \common\models\caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public function afterSave($insert, $changedAttributes)
    {
        if($insert) {
            $model = new ResultArchieve;
            $model->attributes = $this->attributes;
            $model->save();
        }
        return parent::afterSave($insert, $changedAttributes);
    }
    
    public function afterDelete()
    {
        //Update Student Table Result flag
        \common\models\Student::updateAll(['final_result' => NULL], 'enrollment_no =:enrollment', [':enrollment' => $this->enrollment_no]);
        ResultSubject::deleteAll(['result_id' => $this->id]);
        return parent::afterDelete();
    }

    public static function findResultData($params = [])
    {
        return self::findByParams($params);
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
    
    public static function getFinalResultMapping()
    {
        $type = [
            \common\models\ListType::FINAL_RESULT_PASS,
            \common\models\ListType::FINAL_RESULT_FAIL,
            \common\models\ListType::FINAL_RESULT_RW_RL,
            \common\models\ListType::FINAL_RESULT_PASSED_APPREARED,
            \common\models\ListType::FINAL_RESULT_ADD_EXAM
        ];
        
        $listType = \common\models\ListType::findByMultiListType($type, ['resultCount' => \common\models\caching\ModelCache::RETURN_ALL]);
        if($listType == null) {
            return [];
        }
            
        return $listType;
    }
    
    public static function mappListTypeResult($key)
    {
        $list = [
            \common\models\ListType::FINAL_RESULT_PASS => self::RESULT_PASS,
            \common\models\ListType::FINAL_RESULT_FAIL => self::RESULT_FAILED,
            \common\models\ListType::FINAL_RESULT_RW_RL => self::RESULT_RW_RL,
            \common\models\ListType::FINAL_RESULT_PASSED_APPREARED => self::RESULT_PASSED_APPEARED,
            \common\models\ListType::FINAL_RESULT_ADD_EXAM => self::RESULT_ADDITIONAL_EXAM
        ];
        
        return isset($list[$key]) ? $list[$key] : null;
    } 
    
     public static function getFinalResult($key)
    {
        $list = [
            self::RESULT_PASS => "Pass",
            self::RESULT_FAILED => 'Failed',
            self::RESULT_RW_RL => 'RW or RL',
            self::RESULT_PASSED_APPEARED => "Passed but appeared for Improvement",
            self::RESULT_ADDITIONAL_EXAM => "Additional Exam"
        ];
        
        return isset($list[$key]) ? $list[$key] : null;
    }
    
    public static function getResultType($key)
    {
        $list = [
            self::RESULT_TYPE_PUBLIC => "Public Exam",
            self::RESULT_TYPE_ONDEMAND => 'On Demand'
        ];
        
        return isset($list[$key]) ? $list[$key] : $list;
    }
}
