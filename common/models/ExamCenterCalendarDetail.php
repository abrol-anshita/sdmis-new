<?php

namespace common\models;

use Yii;
use common\models\base\ExamCenterCalendarDetail as BaseExamCenterCalendarDetail;

class ExamCenterCalendarDetail extends BaseExamCenterCalendarDetail {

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
                'attributes' => ['exam_center_calendar_id', 'subject_code']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'exam_center_calendar_id' => 'cleanEncodeUTF8',
                        'subject_code' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'exam_center_calendar_id' => 'cleanEncodeUTF8',
                        'subject_code' => 'cleanEncodeUTF8',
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

        if (isset($params['examCenterCalendarId'])) {
            $modelAQ->andWhere($tableName . '.exam_center_calendar_id =:examCenterCalendarId', [':examCenterCalendarId' => $params['examCenterCalendarId']]);
        }

        if (isset($params['subjectCode'])) {
            $modelAQ->andWhere($tableName . '.subject_code =:subjectCode', [':subjectCode' => $params['subjectCode']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findByExamCenterCalendarId($examCenterCalendarId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['examCenterCalendarId' => $examCenterCalendarId], $params));
    }

}
