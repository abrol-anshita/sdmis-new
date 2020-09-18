<?php

namespace frontend\models;

use Yii;
use yii\base\Model;
use common\models\StudentConsent;
use components\Helper;

/**
 * Description of OdeConsentForm
 *
 * @author Nitish
 */
class OdeConsentForm extends Model
{
    const IS_NTA_YES = 1;
    const IS_NTA_NO = 0;
    
    public $is_nta;
    public $enrollment;
    public $score_sheet;
    public $regional_centre_code;
    public $student_id;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['is_nta', 'regional_centre_code'], 'required'],
            ['enrollment', 'string'],
            ['enrollment', 'required', 'when' => function ($model) {
                    return $model->is_nta == self::IS_NTA_YES;
                }, 'whenClient' => "function (attribute, value) {
                return $('#odeconsentform-is_nta').val() == '1';
                }"
            ],
            ['student_id', 'integer'],
            ['score_sheet', 'file', 'extensions' => ['png', 'jpg', 'jpeg'], 'maxSize' => 1024 * 1024],
        ];
    }
    
    public function save()
    {
        $studentConsentModel = StudentConsent::findByStudentId($this->student_id, [
            'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
        ]);
        
        if(empty($studentConsentModel)){
            $studentConsentModel = new StudentConsent;
        }
        
        $studentConsentModel->student_id = $this->student_id;
        $studentConsentModel->nta_enrollment = $this->enrollment;
        $studentConsentModel->media_id = $this->upload($this->score_sheet);
        $studentConsentModel->save();
    }
    
    public function upload($doc)
    {
        $uploadDir = \Yii::$app->params['upload.dir'] . "/" . \Yii::$app->params['upload.dir.tempFolderName'];
        $extension = $doc->extension;
        $fileName = time() . '_' . $doc->baseName;
        $filePath = $uploadDir . '/' . $fileName . '.' . $extension;

        // checking content type
//        $fileValidator = new \yii\validators\FileValidator(['mimeTypes' => Yii::$app->params['mime.type']]);
//        if (!$fileValidator->validate($doc, $error)) {
//            throw new \components\exceptions\AppException("Invalid file type.");
//        }
        
        //saving the file to temporary folder
        if ($doc->saveAs($filePath)) {
            
            // checking upload file content
            if (!Helper::checkUploadFileContent($filePath)) {
                @unlink($filePath);
                throw new \components\exceptions\AppException("Invalid File");
            }
            
            $result = self::saveOnS3($fileName . '.' . $extension, $extension);
            if (!empty($result['media'])) {
                $mediaId = $result['media']['orig'];
                return $mediaId;
            }
            
            return false;
        }
        
        return false;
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
