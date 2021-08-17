<?php

namespace common\models;

use Yii;
use components\behaviors\FileuploadBehavior;
use common\models\base\Media as BaseMedia;

/**
 * Description of Media
 *
 * @author Pawan
 */
class Media extends BaseMedia
{
    const TYPE_IMAGE = 'image';
    const TYPE_VIDEO = 'video';
    const TYPE_ATTACHMENT = 'attachment';
    
    const IS_RESULT_YES = 1;
    const IS_HIDDEN_YES = 1;

    /**
     * @inheritdoc
     */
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
            FileuploadBehavior::className(),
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

                if (isset($options['mediaModel']) && $options['mediaModel'] instanceof Media) {
                    $mediaClass = get_class($options['mediaModel']);
                    $mediaModel = new $mediaClass();
                }
                elseif (isset($options['oldMediaId']) && $options['oldMediaId'] > 0) {
                    $mediaModel = Media::findOne($options['oldMediaId']);
                    if ($mediaModel == null) {
                        $mediaModel = new Media;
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
                if ($image['isVideo']) {
                    $mediaModel->media_type = self::TYPE_VIDEO;
                }
                if ($image['isAudio']) {
                    $mediaModel->media_type = self::TYPE_AUDIO;
                }

                if (isset($image['isZip']) && $image['isZip']) {
                    $mediaModel->media_type = self::TYPE_ZIP;
                }
                
                if (!$mediaModel->save()) {
                    throw new \Exception('Error creating Media record.');
                }

                $mediaIds[$imagePrefix] = $mediaModel->id;
                $mediaIds['uniqueName'] = $image['uniqueFileName'];
                $mediaIds['cdnPath'] = $mediaModel->cdn_path;
                $mediaIds['media_type'] = $mediaModel->media_type;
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

        $modelAQ = Media::find();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        else {
            $modelAQ->select('media.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere('media.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['mediaType'])) {
            $modelAQ->andWhere('media.media_type =:mediaType', [':mediaType' => $params['mediaType']]);
        }

        if (isset($params['search']) && !empty($params['search'])) {
            $modelAQ->andFilterWhere(['LIKE', 'caption', $params['search']]);
        }
        
        if (isset($params['isResult'])) {
            $modelAQ->andWhere('media.is_result =:isResult', [':isResult' => $params['isResult']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }
    
    public static function saveOnS3($fileName, $extension) {
        $options = [
            'ProcessLocalFile' => true,
            'RenameFile' => true
        ];
        $filePath = \Yii::getAlias('@webroot') . \Yii::$app->params['upload.baseHttpPath.relative'] . '/' . \Yii::$app->params['upload.dir.tempFolderName'] . '/' . $fileName;

        $model = new \common\models\Media;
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
    
    /**
     * get cdn_path
     * @param type $id
     * @param type $params
     * @return string
     */
    public static function getCdnPathById($id, $params = [])
    {
        $data = self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));

        if (!empty($data)) {
            return $data['cdn_path'];
        }
        return '';
    }

}
