<?php

namespace common\models;

use Yii;
use common\models\base\Stream as BaseStream;
use common\models\Block;

/**
 * Description of Stream
 *
 * @author Azam
 */
class Stream extends BaseStream
{

    const STREAM_1ID = 1;
    const STREAM_2ID = 92 ;
    const STREAM_3ID = 93;
    const STREAM_4ID = 93;
    
    const STREAM_1CODE = 1;
    const STREAM_2CODE = 2 ;
    const STREAM_3CODE = 3;
    const STREAM_4CODE = 4;
    const STREAM_5CODE = 5;
    
    const STREAM1_BLOCK1_ENDTIME = '2018-01-08 24:00:00';
    const STREAM1_BLOCK1_CODE = 11;
    const STREAM1_BLOCK1_ENDTIME_KERALA = '2018-10-15 24:00:00';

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
                'attributes' => ['name', 'description','enrolment_code']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'name' => 'cleanEncodeUTF8',
                        'description' => 'cleanEncodeUTF8',
                        'enrolment_code' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'name' => 'cleanEncodeUTF8',
                        'description' => 'cleanEncodeUTF8',
                        'enrolment_code' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
            \components\behaviors\GuidBehavior::className()
        ];
    }
    
    public function afterSave($insert, $changedAttributes)
    {
        (new caching\ModelCache(self::className(), ['forceCache' => true]))->removeModelCache();
        return parent::afterSave($insert, $changedAttributes);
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

        if (isset($params['code'])) {
            $modelAQ->andWhere($tableName.'.code =:code', [':code' => $params['code']]);
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName.'.guid =:guid', [':guid' => $params['guid']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }
    
    public static function findByCode($code, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['code' => $code], $params));
    }

    public static function findByGuid($guid, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }

    /***
     * Get all data from table
     */
    public static function getAll($params = [])
    {
        $queryParams = \yii\helpers\ArrayHelper::merge([
            'resultCount' => 'all',
        ],$params);
        return self::findByParams($queryParams);
    }
    
    public static function getStreamDropdown($params = [])
    {
        $streams = self::findByParams(\yii\helpers\ArrayHelper::merge([
            'isDeleted' => caching\ModelCache::IS_DELETED_NO,
            'status' => caching\ModelCache::IS_ACTIVE_YES,
            'resultCount' => caching\ModelCache::RETURN_ALL,
            'forceCache' => true
        ], $params));
        
        $stream = [];
        foreach ($streams as $list) {
            if(isset($params['excludeOnDemand']) && $params['excludeOnDemand']) {
               if($list['code'] == self::STREAM_3CODE || $list['code'] == self::STREAM_4CODE)  {
                   continue;
               }
            }
            if (isset($params['showBlock']) && $params['showBlock'] && in_array($list['code'],[self::STREAM_1CODE, self::STREAM_3CODE, self::STREAM_4CODE])) {
                if($list['code'] == self::STREAM_1CODE){
                    $stream[Block::STREAM_1BLOCK_1_CODE] = $list['name'] . '- Block 1';
                    $stream[Block::STREAM_1BLOCK_2_CODE] = $list['name'] . '- Block 2';
                }
                if ($list['code'] == self::STREAM_3CODE) {
                    $stream[Block::STREAM_3BLOCK_1_CODE] = $list['name'] . '- Block 1';
                    $stream[Block::STREAM_3BLOCK_2_CODE] = $list['name'] . '- Block 2';
                }
                if ($list['code'] == self::STREAM_4CODE) {
                    $stream[Block::STREAM_4BLOCK_1_CODE] = $list['name'] . '- Block 1';
                    $stream[Block::STREAM_4BLOCK_2_CODE] = $list['name'] . '- Block 2';
                }
            }
            else {
                $stream[$list['code']] = $list['name'];
            }
        }

        return $stream;
    }
    
    public static function getStreamName($streamCode)
    {
        $data = self::getStreamDropdown();
        if(array_key_exists($streamCode, $data)){
            return $data[$streamCode];
        }
        
        return 'Invalid Value';
    }
    
    public static function getActiveStreams($params = [])
    {
        $blockDates = BlockDate::find()
                ->where(['>=','academic_year_code', AcademicYear::ACADEMIC_YEAR_2018])
                ->all();
        if(empty($blockDates)){
            return [];
        }
        $streamList = [];
        foreach ($blockDates as $key => $blockDate) {
            $currentDate = time();
            $startDate = strtotime($blockDate['start_date']);
            $endDate = strtotime($blockDate['extension_date']);
            if($endDate < $currentDate || $startDate > $currentDate){
                continue;
            }
            $streamList[$blockDate->stream_code] = Stream::getStreamName($blockDate->stream_code);
        }
        foreach ($streamList as $code => $value) {
            if (!empty($params['streamCode']) && $params['streamCode'] == $code) {
                unset($streamList[$code]);
            }
            if($params['courseCode'] == Course::SECONDARY){
                unset($streamList[self::STREAM_4CODE]);
            }
            if($params['courseCode'] == Course::SENIOR_SECONDARY){
                unset($streamList[self::STREAM_3CODE]);
            }
            if(!empty($streamList[$code]) && $code >= self::STREAM_3CODE){
                $streamList[$code] = $streamList[$code]. ' (On-demand)';
            }
            if ($code == self::STREAM_5CODE) {
                unset($streamList[$code]);
            }
        }
        return $streamList;
    }

    public static function getOdeStream()
    {
        return [
            self::STREAM_3CODE => 'Stream 3',
            self::STREAM_4CODE => 'Stream 4'
        ];
    }
}
