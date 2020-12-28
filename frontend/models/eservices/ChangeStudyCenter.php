<?php
namespace frontend\models\eservices;

use Yii;
use yii\base\Model;
use common\models\User;

/**
 * Locate Study Center form
 */
class ChangeStudyCenter extends Model
{
    public $study_center_country;
    public $study_center_state;
    public $study_center_district;
    public $study_center_id;
    public $correction_type;
    public $mobile_no;
    public $email;
    public $otp_verified;
    public $supporting_document;


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['study_center_country', 'study_center_state', 'study_center_district', 'study_center_id', 'correction_type'], 'integer'],
            //[['otp_verified'], 'required'],
            [['supporting_document'],
                'file', 'extensions' => ['png', 'jpg', 'jpeg', 'gif'], 'maxSize' => 1024 * 1024]
            
        ];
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
    
}
