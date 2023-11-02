<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace result\models;

use Yii;
use components\behaviors\FileuploadBehavior;
use common\models\base\ResultMedia as BaseResultMedia;

/**
 * Description of ResultMedia
 *
 * @author Pawan Kumar
 */
class ResultMedia extends BaseResultMedia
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
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_on']
                ]
            ],
            FileuploadBehavior::className(),
        ];
    }

    public function processLocalFileAndCreateNewMedia($localFilePath, $options = [])
    {
        $options["ProcessLocalFile"] = TRUE;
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
                else {
                    $this->uploadAndSaveToS3($file, $options);
                }
            }
            else {
                if (isset($options["ProcessLocalFile"]) && $options["ProcessLocalFile"]) {
                    $this->uploadFile(new \yii\web\UploadedFile, $options);
                }
                else {
                    $this->uploadFile($file, $options);
                }
            }

            foreach ($this->uploadResponse as $imagePrefix => $image) {

                if (isset($options['resultMediaModel']) && $options['resultMediaModel'] instanceof ResultMedia) {
                    $resultMediaClass = get_class($options['resultMediaModel']);
                    $model = new $resultMediaClass();
                }
                elseif (isset($options['oldMediaId']) && $options['oldMediaId'] > 0) {
                    $model = ResultMedia::findOne($options['oldMediaId']);
                    if ($model == null) {
                        $model = new ResultMedia;
                        $model->isNewRecord = TRUE;
                    }
                }
                else {
                    $model = new ResultMedia;
                    $model->isNewRecord = TRUE;
                }

                $model->filename = $image['origFileName'];
                $model->filesize = $image['fileSize'];
                $model->cdn_path = \Yii::$app->params['upload.baseHttpPath'] . '/' . $image['localRelativePath'];
                $model->filepath = $image['localRelativePath'];
                if (Yii::$app->params['upload.uploadToS3']) {
                    $model->cdn_path = $image['s3Result']['ObjectURL'];
                }
                if (!empty($options['uploadedDate'])) {
                    $model->uploaded_date = $options['uploadedDate'];
                }


                if (!$model->save()) {
                    throw new \Exception('Error creating Result Media record.');
                }

                $mediaIds[$imagePrefix] = $model->id;
                $mediaIds['uniqueName'] = $image['uniqueFileName'];
                $mediaIds['cdnPath'] = $model->cdn_path;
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
            throw new \Exception($e->getMessage());
        }

        return $mediaIds;
    }

    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    private static function findByParams($params = [])
    {

        $modelAQ = ResultMedia::find();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        else {
            $modelAQ->select('result_media.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere('result_media.id =:id', [':id' => $params['id']]);
        }

        return (new \common\models\caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function saveOnS3($fileName, $extension)
    {
        $options = [
            'ProcessLocalFile' => true,
            'RenameFile' => true
        ];
        $filePath = \Yii::getAlias('@webroot') . \Yii::$app->params['upload.baseHttpPath.relative'] . '/' . \Yii::$app->params['upload.dir.tempFolderName'] . '/' . $fileName;

        $model = new ResultMedia;
        $awsResponse = $model->processLocalFileAndCreateNewMedia($filePath, $options);
        return $response = ['success' => 1, 'extension' => $extension, 'fileName' => $fileName, 'media' => $awsResponse];
    }

    public static function downloadRemoteMedia($mediaModel)
    {
        try {

            $uploadDir = \Yii::$app->params['upload.dir'] . "/downloads";
            $imgAbsoluteLocalPath = $uploadDir . "/" . $mediaModel['filename'];

            //Download File Locally
            \components\Helper::DownloadRemoteFile($mediaModel['cdn_path'], $imgAbsoluteLocalPath);
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
        return true;
    }

    public static function getMediaRelatedPath($mediaName)
    {
        return \Yii::getAlias('@webroot') . \Yii::$app->params['upload.baseHttpPath.relative'] . '/' . \Yii::$app->params['upload.dir.tempFolderName'] . '/' . $mediaName;

        // return \Yii::getAlias('@webroot') . \Yii::$app->params['upload.baseHttpPath.relative'] . '/' . \Yii::$app->params['upload.dir.tempFolderName'] . '/' . \Yii::$app->params['amazons3.bucket.result.dir'] . '/' . $mediaName;
    }

    public static function getMediaUploadDirectory()
    {
        return \Yii::$app->params['upload.dir'] . "/" . \Yii::$app->params['upload.dir.tempFolderName'];
        // return \Yii::$app->params['upload.dir'] . "/" . \Yii::$app->params['upload.dir.tempFolderName']. '/' . \Yii::$app->params['amazons3.bucket.result.dir'];
    }

}
