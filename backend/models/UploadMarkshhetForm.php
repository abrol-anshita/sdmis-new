<?php

namespace backend\models;

use Yii;
use yii\base\Model;
use yii\web\UploadedFile;
use common\models\Media;
use common\models\Student;

/**
 * Description of UploadMarkshhetForm
 *
 * @author Nitish
 */
class UploadMarkshhetForm extends Model
{
    /**
     * @var UploadedFile|Null file attribute
     */
    public $file;
    public $student_id;
    /**
     * @return array the validation rules.
     */
    public function rules()
    {
        return [
            [['student_id'], 'integer'],
            [['file'], 'file', 'extensions' => ['png', 'jpg', 'jpeg', 'gif'], 'maxSize' => 1024 * 1024],
        ];
    }
    
    public function save()
    {
        $transaction = \Yii::$app->db->beginTransaction();
        try {
            $this->file = UploadedFile::getInstance($this, 'file');
            if(empty($this->file) || empty($this->student_id)){
                return false;
            }
            $uploadDir = \Yii::$app->params['upload.dir.back'] . "/" . \Yii::$app->params['upload.dir.tempFolderName'];
            $extension = $this->file->extension;
            $fileName = time() . '_' . $this->file->baseName;
            $filePath = $uploadDir . '/' . $fileName. '.' . $extension;
            if ($this->file->saveAs($filePath)) {
                $result = $this->saveOnS3($fileName . '.' . $extension, $extension);
                
                if (empty($result['media'])) {
                    throw new AppException('Something went wrong while uploading file');
                }
                $mediaId = $result['media']['orig'];
                \common\models\StudentDocument::SaveDocument($this->student_id, \common\models\StudentDocument::PREV_CERTIFICATE, $mediaId);
                $studentModel = Student::findById($this->student_id, [
                    'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
                ]);
                $studentModel->marksheet_received = Student::MARSHEET_RECEIVED_YES;
                $studentModel->save(true, ['marksheet_received']);
                $transaction->commit();
            }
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
        $model = new Media;
        $awsResponse = $model->processLocalFileAndCreateNewMedia($filePath, $options);
        
        return $response = ['success' => 1, 'extension' => $extension, 'fileName' => $fileName, 'media' => $awsResponse];
    }
    
}
