<?php

namespace backend\models;

use Yii;
use yii\base\Model;

/**
 * Description of UploadAwardForm
 *
 * @author Nitish
 */
class UploadAwardForm extends Model
{
    /**
     * @var UploadedFile|Null file attribute
     */
    public $file;
    
    /**
     * @return array the validation rules.
     */
    public function rules()
    {
        return [
            [['file'], 'file', 'extensions' => ['dbf', 'DBF'], 'maxSize' => 10* 1024 * 1024, 'tooBig'=>'The file size is too big. its size cannot exceed 5 mb.'],
        ];
    }
    
    public function save()
    {

        $transaction = \Yii::$app->db->beginTransaction();
        try {
            $this->file = \yii\web\UploadedFile::getInstance($this, 'file');
            $uploadDir = \Yii::$app->params['upload.dir.back'] . "/" . \Yii::$app->params['upload.dir.tempFolderName'];
            $extension = $this->file->extension;
            $fileName = time() . '_' . $this->file->baseName;
            $filePath = $uploadDir . '/' . $fileName. '.' . $extension;
            if ($this->file->saveAs($filePath)) {
                $result = $this->saveOnS3($fileName . '.' . $extension, $extension);
                
                if (empty($result['media'])) {
                    throw new \components\exceptions\AppException('Something went wrong while uploading file');
                }
                $data = [
                    'media_id' => $result['media']['orig'],
                    'filename' => $result['fileName'],
//                    'created_by' => Yii::$app->user->identity->id,
//                    'modified_by' => Yii::$app->user->identity->id,
                ];
                $ondemandAwardMedia = new \common\models\OndemandAwardMedia;
                $ondemandAwardMedia->saveRecord($data);
            }
            $transaction->commit();
            return TRUE;
        }
        catch (\Exception $ex) {
            $transaction->rollBack();
            throw $ex;
        }
    }
    
    private function saveOnS3($fileName, $extension)
    {
        $options = [
            'ProcessLocalFile' => true,
            'RenameFile' => true
        ];
        $filePath = \Yii::getAlias('@webroot') . \Yii::$app->params['upload.baseHttpPath.relative'] . '/' . \Yii::$app->params['upload.dir.tempFolderName'] . '/' . $fileName;

        $model = new \common\models\Media;
        $awsResponse = $model->processLocalFileAndCreateNewMedia($filePath, $options);
        return $response = ['success' => 1, 'extension' => $extension, 'fileName' => $fileName, 'media' => $awsResponse];
    }
}
