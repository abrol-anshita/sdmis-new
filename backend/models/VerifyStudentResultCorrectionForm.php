<?php
namespace backend\models;

use Yii;
use yii\base\Model;
use common\models\Student;
use common\models\caching\ModelCache;
/**
 * VerifyResultCorrection Form
 */
class VerifyStudentResultCorrectionForm extends Model
{
    public $supporting_document;
    public $supporting_document_2;
    public $supporting_document_3;
    public $supporting_document_4;
    public $student_result_correction_id;
    public $comments;
    /**
     * @var \common\models\User
     */
    private $_student;
        
    public function rules()
    {
        return [
            [['student_result_correction_id','comments'], 'safe'],
            [['supporting_document','supporting_document_2','supporting_document_3','supporting_document_4'],
                'file', 'extensions' => ['pdf', 'png', 'jpg', 'jpeg', 'gif'], 'maxSize' => 10 * 1024 * 1024, 'tooBig'=>'The file size is too big. its size cannot exceed 5 mb.'],
        ];
    }

    protected function getStudent()
    {
        if ($this->_student === null) {
            $this->_student = Student::findIdentity(Yii::$app->student->identity->id);
        }
        return $this->_student;
    }
    
    public function uploadFile($var) 
    {
        if (\Yii::$app->request->isPost) {
            $uploadDir = \Yii::$app->params['upload.dir.back'] . "/" . \Yii::$app->params['upload.dir.tempFolderName'];
            if (!empty($var)) {
                $extension = $var->extension;
                $fileName = time() . '_' . $var->baseName;
                $filePath = $uploadDir . '/' . $fileName . '.' . $extension;
                //saving the file to temporary folder
                if ($var->saveAs($filePath)) {
                    $result = \common\models\Media::saveOnS3($fileName . '.' . $extension, $extension);
                     //print_r($result);exit;
                    if (!empty($result['media'])) {
                        $mediaId = $result['media']['orig'];
                        return $mediaId;
                    }
                } 
            }
        }
        return 0;
    }
        
    public function saveDocuments($resultCorrectionId, $docs, $category){
        $i = 1;
        foreach($docs as $doc)
        {
            $studentResultDocument = new \common\models\StudentResultCorrectionDocument;
            $studentResultDocument->student_result_correction_id = $resultCorrectionId;
            $studentResultDocument->media_id = $doc;
            $studentResultDocument->type = $i;
            $studentResultDocument->category = $category;
            $studentResultDocument->is_approved = \common\models\StudentResultCorrectionDocument::IS_APPROVED_YES;;
            $studentResultDocument->save();
            $i++;
        }
    }
    
    public function loadUploads($guid)
    {   
        $studentResultCorrection = \common\models\StudentResultCorrection::findByGuid($guid, [
                            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
        
        $studentDocument = \common\models\StudentResultCorrectionDocument::findByStudentResultCorrectionId($studentResultCorrection->id);
        if(!empty($studentDocument)){
            $docs = \yii\helpers\ArrayHelper::getColumn($studentDocument, 'type');
            if (in_array(\common\models\StudentResultCorrectionDocument::SUPPORTING_DOCUMENT, $docs))
            {
                $this->supporting_document = 1;
            }
            if (in_array(\common\models\StudentResultCorrectionDocument::SUPPORTING_DOCUMENT2, $docs))
            {
                $this->supporting_document_2 = 2;
            }
            if (in_array(\common\models\StudentResultCorrectionDocument::SUPPORTING_DOCUMENT3, $docs))
            {
                $this->supporting_document_3 = 3;
            }
            if (in_array(\common\models\StudentResultCorrectionDocument::SUPPORTING_DOCUMENT4, $docs))
            {
                $this->supporting_document_4 = 4;
            }
        }
        //echo "<pre>";print_r($docs);exit;
    }
   
}
