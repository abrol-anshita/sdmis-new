<?php

namespace common\models;

use Yii;
use common\models\base\ExamDatesheet as BaseExamDatesheet;

/**
 * Description of ExamDatesheet
 *
 * @author Nitish
 */
class ExamDatesheet extends BaseExamDatesheet
{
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
        $tableName = self::tableName();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        else {
            $modelAQ->select($tableName.'.*');
        }
        
        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName.'.id =:id', [':id' => $params['id']]);
        }
        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName.'.guid =:guid', [':guid' => $params['guid']]);
        }
        if (isset($params['subjectCode'])) {
            $modelAQ->andWhere($tableName.'.subject_code =:subjectCode', [':subjectCode' => $params['subjectCode']]);
        }
        if (isset($params['examYear'])) {
            $modelAQ->andWhere($tableName.'.exam_year =:examYear', [':examYear' => $params['examYear']]);
        }
        if ((array_key_exists('isOverseas', $params))) {
            $modelAQ->andWhere($tableName.'.is_overseas =:isOverseas', [':isOverseas' => $params['isOverseas']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }
    
    public static function findBySubjectCode($subjectCode, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['subjectCode' => $subjectCode], $params));
    }
}
