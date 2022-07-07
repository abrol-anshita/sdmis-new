<?php
namespace frontend\models\eservices;

use Yii;
use yii\base\Model;
use common\models\Student;

/**
 * Correction form
 */
class ReUploadTmaForm extends Model
{

    public $correction_type;
    public $new_tma;
    public $subject_code;
    public $tma_medium_code;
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
            [['correction_type','subject_code','tma_medium_code'], 'required'],
            [['new_tma'],
                'file', 'extensions' => ['pdf'], 'maxSize' => 1024 * 1024],

        ];
    }

    protected function getStudent()
    {
        if ($this->_student === null) {
            $this->_student = Student::findIdentity(Yii::$app->student->identity->id);
        }
        return $this->_student;
    }
    
    
    
    public function uploadTma() 
    {
        $studentId = Yii::$app->student->identity->id;
        $response = [];
        if (\Yii::$app->request->isPost) {
            $uploadDir = \Yii::$app->params['upload.dir'] . "/" . \Yii::$app->params['upload.dir.tempFolderName'];
            if (!empty($this->new_tma)) {
                $extension = $this->new_tma->extension;
                $fileName = time() . '_' . $this->new_tma->baseName;
                $filePath = $uploadDir . '/' . $fileName . '.' . $extension;
                //saving the file to temporary folder
                if ($this->new_tma->saveAs($filePath)) {
                    $result = \common\models\Media::saveOnS3($fileName . '.' . $extension, $extension);
                    if (!empty($result['media'])) {
                        $tmaId = $result['media']['orig'];
                        return $tmaId;
                    }
                } 
            }
        }
        return 0;
    }
    
}
