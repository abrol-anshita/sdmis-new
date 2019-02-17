<?php
namespace frontend\models\eservices;

use Yii;
use yii\base\Model;
use common\models\User;

/**
 * Change Subject form
 */
class DivyangForm extends Model
{
    public $name;
    public $father_name;
    public $mother_name;
    public $date_of_birth;
    public $gender;
    public $academic_qualification;
    public $relation;
    public $aadhar;
    public $photo;
    public $supporting_document;
    
    const GENDER_MALE = 1;
    const GENDER_FEMALE = 2;
    const GENDER_TRANSGENDER = 3;


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'father_name','mother_name','date_of_birth','gender','academic_qualification'], 'required'],
            [['photo'],
                'file', 'extensions' => ['png', 'jpg', 'jpeg', 'gif'], 'maxSize' => 1024 * 1024],
            [['aadhar'],
                'file', 'extensions' => ['png', 'jpg', 'jpeg', 'gif'], 'maxSize' => 1024 * 1024],
            [['supporting_document'],
                'file', 'extensions' => ['png', 'jpg', 'jpeg', 'gif'], 'maxSize' => 1024 * 1024],
            
        ];
    }
    
    public function uploadPhoto($model) 
    {
        $studentId = Yii::$app->student->identity->id;
        $response = [];
        if (\Yii::$app->request->isPost) {
            $uploadDir = \Yii::$app->params['upload.dir'] . "/" . \Yii::$app->params['upload.dir.tempFolderName'];
            if (!empty($model->photo)) {
                $extension = $model->photo->extension;
                $fileName = time() . '_' . $model->photo->baseName;
                $filePath = $uploadDir . '/' . $fileName . '.' . $extension;
                //saving the file to temporary folder
                if ($model->photo->saveAs($filePath)) {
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
    
    public function uploadAadhar($model) 
    {
        $studentId = Yii::$app->student->identity->id;
        $response = [];
        if (\Yii::$app->request->isPost) {
            $uploadDir = \Yii::$app->params['upload.dir'] . "/" . \Yii::$app->params['upload.dir.tempFolderName'];
            if (!empty($model->aadhar)) {
                $extension = $model->aadhar->extension;
                $fileName = time() . '_' . $model->aadhar->baseName;
                $filePath = $uploadDir . '/' . $fileName . '.' . $extension;
                //saving the file to temporary folder
                if ($model->aadhar->saveAs($filePath)) {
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
    
    public static function getGender() {
        return [
            self::GENDER_MALE => 'Male',
            self:: GENDER_FEMALE => 'Female',
            self::GENDER_TRANSGENDER => 'Transgender'
        ];
    }
    
    public static function getWriterQualification($courseCode){
        $temp = \common\models\ListType::getListTypeDropdown(\common\models\ListType::PREVIOUS_QUAL);
        if($courseCode == \common\models\Course::SECONDARY){
            unset($temp[\common\models\ListType::PREV_QUAL_X]);
            unset($temp[\common\models\ListType::PREV_QUAL_XI]);
            unset($temp[\common\models\ListType::PREV_QUAL_XII]);
            unset($temp[\common\models\ListType::PREV_QUAL_MORE_XII]);
        }
        if($courseCode == \common\models\Course::SENIOR_SECONDARY){
            unset($temp[\common\models\ListType::PREV_QUAL_XII]);
            unset($temp[\common\models\ListType::PREV_QUAL_MORE_XII]);
        }
        return $temp;
    }
    
    
    
}
