<?php

namespace common\models;

use Yii;
use common\models\base\PcpBatchStudent as BasePcpBatchStudent;
/**
 * Description of PcpBatchStudent
 *
 * @author Amit Handa
 */
class PcpBatchStudent extends BasePcpBatchStudent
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
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['modified_on'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['modified_on'],
                ],
            ],
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['pcp_batch_id', 'student_id']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'pcp_batch_id' => 'cleanEncodeUTF8',
                        'student_id' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'pcp_batch_id' => 'cleanEncodeUTF8',
                        'student_id' => 'cleanEncodeUTF8',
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
        }
        else {
            $modelAQ->select($tableName . '.*');
        }

        if (isset($params['studentId']) && !empty($params['studentId'])) {
            $modelAQ->andWhere($tableName . '.student_id =:studentId', [':studentId' => $params['studentId']]);
        }

        if (isset($params['pcpBatchId'])) {
            $modelAQ->andWhere($tableName . '.pcp_batch_id =:pcpBatchId', [':pcpBatchId' => $params['pcpBatchId']]);
        }
        
        if (isset($params['pcpBatchIds'])) {
            $modelAQ->andWhere(['IN', 'pcp_batch_student.pcp_batch_id', $params['pcpBatchIds']]);
        }
        
        if (isset($params['pcpCalendarId'])) {
            $modelAQ->andWhere($tableName . '.pcp_calendar_id =:pcpCalendarId', [':pcpCalendarId' => $params['pcpCalendarId']]);
        }

        if (isset($params['joinPcpBatch']) && in_array($params['joinPcpBatch'],['innerJoin','leftJoin','rightJoin'])) {
            $modelAQ->{$params['joinPcpBatch']}('pcp_batch', 'pcp_batch_student.pcp_batch_id = pcp_batch.id');
        }

        if (isset($params['joinPcpCalendar']) && in_array($params['joinPcpCalendar'],['innerJoin','leftJoin','rightJoin'])) {
            $modelAQ->{$params['joinPcpCalendar']}('pcp_calendar', 'pcp_batch_student.pcp_batch_id = pcp_calendar.pcp_batch_id');
        }

        if (isset($params['joinStudent']) && in_array($params['joinStudent'],['innerJoin','leftJoin','rightJoin'])) {
            $modelAQ->{$params['joinStudent']}('student', 'pcp_batch_student.student_id = student.id');
        }
        
        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findByStudentId($studentId, $params=[])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId], $params));
    }
    
    public static function findByBatchIds($pcpBatchIds, $params=[])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['pcpBatchIds' => $pcpBatchIds], $params));
    }
    
    public static function findByBatchId($pcpBatchId, $params=[])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['pcpBatchId' => $pcpBatchId], $params));
    }
    
    public static function findByCalendarId($pcpCalendarId, $params=[])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['pcpCalendarId' => $pcpCalendarId], $params));
    }
    
    public static function getTotalStudent($params =[])
    {
        $params['countOnly'] = TRUE;
        return self::findByParams($params);
    }
}
