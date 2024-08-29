<?php

namespace common\models;

use Yii;
use common\models\base\PcpBatchCalendarMedia as BasePcpBatchCalendarMedia;

/**
 * Description of PcpBatchCalendarMedia
 *
 * @author Pawan Kumar
 */
class PcpBatchCalendarMedia extends BasePcpBatchCalendarMedia
{
    
    const TYPE_IMAGE = 1;
    const TYPE_VIDEO = 2;
    const STATUS_ACTIVE = 1;
    const STATUS_INACTIVE = 0;
    const IS_DELETED_YES = 1;
    const IS_DELETED_NO = 0;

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
                'attributes' => ['pcp_batch_id', 'pcp_calendar_id','media_id','type','is_deleted','status']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'pcp_batch_id' => 'cleanEncodeUTF8',
                        'pcp_calendar_id' => 'cleanEncodeUTF8',
                        'media_id' => 'cleanEncodeUTF8',
                        'type' => 'cleanEncodeUTF8',
                        'is_deleted' => 'cleanEncodeUTF8',
                        'status' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'pcp_batch_id' => 'cleanEncodeUTF8',
                        'pcp_calendar_id' => 'cleanEncodeUTF8',
                        'media_id' => 'cleanEncodeUTF8',
                        'type' => 'cleanEncodeUTF8',
                        'is_deleted' => 'cleanEncodeUTF8',
                        'status' => 'cleanEncodeUTF8',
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
        
        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName . '.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['pcpCalendarId'])) {
            $modelAQ->andWhere($tableName . '.pcp_calendar_id =:pcpCalendarId', [':pcpCalendarId' => $params['pcpCalendarId']]);
        }

        if (isset($params['pcpBatchId'])) {
            $modelAQ->andWhere($tableName . '.pcp_batch_id =:pcpBatchId', [':pcpBatchId' => $params['studentId']]);
        }
        
        if (isset($params['type'])) {        
            $modelAQ->andWhere($tableName . '.type =:type', [':type' => $params['type']]);
        }
        
        if (isset($params['mediaId'])) {
            $modelAQ->andWhere($tableName . '.media_id =:mediaId', [':mediaId' => $params['mediaId']]);
        }
        
        if (isset($params['isDeleted'])) {
            $modelAQ->andWhere($tableName . '.is_deleted =:isDeleted', [':isDeleted' => $params['isDeleted']]);
        }
        
        if (isset($params['joinMedia'])) {
            $modelAQ->innerJoin('media', 'media.id = pcp_batch_calendar_media.media_id');
        }
        else if(isset($params['leftJoinMedia'])) {
            $modelAQ->leftJoin('media', 'media.id = pcp_batch_calendar_media.media_id');
        }

        if (isset($params['modifiedBy'])) {
            $modelAQ->andWhere($tableName . '.modified_by =:modifiedBy', [':modifiedBy' => $params['modifiedBy']]);
        }
        
        if (isset($params['modifiedDate'])) {
            $modelAQ->andWhere($tableName . '.modified_date =:modifiedDate', [':modifiedDate' => $params['modifiedDate']]);
        }       
        
        $rawSql = $modelAQ->createCommand()->getRawSql();
        if($rawSql == 'SELECT `pcp_batch_calendar_media`.* FROM `pcp_batch_calendar_media`'){
            throw new \components\exceptions\AppException('Student Document Model parameter empty case.');
        }

        // echo $rawSql;die;

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findByMediaId($mediaId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['mediaId' => $mediaId], $params));
    }

    public static function findByPcpCalendarId($pcpCalendarId, $params = []) {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['pcpCalendarId' => $pcpCalendarId], $params));
    }    
  
    
    public static function getDocuments($pcpCalendarId, $params = [])
    {
        $queryParams = [
            'selectCols' => 'pcp_batch_calendar_media.*, media.cdn_path, media.id AS mediaId, media.created_on',
            'leftJoinMedia' => TRUE,
            'pcpCalendarId' => $pcpCalendarId,
            'resultCount' => caching\ModelCache::RETURN_ALL,
            'orderBy' => [
                'pcp_batch_calendar_media.type' => SORT_ASC
            ]
        ];

        return self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
    }

    public static function getDocumentsByType($type, $params = [])
    {
        $queryParams = [
            'selectCols' => 'pcp_batch_calendar_media.*, media.cdn_path, media.id AS mediaId, media.created_on',
            'leftJoinMedia' => TRUE,
            'type' => $type,
            'resultCount' => caching\ModelCache::RETURN_ALL,
            
        ];

        return self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
    }

    public static function getType()
    {
        return [
            self::TYPE_IMAGE => 'Image',
            self::TYPE_VIDEO => 'Video'
        ];
    }
    
    public static function getTypeName($id)
    {
        $data = self::getType();
        if(array_key_exists($id, $data)){
            return $data[$id];
        }
        return 'Invalid Value';
    }

    public static function getDocumentCount($pcpCalendarId)
    {
        $count = self::findByPcpCalendarId($pcpCalendarId, [
            'countOnly' => 1
        ]);
        if(!empty($count) && $count > 0){
            return $count;
        }
        return 0;
    }
    
}
