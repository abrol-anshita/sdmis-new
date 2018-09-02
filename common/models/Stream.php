<?php

namespace common\models;

use Yii;
use common\models\base\Stream as BaseStream;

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
        $streams = self::findByParams([
            'isDeleted' => caching\ModelCache::IS_DELETED_NO,
            'status' => caching\ModelCache::IS_ACTIVE_YES,
            'resultCount' => caching\ModelCache::RETURN_ALL
        ]);
        
        $stream = [];
        foreach($streams as $list) {
            if(isset($params['excludeStream']) && $params['excludeStream'] == $list['code']) {
                continue;
            }
            $stream[$list['code']] = $list['name'];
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
    
    public static function getStreamReference($streamCode)
    {
        if($streamCode === 1){
            return 'A';
        }elseif ($streamCode === 2) {
            return 'B';
        }elseif ($streamCode === 3) {
            return 'C';
        }elseif ($streamCode === 4) {
            return 'D';
        }
    }
}
