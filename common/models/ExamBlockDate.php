<?php

namespace common\models;

use Yii;
use common\models\base\ExamBlockDate as BaseExamBlockDate;

/**
 * This is the description of ExamBlockDate.
 *
 * @author Nitish Mallick
 */
class ExamBlockDate extends BaseExamBlockDate
{
    public function behaviors() 
            {
        return [
           
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['start_date', 'end_date', 'extension_date','block_code','academic_year_code']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'start_date' => 'cleanEncodeUTF8',
                        'end_date' => 'cleanEncodeUTF8',
                        'extension_date' => 'cleanEncodeUTF8',
                        'block_code' => 'cleanEncodeUTF8',
                        'academic_year_code' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'start_date' => 'cleanEncodeUTF8',
                        'end_date' => 'cleanEncodeUTF8',
                        'extension_date' => 'cleanEncodeUTF8',
                        'block_code' => 'cleanEncodeUTF8',
                        'academic_year_code' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
        ];
    }
    
    private static function findByParams($params = []) 
    {
        $modelAQ = self::find();
        $tableName = self::tableName();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        } else {
            $modelAQ->select($tableName . '.*');
        }

        if (isset($params['blockCode'])) {
            $modelAQ->andWhere($tableName . '.block_code =:blockCode', [':blockCode' => $params['blockCode']]);
        }
        
        if (isset($params['subjectCode'])) {
            $modelAQ->andWhere($tableName . '.academic_year_code =:academicYearCode', [':academicYearCode' => $params['academicYearCode']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }
    
    public static function getActiveExamBlock()
    {
        return self::findByParams([
            'status' => caching\ModelCache::IS_ACTIVE_YES
        ]);
    }
    
}
