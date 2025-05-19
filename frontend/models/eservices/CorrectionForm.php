<?php
namespace frontend\models\eservices;

use Yii;
use yii\base\Model;
use common\models\Student;

/**
 * Correction form
 */
class CorrectionForm extends Model
{

    public $correction_type;
    public $previous_details;
    public $new_details;
    public $supporting_document;
    public $supporting_document_2;
    public $supporting_document_3;
    public $is_name_correction;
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
            [['correction_type', 'previous_details', 'new_details'], 'required'],
            [['supporting_document', 'supporting_document_2','supporting_document_3'],
                'file', 'extensions' => ['png', 'jpg', 'jpeg', 'gif'], 'maxSize' => 1024 * 1024],
            ['new_details', 'validateCorrection'],
            ['new_details', 'match', 'pattern' => '/^[^-\s][a-zA-Z_\s-]+$/', 'message' => 'Not a Valid Name'],
//            [['mobile_no'], 'required'],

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
    
    public function uploadPhotoIdentity() 
    {
        $studentId = Yii::$app->student->identity->id;
        $response = [];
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
    
    public function uploadNewspaper() 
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
        $name = strtoupper(Yii::$app->student->identity->name);
        $fname = strtoupper(Yii::$app->student->identity->father_name);
        $mname = strtoupper(Yii::$app->student->identity->mother_name);
        // NOTE: guardian name value is shifted to student_profile table
        // seems $gname is not used anywhere, so commenting it out
        // $gname = strtoupper(Yii::$app->student->identity->guardian_name); 
        
        $newName = explode(" ", trim($this->new_details));
        $prevName = explode(" ", trim($this->previous_details));
        
        $correction_types = array(\common\models\Eservice::NAME_CORRECTION,  \common\models\Eservice::GUARDIAN_NAME_CORRECTION);
        if((count($newName) != count($prevName))  && in_array($this->correction_type, $correction_types)){
            $this->addError('new_details', 'This is not a correction, but Change Request');
            return false;
        }
        
        if(in_array($this->correction_type, $correction_types)){
            for($i= 0; $i < count($newName) ; $i++){
                if(soundex($newName[$i]) != soundex($prevName[$i])){
                    $this->addError('new_details', 'This is not a correction, but Change Request');
                    return false; 
                }
            }
        }
//        if(soundex($this->new_details) != soundex($this->previous_details)  && in_array($this->correction_type, $correction_types)){
//            $this->addError('new_details', 'This is not a correction, but Change Request');
//            return false;
//        }
        
        if(strtoupper($this->previous_details) == strtoupper($this->new_details)){
            $this->addError('new_details', 'Previous Name and New name cannot be same');
            return false;
        }
        
        if(strtoupper($this->new_details) == strtoupper($fname) 
            && in_array($this->correction_type, [\common\models\Eservice::NAME_CORRECTION, \common\models\Eservice::NAME_CHANGE])){
            $this->addError('new_details', 'Name and father name cannot be same');
            return false;
        }
        
        return true;
    }
    
     public function validateName() {
        $name = Yii::$app->student->identity->name;
        $fname = Yii::$app->student->identity->father_name;
        $mname = Yii::$app->student->identity->mother_name;
        if(strtoupper($this->previous_details) != strtoupper($name) 
            && in_array($this->correction_type, [\common\models\Eservice::NAME_CORRECTION, \common\models\Eservice::NAME_CHANGE])){
            $this->addError('previous_details', 'Not associated with logged in student');
            return false;
        }
        if(strtoupper($this->previous_details) != strtoupper($fname) 
            && in_array($this->correction_type, [\common\models\Eservice::FATHER_NAME_CORRECTION, \common\models\Eservice::FATHER_NAME_CHANGE])){
            $this->addError('previous_details', 'Not associated with logged in student');
            return false;
        }
        if(strtoupper($this->previous_details) != strtoupper($mname) 
            && in_array($this->correction_type, [\common\models\Eservice::MOTHER_NAME_CORRECTION, \common\models\Eservice::MOTHER_NAME_CHANGE])){
            $this->addError('previous_details', 'Not associated with logged in student');
            return false;
        }
        return true;
    }
    
}
