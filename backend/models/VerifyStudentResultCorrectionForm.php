<?php
namespace backend\models;

use Yii;
use yii\base\Model;
use common\models\Student;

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
                'file', 'extensions' => ['png', 'jpg', 'jpeg', 'gif'], 'maxSize' => 1024 * 1024],
        ];
    }

    protected function getStudent()
    {
        if ($this->_student === null) {
            $this->_student = Student::findIdentity(Yii::$app->student->identity->id);
        }
        return $this->_student;
    }
    
    public function uploadFile() 
    {
       //$studentId = Yii::$app->student->identity->id;
       // $response = [];
        if (\Yii::$app->request->isPost) {
            $uploadDir = \Yii::$app->params['upload.dir.back'] . "/" . \Yii::$app->params['upload.dir.tempFolderName'];
            if (!empty($this->supporting_document)) {
                $extension = $this->supporting_document->extension;
                $fileName = time() . '_' . $this->supporting_document->baseName;
                $filePath = $uploadDir . '/' . $fileName . '.' . $extension;
                //saving the file to temporary folder
                if ($this->supporting_document->saveAs($filePath)) {
                   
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
    
     public function uploadSecondDocument() 
    {
       
        if (\Yii::$app->request->isPost) {
            $uploadDir = \Yii::$app->params['upload.dir'] . "/" . \Yii::$app->params['upload.dir.tempFolderName'];
            if (!empty($this->supporting_document_2)) {
                $extension = $this->supporting_document_2->extension;
                $fileName = time() . '_' . $this->supporting_document_2->baseName;
                $filePath = $uploadDir . '/' . $fileName . '.' . $extension;
                //saving the file to temporary folder
                if ($this->supporting_document_2->saveAs($filePath)) {
                    $result = \common\models\Media::saveOnS3($fileName . '.' . $extension, $extension);
                    if (!empty($result['media'])) {
                        $mediaId = $result['media']['orig'];
                        return $mediaId;
                    }
                } 
            }
        }
        return 0;
    }
    
    public function uploadThirdDocument() 
    {
        
        if (\Yii::$app->request->isPost) {
            $uploadDir = \Yii::$app->params['upload.dir'] . "/" . \Yii::$app->params['upload.dir.tempFolderName'];
            if (!empty($this->supporting_document_3)) {
                $extension = $this->supporting_document_3->extension;
                $fileName = time() . '_' . $this->supporting_document_3->baseName;
                $filePath = $uploadDir . '/' . $fileName . '.' . $extension;
                //saving the file to temporary folder
                if ($this->supporting_document_3->saveAs($filePath)) {
                    $result = \common\models\Media::saveOnS3($fileName . '.' . $extension, $extension);
                    if (!empty($result['media'])) {
                        $mediaId = $result['media']['orig'];
                        return $mediaId;
                    }
                } 
            }
        }
        return 0;
    }
    
    public function uploadFourthDocument() 
    {
        
        if (\Yii::$app->request->isPost) {
            $uploadDir = \Yii::$app->params['upload.dir'] . "/" . \Yii::$app->params['upload.dir.tempFolderName'];
            if (!empty($this->supporting_document_4)) {
                $extension = $this->supporting_document_4->extension;
                $fileName = time() . '_' . $this->supporting_document_4->baseName;
                $filePath = $uploadDir . '/' . $fileName . '.' . $extension;
                //saving the file to temporary folder
                if ($this->supporting_document_4->saveAs($filePath)) {
                    $result = \common\models\Media::saveOnS3($fileName . '.' . $extension, $extension);
                    if (!empty($result['media'])) {
                        $mediaId = $result['media']['orig'];
                        return $mediaId;
                    }
                } 
            }
        }
        return 0;
    } 
}
