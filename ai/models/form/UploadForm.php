<?php

namespace result\models\form;

use Yii;

/**
 * Description of UploadForm
 *
 * @author Pawan Kumar
 */
class UploadForm extends \yii\base\Model
{

    /**
     * @var UploadedFile|Null file attribute
     */
    public $file;
    public $exam_mode;

    /**
     * @return array the validation rules.
     */
    public function rules()
    {
        return [
            [['exam_mode'], 'required'],
            [['file'], 'file', 'extensions' => 'pdf', 'maxSize' => 5242880, 'tooBig' => 'The file size is too big. its size cannot exceed 5 mb.'],
            [['subject_id', 'course_code'], 'integer'],
            [['subjects'], 'safe']
        ];
    }

    public function save()
    {

        $transaction = \Yii::$app->db->beginTransaction();
        try {

            $file = \yii\web\UploadedFile::getInstanceByName('file');

            $uploadDir = \Yii::$app->params['upload.dir'] . "/" . \Yii::$app->params['upload.dir.tempFolderName'];
            $fileName = time() . '_' . $file->name;
            $filePath = $uploadDir . '/' . $fileName;
            $extension = $file->extension;

            if ($file->saveAs($filePath)) {

                $options = [
                    'ProcessLocalFile' => true,
                    'RenameFile' => true,
                ];
                $filePath = \Yii::getAlias('@webroot') . \Yii::$app->params['upload.baseHttpPath.relative'] . '/' . \Yii::$app->params['upload.dir.tempFolderName'] . '/' . $fileName;

                $model = new \common\models\Media;
                $awsResponse = $model->processLocalFileAndCreateNewMedia($filePath, $options);

                $response = ['success' => 1, 'extension' => $extension, 'fileName' => $file->name, 'media' => $awsResponse];
            }

            $transaction->commit();
            return TRUE;
        }
        catch (\Exception $ex) {
            $transaction->rollBack();
            throw $ex;
        }
    }

}
