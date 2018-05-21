<?php

namespace frontend\modules\admin\models;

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
            [['file'], 'file', 'skipOnEmpty' => false, 'extensions' => 'csv', 'checkExtensionByMimeType' => false, 'maxSize'=>1024*1024*20],
        ];
    }
    
    public function upload()
    {
        $this->file = \yii\web\UploadedFile::getInstance($this, 'file');
        if ($this->validate()) {
            $time = time();

            $uploadPath = \Yii::$app->params['upload.dir'] . "/" . \Yii::$app->params['upload.dir.tempFolderName'] . $time . '.' . $this->file->extension;
            if ($this->file->saveAs($uploadPath)) {
                $this->file = $uploadPath;
                return TRUE;
            }
        }
        return FALSE;
    }

}
