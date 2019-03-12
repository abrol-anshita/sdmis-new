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
    
    const STREAM1_BLOCK1_ENDTIME = '2018-01-08 24:00:00';
    const STREAM1_BLOCK1_CODE = 12;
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
    
    public static function getStreamDropdown($params = [])
    {
        $streams = self::findByParams(\yii\helpers\ArrayHelper::merge([
            'isDeleted' => caching\ModelCache::IS_DELETED_NO,
            'status' => caching\ModelCache::IS_ACTIVE_YES,
            'resultCount' => caching\ModelCache::RETURN_ALL
        ], $params));
        
        $stream = [];
        foreach ($streams as $list) {
            if(isset($params['excludeOnDemand']) && $params['excludeOnDemand']) {
               if($list['code'] == self::STREAM_3CODE || $list['code'] == self::STREAM_4CODE)  {
                   continue;
               }
            }
            if (isset($params['showBlock']) && $params['showBlock'] && $list['code'] == self::STREAM_1CODE) {
                $stream[Block::STREAM_1BLOCK_1_CODE] = $list['name'] . '- Block 1';
                $stream[Block::STREAM_1BLOCK_2_CODE] = $list['name'] . '- Block 2';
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
    
    public static function getStreamReference($studentModel)
    {
        $streamCode = $studentModel->stream_code;
        if($streamCode === self::STREAM_1CODE && $studentModel->block_code == Block::STREAM_1BLOCK_1_CODE){
            return 'A';
        }elseif ($streamCode === self::STREAM_1CODE && $studentModel->block_code == Block::STREAM_1BLOCK_2_CODE) {
            return 'N';
        }elseif ($streamCode === self::STREAM_2CODE) {
            return 'B';
        }elseif ($streamCode === self::STREAM_3CODE) {
            return 'C';
        }elseif ($streamCode === self::STREAM_4CODE) {
            return 'D';
        }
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
            $streamList[$blockDate->stream_code] = $blockDate->streamCode->name;
        }
        foreach ($streamList as $code => $value) {
            if ($params['streamCode'] == $code) {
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
        }
        return $streamList;
    }
}
