<?php

namespace common\models;

use Yii;
use common\models\caching\ModelCache;
use common\models\base\ExamCentrePracticalCalendar AS BaseExamCentrePracticalCalendar;

class ExamCentrePracticalCalendar extends BaseExamCentrePracticalCalendar
{
    public static function primaryKey() {
        return ['exam_center_code', 'date'];
    }

    /**
     * @inheritdoc
     */
    public function behaviors() {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_on'],
                ],
            ],
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['exam_centre_code', 'subject_code', 'date', 'seats_available','seats_consume']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'exam_centre_code' => 'cleanEncodeUTF8',
                        'subject_code' => 'cleanEncodeUTF8',
                        'date' => 'cleanEncodeUTF8',
                        'seats_available' => 'cleanEncodeUTF8',
                        'seats_consume' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'exam_centre_code' => 'cleanEncodeUTF8',
                        'subject_code' => 'cleanEncodeUTF8',
                        'date' => 'cleanEncodeUTF8',
                        'seats_available' => 'cleanEncodeUTF8',
                        'seats_consume' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
        ];
    }

    private static function findByParams($params = []) {
        $modelAQ = self::find();
        $tableName = self::tableName();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        } else {
            $modelAQ->select($tableName . '.*');
        }

        if (isset($params['examCenterCode'])) {
            $modelAQ->andWhere($tableName . '.exam_centre_code =:examCenterCode', [':examCenterCode' => $params['examCenterCode']]);
        }

        if (isset($params['date'])) {
            $modelAQ->andWhere($tableName . '.date =:date', [':date' => $params['date']]);
        }
        
        if (isset($params['inMonthYearDates'])) {
            $modelAQ->andWhere(['IN', new \yii\db\Expression('DATE_FORMAT(`date`,"%m-%Y")'), $params['inMonthYearDates']]);
        }
        
       
        if (isset($params['monthlyDate'])) {
            $modelAQ->andWhere(new \yii\db\Expression('MONTH('.$tableName.'.date)').'='.new \yii\db\Expression('MONTH("'.$params['date'].'")'));
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findByExamCenterCode($examCenterCode, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['examCenterCode' => $examCenterCode], $params));
    }

    public static function findByExamDate($date, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['date' => $date], $params));
    }
    
    public static function groupByMonthlyExamCalendar($dates, $params =[])
    {
        $params = [
            'inMonthYearDates' => $dates,
            'groupBy' => 'date',
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
        ];
        return self::findByParams($params);
    }

    public static function getExamDates($code, $params = []) {
        $data = self::findByExamCenterCode($code, [
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
        ]);
        $list = [];
        if(empty($data)){
            return $list;
        }
        if (!empty($data)) {
            foreach ($data as $key => $value) {
                $list[ $value['date']] =  $value['seats_available'] - $value['seats_consume'];
            }
        }
        return $list;
    }
}