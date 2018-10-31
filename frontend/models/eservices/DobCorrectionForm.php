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
    public $is_name_correction;
    public $start_date;
    public $end_date;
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
            [['correction_type', 'previous_details', 'new_details', 'start_date', 'end_date'], 'required'],
            [['supporting_document'],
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
    
    
     public function validateCorrection() {
        if($this->previous_details == $this->new_details){
            $this->addError('new_details', 'Previous DOB and New DOB cannot be same');
            return false;
        }
        
        if(strtotime($this->new_details) < strtotime($this->start_date)){
            $this->addError('new_details', 'Year or Month cannot be changed in Correction');
            return false;
        }
        
        if(strtotime($this->new_details) > strtotime($this->end_date)){
            $this->addError('new_details', 'Year or Month cannot be changed in Correction');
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
