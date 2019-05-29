<?php
namespace frontend\models\eservices;

use Yii;
use yii\base\Model;
use common\models\Student;

/**
 * Correction form
 */
class OtherDetailsChangeForm extends Model
{

    public $correction_type;
    public $previous_details;
    public $new_details;
    public $supporting_document;
    public $is_name_correction;
    public $previous_qualification_status;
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
            [['correction_type', 'new_details'], 'required'],
            ['new_details', 'validateCorrection'],
            [['supporting_document'],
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
            $this->addError('new_details', 'Previous Details and New Details cannot be same');
            return false;
        }
        
        return true;
    }
    
}
