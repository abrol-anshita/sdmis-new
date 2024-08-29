<?php

namespace common\models;

use Yii;
use components\behaviors\FileuploadBehavior;
use yii\helpers\ArrayHelper;
use common\models\base\OndemandAwardMedia as BaseOndemandAwardMedia;

class OndemandAwardMedia extends BaseOndemandAwardMedia
{
    /**
     * @inheritdoc
     */
    
    const TYPE_IMAGE = 'image';
    const TYPE_VIDEO = 'video';
    const TYPE_ATTACHMENT = 'attachment';
    
    const IS_NOT_PROCESS = 0;
    const IS_PROCESSED = 1;
    const IS_READY_TO_PROCESS = 2;
    const IS_PROCESSED_FAILED = -1;
    const RETRY_IS_PROCESSED_FAILED = -2;
    const LIMIT = 200;
    
    public $schedulerJobError;
    
    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_on', 'modified_on'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['modified_on']
                ]
            ],
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['academic_year_code','block_code','filename','media_id','total_rows','success_rows','processed_rows','failed_rows','is_processed','beanstalk_job_id']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'filename' => 'cleanEncodeUTF8',
                        'academic_year_code' => 'cleanEncodeUTF8',
                        'block_code' => 'cleanEncodeUTF8',
                        'media_id' => 'cleanEncodeUTF8',
                        'total_rows' => 'cleanEncodeUTF8',
                        'success_rows' => 'cleanEncodeUTF8',
                        'processed_rows' => 'cleanEncodeUTF8',
                        'failed_rows' => 'cleanEncodeUTF8',
                        'is_processed' => 'cleanEncodeUTF8',
                        'beanstalk_job_id' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'filename' => 'cleanEncodeUTF8',
                        'academic_year_code' => 'cleanEncodeUTF8',
                        'block_code' => 'cleanEncodeUTF8',
                        'media_id' => 'cleanEncodeUTF8',
                        'total_rows' => 'cleanEncodeUTF8',
                        'success_rows' => 'cleanEncodeUTF8',
                        'processed_rows' => 'cleanEncodeUTF8',
                        'failed_rows' => 'cleanEncodeUTF8',
                        'is_processed' => 'cleanEncodeUTF8',
                        'beanstalk_job_id' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
            \components\behaviors\GuidBehavior::className()
        ];
    }

    public function afterDelete()
    {
        if ($this->cdn_uploaded) {
            $this->deleteFileFromS3($this->cdn_path);
        }
        return parent::afterDelete();
    }

    public function processLocalFileAndCreateNewMedia($localFilePath, $options = [])
    {
        $options["ProcessLocalFile"] = TRUE;
        $options["LocalFilePath"] = $localFilePath;
        return $this->uploadAndCreateNewMedia(new \yii\web\UploadedFile(), $options);
    }
    
    public function processRemoteFileAndCreateNewMedia($localFilePath, $options = [])
    {
        $options["ProcessRemoteFile"] = TRUE;
        $options["LocalFilePath"] = $localFilePath;
        return $this->uploadAndCreateNewMedia(new \yii\web\UploadedFile(), $options);
    }
    
    public function uploadAndCreateNewMedia(\yii\web\UploadedFile $file, $options = array())
    {
        try {
            $mediaIds = [];
            $uploadToS3 = Yii::$app->params['upload.uploadToS3'];
            if ($uploadToS3) {
                if (isset($options["ProcessLocalFile"]) && $options["ProcessLocalFile"]) { 
                    $this->processLocalFileAndSaveToS3($options["LocalFilePath"], $options);
                }
                else if (isset($options["ProcessRemoteFile"]) && $options["ProcessRemoteFile"]) {
                    $this->processRemoteFileAndSaveToS3($options["LocalFilePath"], $options);
                }
                else {
                    $this->uploadAndSaveToS3($file, $options);
                }
            }
            else {
                if (isset($options["ProcessLocalFile"]) && $options["ProcessLocalFile"]) {
                    $this->uploadFile(new \yii\web\UploadedFile, $options);
                }
                else if (isset($options["ProcessRemoteFile"]) && $options["ProcessRemoteFile"]) {
                    $this->processLocalFileAndSaveToS3($options["LocalFilePath"], $options);
                }
                else {
                    $this->uploadFile($file, $options);
                }
            }
                
            foreach ($this->uploadResponse as $imagePrefix => $image) {

                if (isset($options['mediaModel']) && $options['mediaModel'] instanceof OndemandAwardMedia) {
                    $mediaClass = get_class($options['mediaModel']);
                    $mediaModel = new $mediaClass();
                }
                elseif (isset($options['oldMediaId']) && $options['oldMediaId'] > 0) {
                    $mediaModel = OndemandAwardMedia::findOne($options['oldMediaId']);
                    if ($mediaModel == null) {
                        $mediaModel = new OndemandAwardMedia;
                        $mediaModel->isNewRecord = TRUE;
                    }
                }
                else {
                    $mediaModel = new Media;
                    $mediaModel->isNewRecord = TRUE;
                }

                $mediaModel->filename = $image['origFileName'];
                $mediaModel->filesize = $image['fileSize'];
                $mediaModel->filetype = is_array($image['imageProperties']) && count($image['imageProperties']) ? image_type_to_mime_type($image['imageProperties'][2]) : $file->type;
                if (Yii::$app->params['upload.uploadToS3']) {
                    $mediaModel->cdn_path = $image['s3Result']['ObjectURL'];
                    $mediaModel->cdn_uploaded = 1;
                }
                else {
                    $mediaModel->cdn_path = \Yii::$app->params['upload.baseHttpPath'] . '/' . $image['localRelativePath'];
                    $mediaModel->cdn_uploaded = 0;
                }

                $mediaModel->media_type = self::TYPE_ATTACHMENT;
                $mediaModel->filepath = $image['localRelativePath'];
                if ($image['isImage']) {
                    $mediaModel->media_type = self::TYPE_IMAGE;
                    $mediaModel->width = $image['imageProperties'][0]; // width
                    $mediaModel->height = $image['imageProperties'][1]; // height
                }
                
                if (!$mediaModel->save()) {
                    throw new \Exception('Error creating Media record.');
                }

                $mediaIds[$imagePrefix] = $mediaModel->id;
                $mediaIds['uniqueName'] = $image['uniqueFileName'];
                $mediaIds['cdnPath'] = $mediaModel->cdn_path;
            }
            // lets delete the source files if we are uploading it to CDN
            if (\Yii::$app->params['upload.deletelocalfile.afterUploadToS3'] && Yii::$app->params['upload.uploadToS3']) {
                foreach ($this->uploadResponse as $imagePrefix => $image) {
                    if (isset($image['s3Result']['ObjectURL']) && !empty($image['s3Result']['ObjectURL']) && is_file($image['localAbsFilePath'])) {
                        $this->deleteLocalFile($image['localRelativePath']);
                    }
                }
            }
        }
        catch (\Exception $e) {
            //print_r($e->getTraceAsString()); die;
            throw new \Exception($e->getMessage());
        }

        return $mediaIds;
    }
    
    public static function findById($id, $params=[])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    private static function findByParams($params = [])
    {
        $modelAQ = OndemandAwardMedia::find();
        
        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        else {
            $modelAQ->select(self::tableName().'.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere(self::tableName().'.id =:id', [':id' => $params['id']]);
        }
        
        if (array_key_exists('isProcessed', $params)) {
            $modelAQ->andWhere(self::tableName().'.is_processed =:isProcessed', [':isProcessed' => $params['isProcessed']]);
        }
        
        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }
    
    public static function saveOnS3($fileName, $extension) {
        $options = [
            'ProcessLocalFile' => true,
            'RenameFile' => true
        ];
        $filePath = \Yii::getAlias('@webroot') . \Yii::$app->params['upload.baseHttpPath.relative'] . '/' . \Yii::$app->params['upload.dir.tempFolderName'] . '/' . $fileName;

        $model = new \common\models\OndemandAwardMedia;
        $awsResponse = $model->processLocalFileAndCreateNewMedia($filePath, $options);
        return $response = ['success' => 1, 'extension' => $extension, 'fileName' => $fileName, 'media' => $awsResponse];
    }
    
    public static function downloadRemoteMedia($mediaModel)
    {
        try {

            $uploadDir = \Yii::$app->params['upload.dir'] . "/downloads";
            $imgAbsoluteLocalPath = $uploadDir . "/" . $mediaModel['filename'];

            //Download File Locally
            \components\Helper::DownloadRemoteFile(Yii::$app->amazons3->getPrivateMediaUrl($mediaModel['cdn_path']), $imgAbsoluteLocalPath);
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
        return true;
    }
    
    public static function getMediaRelatedPath($mediaName)
    {
        return \Yii::getAlias('@webroot') . \Yii::$app->params['upload.baseHttpPath.relative'] . '/' . \Yii::$app->params['upload.dir.tempFolderName'] . '/' . $mediaName;
    }
    public static function getMediaUploadDirectory()
    {
        return \Yii::$app->params['upload.dir'] . "/" . \Yii::$app->params['upload.dir.tempFolderName'];
    }
    
    public function saveRecord($data)
    {
        try{
            $this->attributes = $data;
            if(!$this->save()){
                throw new \components\exceptions\AppException(\components\Helper::convertModelErrorsToString($this->getErrors()));
            }
            return $this->id;
        } catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
    
    public function createSchedulerJob()
    {
        try {
            $params = [
                'selectCols' => 'id',
                'isProcessed' => self::IS_NOT_PROCESS,
                'limit' => self::LIMIT,
                'orderBy' => [
                    'id' => SORT_ASC
                ],
                'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
            ];
            
            $model = self::findByParams($params);
            
            if ($model == NULL) {
                return FALSE;
            }

            $awardData = ArrayHelper::getColumn($model, 'id');

            //update flag for processing
            foreach ($awardData as $olroll) {
                $beanstalkJobId = \common\models\BeanstalkJob::createOdeAwardJob(['awardData' => $olroll]);
                if(empty($beanstalkJobId)){
                    throw new \components\exceptions\AppException('Beanstalk Job can not be created');
                }
                self::updateAll([
                    'is_processed' => self::IS_READY_TO_PROCESS,
                    'beanstalk_job_id' => $beanstalkJobId
                        ], 'id=:id', [':id' => $olroll]);
            }
        }
        catch (\Exception $ex) {
            \Yii::error('ODE Award Job Error - ' . $ex->getMessage());
        }
        return TRUE;
    }
    
    public function downloadAndProcessResultFile($odeAwardMediaId)
    {
        $model = self::findById($odeAwardMediaId, [
            'resultFormat' => caching\ModelCache::RETURN_TYPE_OBJECT
        ]);
        if (empty($model)) {
            $this->schedulerJobError = 'Invalid award media Id';
            return false;
        }
        
        $media = Media::findById($model->media_id);
        if (empty($media)) {
            $this->schedulerJobError = 'Invalid media Id';
            return false;
        }
        
        $uploadDir = Yii::getAlias('@backend') . "/web/uploads/temp";
        $imgAbsoluteLocalPath = $uploadDir . "/" . $media['filename'];
        \components\Helper::DownloadRemoteFile(Yii::$app->amazons3->getPrivateMediaUrl($media['cdn_path']), $imgAbsoluteLocalPath);
        $path = $imgAbsoluteLocalPath;
        
        $table = new \common\components\xbase\Table($path);
        $tableColumns = $table->getColumns();
        $columns = array_keys($tableColumns);
        $successCount = 0;
        $failCount = 0;
        $col_count = count($columns);
        while ($record = $table->nextRecord()) {
            
            $rec['regional_code'] = str_replace('R', '1',$record->region );
            $rec['sub'] =  substr($record->sub, -3);
            $rec['exam_date'] =  $record->date;
            $rec['serial'] =  $record->serial;
            $rec['academic_year'] = $model->academic_year_code;    
            $rec['block_code'] = $model->block_code;
            
            $subject_record = Subject::findByCode($rec['sub']);
            $courseCode = $subject_record['course_code'];
            
            if($courseCode == Course::SECONDARY && !in_array($model->block_code, [Block::STREAM_3BLOCK_1_CODE, Block::STREAM_3BLOCK_2_CODE])){
                $this->schedulerJobError = 'subject doesn\'t match stream/block code';
                return false;
            }
            
            if($courseCode == Course::SENIOR_SECONDARY && !in_array($model->block_code, [Block::STREAM_4BLOCK_1_CODE, Block::STREAM_4BLOCK_2_CODE])){
                $this->schedulerJobError = 'subject doesn\'t match stream/block code';
                return false;
            }
            
            for($i = 4; $i <$col_count; $i++)
            {
                $rec['roll'] = $record->{$columns[$i]};
                if(empty($rec['roll']) || !is_numeric($rec['roll'])){
                    continue;
                }
                $response  = \common\models\OndemandAward::saveRecord($rec);
                if($response){
                    $successCount++;
                }else{
                    $failCount++;
                }
            }
        } 
        
        $totalCount = $successCount + $failCount;
        
        $model->total_rows = $totalCount;
        $model->processed_rows = $totalCount;
        $model->success_rows = $successCount;
        $model->failed_rows = $failCount;
        $model->save(true, ['total_rows', 'processed_rows', 'success_rows', 'failed_rows']);
        
        @unlink($imgAbsoluteLocalPath);
        
        return true;
    }
}
