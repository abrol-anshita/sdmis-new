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

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findByStudentId($studentId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId], $params));
    }

    public static function findByPcpCalendarId($pcpCalendarId, $params = []) {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['pcpCalendarId' => $pcpCalendarId], $params));
    }
    
    public static function SaveDocument($studentId, $type, $mediaId)
    {
        $studentModel = Student::findById($studentId);
        
        $model = self::findByStudentId($studentId, [
            'type' => $type,
            'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
        ]);
        if(empty($model)){
            $model = new \common\models\PcpBatchCalendarMedia();
            $model->student_id = $studentId;
            $model->type = $type;
            if($studentModel['application_status'] == Student::APPLICATION_STATUS_DOC_REQUIRED){
                $model->is_approved = self::IS_RE_UPLOADED;
            }else{
                $model->is_approved = self::IS_APPROVED_NO;
            }
        }else{
            if($model->is_approved == self::IS_REJECTED_YES || $model->is_approved == self::IS_RE_UPLOADED || $model->is_approved == self::IS_APPROVED_NO){
                $model->is_approved = self::IS_RE_UPLOADED;
            }
        }
        $model->media_id = $mediaId;
        if($model->save()){
            return true;
        }
        return false;
    }
    
     public static function saveVideo($studentId, $mediaId)
    {
        $studentModel = Student::findById($studentId);
        $model = new \common\models\PcpBatchCalendarMedia();
        $model->student_id = $studentId;
        $model->type = PcpBatchCalendarMedia::APP_VIDEO;
        $model->is_approved = self::IS_APPROVED_NO;
        $model->media_id = $mediaId;
        if($model->save()){
            return true;
        }
        return false;
    }
    
    public static function isRejectedDocument($studentId, $params = [])
    {
        $params['rejectedOnly'] = TRUE;
        $params['existOnly'] = TRUE;
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId], $params));   
    }
    
    public static function isReUploadedDocument($studentId, $params = [])
    {
        $params['reUploadedOnly'] = TRUE;
        $params['existOnly'] = TRUE;
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId], $params));   
    }
    
    public static function isAllDocumentPending($studentId)
    {
        $total = self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId], ['countOnly' => TRUE]));
        $pending = self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId], ['pendingOnly' => TRUE, 'countOnly' => TRUE]));
        return ($total == $pending) ? TRUE : FALSE;
    }

    public static function checkPendingOrRejectedDoc($studentId, $params =[])
    {
        $params['isPendingOrRejectedOrReUploadedDoc'] =  TRUE;
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId], $params));
    }
    
    public static function getDocuments($studentId, $params = [])
    {
        $queryParams = [
            'selectCols' => 'pcp_batch_calendar_media.*, media.cdn_path, media.id AS mediaId, media.created_on',
            'leftJoinMedia' => TRUE,
            'studentId' => $studentId,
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

    public static function getDocumentCount($studentId)
    {
        $count = self::findByStudentId($studentId, [
            'countOnly' => 1
        ]);
        if(!empty($count) && $count > 0){
            return $count;
        }
        return 0;
    }
    
}
