<?php

namespace common\models;

use Yii;
use common\models\base\PublicExamDatesheet as BasePublicExamDatesheet;

/**
 * Description of PublicExamDatesheet
 *
 * @author Pawan Kumar
 */ 
class PublicExamDatesheet extends BasePublicExamDatesheet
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
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_on'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['modified_on'],
                ],
            ],
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['theory_exam_time', 'practical_exam_time']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'theory_exam_time' => 'cleanEncodeUTF8',
                        'practical_exam_time' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'theory_exam_time' => 'cleanEncodeUTF8',
                        'practical_exam_time' => 'cleanEncodeUTF8',
                    ]
                ]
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
            $modelAQ->select($tableName . '.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName . '.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName . '.guid =:guid', [':guid' => $params['guid']]);
        }

        if (isset($params['subjectCode'])) {
            $modelAQ->andWhere($tableName . '.subject_code =:subjectCode', [':subjectCode' => $params['subjectCode']]);
        }
        
        if (isset($params['examYear'])) {
            $modelAQ->andWhere($tableName . '.exam_year =:examYear', [':examYear' => $params['examYear']]);
        }
        
        if (isset($params['examBlock'])) {
            $modelAQ->andWhere($tableName . '.exam_block =:examBlock', [':examBlock' => $params['examBlock']]);
        }
        
        if (isset($params['examBlock'])) {
            $modelAQ->andWhere($tableName . '.exam_block =:examBlock', [':examBlock' => $params['examBlock']]);
        }
        
        if (isset($params['isOverseas'])) {
            $modelAQ->andWhere($tableName . '.is_overseas =:isOverseas', [':isOverseas' => $params['isOverseas']]);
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

    public static function findBySubjectCode($subjectCode, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['subjectCode' => $subjectCode], $params));
    }
    
    public static function findByKeys($params = [])
    {
        return self::findByParams($params);
    }
}
