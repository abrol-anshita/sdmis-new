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
            [['file'], 'file', 'extensions' => 'dbf, DBF', 'maxSize' => 5242880, 'tooBig'=>'The file size is too big. its size cannot exceed 5 mb.'],
        ];
    }
    
    public function save()
    {

        $transaction = \Yii::$app->db->beginTransaction();
        try {
            foreach ($this->subjects as $subject) {
                $this->subject_id = $subject;
                $this->file = \yii\web\UploadedFile::getInstances($this, "file");
                $uploadDir = \Yii::$app->params['upload.dir'] . "/" . \Yii::$app->params['upload.dir.paperFolderName'];
                $fileName = time() . '_' . $file->name;
                $filePath = $uploadDir . '/' . $fileName;
                if ($file->saveAs($filePath)) {
                    $result = $this->saveOnS3($fileName . '.' . $extension, $extension);
                    if (!empty($result['media'])) {
                        $mediaId = $result['media']['orig'];
                        $val = \common\models\StudentDocument::SaveDocument($studentId, \common\models\StudentDocument::CATEGORY_CERTIFICATE, $mediaId);
                        if ($val) {
                            $response[] = ['Saved category certificate file.'];
                        }
                    }
                }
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
