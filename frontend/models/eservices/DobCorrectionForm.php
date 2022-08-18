<?php
namespace frontend\models\eservices;

use Yii;
use yii\base\Model;
use common\models\Student;

/**
 * Correction form
 */
class DobCorrectionForm extends Model
{

    public $correction_type;
    public $previous_details;
    public $new_details;
    public $supporting_document;
    public $supporting_document_2;
    public $is_name_correction;
    public $start_date;
    public $end_date;
    public $mobile_no;
    public $email;
    public $otp_verified;
    /**
     * @var \common\models\User
     */
    private $_student;


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['correction_type', 'previous_details', 'new_details', 'start_date', 'end_date', 'otp_verified'], 'required'],
            [['supporting_document','supporting_document_2'],
                'file', 'extensions' => ['png', 'jpg', 'jpeg', 'gif'], 'maxSize' => 1024 * 1024],
            ['new_details', 'validateCorrection'], 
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
        $studentId = Yii::$app->student->identity->id;
        $response = [];
        if (\Yii::$app->request->isPost) {
            $uploadDir = \Yii::$app->params['upload.dir'] . "/" . \Yii::$app->params['upload.dir.tempFolderName'];
            if (!empty($this->supporting_document)) {
                $extension = $this->supporting_document->extension;
                $fileName = time() . '_' . $this->supporting_document->baseName;
                $filePath = $uploadDir . '/' . $fileName . '.' . $extension;
                //saving the file to temporary folder
                if ($this->supporting_document->saveAs($filePath)) {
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
    
     public function uploadSecondDocument() 
    {
        $studentId = Yii::$app->student->identity->id;
        $response = [];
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
    
    
     public function validateCorrection() {
        if($this->previous_details == $this->new_details){
            $this->addError('new_details', 'Previous DOB and New DOB cannot be same');
            return false;
        }
        
//        if(strtotime($this->new_details) < strtotime($this->start_date)){
//            $this->addError('new_details', 'Year or Month cannot be changed in Correction');
//            return false;
//        }
        
        if(strtotime($this->new_details) > strtotime($this->end_date)){
            $this->addError('new_details', 'Correction or Change not valid');
            return false;
        }
        
        $blockCode = Yii::$app->student->identity->block_code;
        $academicYearCode = Yii::$app->student->identity->academic_year_code;
        $courseCode = Yii::$app->student->identity->course_code;
        $dobDate = \common\models\StudentEservice::getMinDOBForBlock($blockCode, $academicYearCode, $courseCode);
        if(strtotime($this->new_details) > strtotime($dobDate)){
            $this->addError('new_details', 'Date of Birth should meet the age criteria');
            return false;
        }
        
        return true;
    }
    
}
