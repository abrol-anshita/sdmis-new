<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace backend\models;


use Yii;
use yii\base\Model;
use yii\web\UploadedFile;
/**
 * Description of MultipleUploadForm
 *
 * @author Pawan
 */
class MultipleUploadForm extends Model
{

    /**
     * @var UploadedFile[]
     */
    public $secondary = TRUE;
    public $imageFiles;

    public function rules()
    {
        return [
            [['secondary'], 'integer'],
            [['imageFiles'], 'file', 'skipOnEmpty' => false, 'extensions' => 'png, jpg', 'maxFiles' => 4],
        ];
    }

    public function upload()
    {
        if ($this->validate()) {
            
            foreach ($this->imageFiles as $file) {
                $uploadDir = \Yii::$app->params['upload.dir'] . "/" . \Yii::$app->params['upload.dir.tempFolderName'];
                $filePath = $uploadDir . '/' . $file->baseName . '.' . $file->extension;
                
                // checking content type
                $fileValidator = new \yii\validators\FileValidator(['mimeTypes' => Yii::$app->params['mime.type']]);
                if (!$fileValidator->validate($file, $error)) {
                    throw new \components\exceptions\AppException("Invalid file type.");
                }
                
                if ($file->saveAs($filePath)) {
                    
                    // checking upload file content
                    if (!\components\Helper::checkUploadFileContent($filePath)) {
                        @unlink($filePath);
                        throw new \components\exceptions\AppException("Invalid File");
                    }

                    $folder = Yii::$app->params['existing_learner.s3.sec_photo'];
                    if (!$this->secondary) {
                        $folder = Yii::$app->params['existing_learner.s3.sr_sec_photo'];
                    }

                    $awsS3Obj = new \components\AmazonS3(['existingStudentBucket' => Yii::$app->params['existing_learner.bucket']]);
                    $s3Result = $awsS3Obj->uploadFile(Yii::$app->params['existing_learner.bucket'].'/'.$folder.'/'.$file->baseName . '.' . $file->extension, $filePath);
                    print "<pre>";
                    print_r($s3Result);die;

                    $filePath = \Yii::getAlias('@webroot') . \Yii::$app->params['upload.baseHttpPath.relative'] . '/' . \Yii::$app->params['upload.dir.tempFolderName'] . '/' . $file->name;
                }
            }
            return true;
        }
        else {
            return false;
        }
    }

}
