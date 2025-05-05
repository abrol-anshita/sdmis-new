<?php

namespace common\models;

use Yii;
use common\models\base\Block as BaseBlock;

/**
 * This is the model class for table "block".
 *
 * @property string $Name
 * @property int $stream_code
 * @property int $code
 * @property int $created_on
 * @property int $created_by
 * @property int $modified_on
 * @property int $modified_by
 *
 * @property User $createdBy
 * @property User $modifiedBy
 * @property Stream $stream
 */
class Block extends BaseBlock
{

    
    const BLOCK_1CODE = 11;
    const BLOCK_2CODE = 12;
    const BLOCK_3CODE = 21;

    const STREAM_1BLOCK_1_CODE = 11;
    const STREAM_1BLOCK_2_CODE = 12;
    const STREAM_2BLOCK_1_CODE = 21;
    const STREAM_2BLOCK_2_CODE = 22;
    
    const STREAM_3BLOCK_1_CODE = 31;
    const STREAM_3BLOCK_2_CODE = 32;
    const STREAM_4BLOCK_1_CODE = 41;
    const STREAM_4BLOCK_2_CODE = 42;
    const STREAM_2_BLOCK = 21;
    const STREAM_5BLOCK_1_CODE = 51;
    //const STREAM_3BLOCK_1_CODE = 31;
    //const STREAM_3BLOCK_2_CODE = 32;
   // const STREAM_4BLOCK_1_CODE = 41;
   // const STREAM_4BLOCK_2_CODE = 42;
    
    //Constants for DOB Validation
    const BLOCK_1_DAYMONTH = '31-07';
    const BLOCK_2_DAYMONTH = '31-01';

    const EXAM_BLOCK_1CODE = 104;
    const EXAM_BLOCK_2CODE = 110;

    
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
                'attributes' => ['name','code','stream_code','reference_code','is_active','is_deleted']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'name' => 'cleanEncodeUTF8',
                        'code' => 'cleanEncodeUTF8',
                        'stream_code' => 'cleanEncodeUTF8',
                        'reference_code' => 'cleanEncodeUTF8',
                        'is_active' => 'cleanEncodeUTF8',
                        'is_deleted' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'name' => 'cleanEncodeUTF8',
                        'code' => 'cleanEncodeUTF8',
                        'stream_code' => 'cleanEncodeUTF8',
                        'reference_code' => 'cleanEncodeUTF8',
                        'is_active' => 'cleanEncodeUTF8',
                        'is_deleted' => 'cleanEncodeUTF8',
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

        if (isset($params['name'])) {
            $modelAQ->andWhere($tableName.'.name =:name', [':name' => $params['name']]);
        }
        
        if (isset($params['streamCode'])) {
            $modelAQ->andWhere($tableName.'.stream_code =:streamCode', [':streamCode' => $params['streamCode']]);
        }
        
        if (isset($params['joinBlockDate'])) {
            $modelAQ->innerJoin('block_date', 'block_date.block_code = block.code');
        }
        
        if (isset($params['joinStream'])) {
            $modelAQ->innerJoin('stream', 'stream.code = block.stream_code');
        }
        
        if (isset($params['inStreamCode'])) {
                $modelAQ->andWhere(['IN', 'stream_code', $params['inStreamCode']]);
        }

        // echo $modelAQ->createCommand()->getRawSql();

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

    public static function findByName($name, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['name' => $name], $params));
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
    
    public static function getBlockDropdown()
    {
        $blocks = self::findByParams([
            'isDeleted' => caching\ModelCache::IS_DELETED_NO,
            'status' => caching\ModelCache::IS_ACTIVE_YES,
            'resultCount' => caching\ModelCache::RETURN_ALL,
            'forceCache' => true
        ]);
        
        $block = [];
        foreach($blocks as $list) {
            $block[$list['code']] = $list['name'];
        }
        
        return $block;
    }
    
    public static function getBlockStreamDropdown($args = [])
    {
        $selectCols = array('block.code', 'block.name as block', 'stream.name as stream', 'stream.code as stream_code');
        $params = [
                    'isDeleted' => caching\ModelCache::IS_DELETED_NO,
                    'status' => caching\ModelCache::IS_ACTIVE_YES,
                    'resultCount' => caching\ModelCache::RETURN_ALL,
                    'joinStream' => TRUE,
                    'selectCols' => $selectCols
                ];
        
        $params = \yii\helpers\ArrayHelper::merge($params, $args);
        $blocks = self::findByParams($params);
        $block = [];
        foreach ($blocks as $list) {
            if ($list['stream_code'] == \common\models\Stream::STREAM_1CODE 
                    || (!empty($args['streamName']) && $args['streamName'] == true)) {
                $block[$list['code']] = $list['stream'] ." - ". $list['block'];
            }
            else {
                $block[$list['code']] = $list['stream'];
            }
        }
        
        return $block;
    }
    
    public static function findByStreamCode($streamCode, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['streamCode' => $streamCode], $params));
    }

//    public static function getActiveBlockDate($streamCode)
//    {
//        $blockData = BlockDate::findByStreamCode($streamCode, [
//            'currentlyActiveOnly' => true
//        ]);
//        if(empty($blockData)){
//            return false;
//        }
//        return $blockData;
//    }
    
    // // NOTE: older implementation with foreach replaced with direct query filtering by date (commented on 22-01-2025) 
     public static function getActiveBlockDate($streamCode)
     {
         $blockData = BlockDate::findByStreamCode($streamCode, [
             'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
         ]);
         if(empty($blockData)){
             return false;
         }
         $currentDateTime = date('Y-m-d H:i:s');
         foreach ($blockData as $key => $value) {
             $startDateTime =  date('Y-m-d 00:00:00', strtotime($value['start_date']));
             $endDateTime = date('Y-m-d 24:00:00', strtotime($value['extension_date']));
             if($currentDateTime > $startDateTime && $currentDateTime < $endDateTime){
                 return $value;
                 break;
             }
         }
         return false;
     }
    
    public static function getLastActiveBlockDate($streamCode)
    {
        $blockData = BlockDate::findByStreamCode($streamCode, [
            'orderBy' => 'academic_year_code',
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
        ]);
        if(empty($blockData)){
            return false;
        }
        return  array_pop($blockData);
    }

    public static function getActiveBlock($streamCode)
    {
        $blockDate = self::getActiveBlockDate($streamCode);
        return !empty($blockDate) ? $blockDate['block_code'] : false;
    }
    
    public static function getLastActiveBlock($streamCode)
    {
        $blockDate = self::getLastActiveBlockDate($streamCode);
        return !empty($blockDate) ? ['blockCode' => $blockDate['block_code'], 'academicYearCode' => $blockDate['academic_year_code']] : false;
    }
    
    public static function getNameByCode($code)
    {
        $model = self::findByCode($code);
        if(empty($model)){
            return '';
        }
        
        return $model['name'];
    }
    
    public static function getStreamReferenceCode($blockCode, $params = [])
    {
        $blockModel = self::findByCode($blockCode, $params);
        if(empty($blockModel)){
            return NULL;
        }
        return $blockModel['reference_code'];
    }
    
    public static function getOdeBlock()
    {
        return [
            self::STREAM_3BLOCK_1_CODE => 'Stream 3 Block 1',
            self::STREAM_3BLOCK_2_CODE => 'Stream 3 Block 2',
            self::STREAM_4BLOCK_1_CODE => 'Stream 4 Block 1',
            self::STREAM_4BLOCK_2_CODE => 'Stream 4 Block 2',
        ];
    }
}
