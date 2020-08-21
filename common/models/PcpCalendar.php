<?php

namespace common\models;

use Yii;
use common\models\base\PcpCalendar as BasePcpCalendar;
use common\models\Block;

/**
 * Description of PcpCalendar
 *
 * @author Amit Handa
 */
class PcpCalendar extends BasePcpCalendar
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
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['start_time', 'end_time', 'tutor_name']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'start_time' => 'cleanEncodeUTF8',
                        'end_time' => 'cleanEncodeUTF8',
                        'tutor_name' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'start_time' => 'cleanEncodeUTF8',
                        'end_time' => 'cleanEncodeUTF8',
                        'tutor_name' => 'cleanEncodeUTF8',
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
            $modelAQ->select($tableName.'.*');
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName.'.guid =:guid', [':guid' => $params['guid']]);
        }
        
        if (isset($params['pcpBatchId'])) {
            $modelAQ->andWhere($tableName.'.pcp_batch_id =:pcpBatchId', [':pcpBatchId' => $params['pcpBatchId']]);
        }
        
        if (isset($params['greaterDate'])) {
            $modelAQ->andWhere($tableName.'.date > :greaterDate', [':greaterDate' => date('Y-m-d', strtotime($params['greaterDate']))]);
        }
        
        if (isset($params['date'])) {
            $modelAQ->andWhere($tableName.'.date = :date', [':date' => $params['date']]);
        }
        
        if(isset($params['joinPcpBatch'])){
            $modelAQ->{$params['joinPcpBatch']}('pcp_batch', 'pcp_batch.id = pcp_calendar.pcp_batch_id');
            if (isset($params['studyCenterId'])) {
                $modelAQ->andWhere('pcp_batch.study_center_id = :studyCenterId', [':studyCenterId' => $params['studyCenterId']]);
            }
            if (isset($params['subjectCode'])) {
                $modelAQ->andWhere('pcp_batch.subject_code = :subjectCode', [':subjectCode' => $params['subjectCode']]);
            }
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findByGuid($guid, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }
    
    public static function findByPcpBatchId($pcpBatchId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['pcpBatchId' => $pcpBatchId], $params));
    }
    
    public static function findByDate($date, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['date' => $date], $params));
    }
    
}
