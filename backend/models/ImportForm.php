<?php

namespace backend\models;

use yii\base\Model;

/**
 * Description of ImportForm
 *
 * @author Ravi Sikarwar
 */
class ImportForm extends Model
{

    public $file;
    public $response;

    public function rules()
    {
        return [
            [['file'], 'file', 'skipOnEmpty' => false, 'extensions' => 'csv', 'checkExtensionByMimeType' => false, 'maxSize'=> 2048*2048*1],
        ];
    }
    
    public function upload()
    {
        $this->file = \yii\web\UploadedFile::getInstance($this, 'file');
        
        // checking content type
        $fileValidator = new \yii\validators\FileValidator(['mimeTypes' => Yii::$app->params['mime.type']]);
        if (!$fileValidator->validate($this->file, $error)) {
            throw new \components\exceptions\AppException("Invalid file type.");
        }
        
        if ($this->validate()) {
            $time = time();
            $uploadPath = \Yii::$app->params['upload.dir'] . "/" . \Yii::$app->params['upload.dir.tempFolderName'] . $time . '.' . $this->file->extension;
            if ($this->file->saveAs($uploadPath)) {
                
                // checking upload file content
                if (!\components\Helper::checkUploadFileContent($uploadPath)) {
                    @unlink($uploadPath);
                    throw new \components\exceptions\AppException("Invalid File");
                }
                
                $this->file = $uploadPath;
                return TRUE;
            }
        }
        return FALSE;
    }

}
