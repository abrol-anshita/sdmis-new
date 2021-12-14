<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace frontend\models;

use Yii;
use common\models\StudentSubject;
use common\models\Student;
use common\models\caching\ModelCache;

/**
 * Description of UploadForm
 *
 * @author Hp
 */
class UploadTmaForm extends \yii\base\Model
{

    public $tma_media_id;
    public $tma_papers;
    public $subject_code;
    public $studentId;
    public $status;
    

    /**
     * @return array the validation rules.
     */
    public function rules()
    {
        return [
            [['subject_code','studentId','tma_papers'], 'required'],
            [['tma_papers'], 'file', 'extensions' => 'pdf', 'maxSize' => 5242880, 'tooBig' => 'The file size is too big. its size cannot exceed 5 mb.'],
            [['tma_media_id'], 'integer'],
            
        ];
    }

    public function uploadTma() 
    {
        $studentId = Yii::$app->student->identity->id;
        $response = [];
        if (\Yii::$app->request->isPost) {
            $uploadDir = \Yii::$app->params['upload.dir'] . "/" . \Yii::$app->params['upload.dir.tempFolderName'];
            if (!empty($this->tma_papers)) {
                $extension = $this->tma_papers->extension;
                $fileName = time() . '_' . $this->tma_papers->baseName;
                $filePath = $uploadDir . '/' . $fileName . '.' . $extension;
                //saving the file to temporary folder
                if ($this->tma_papers->saveAs($filePath)) {
                    $result = \common\models\Media::saveOnS3($fileName . '.' . $extension, $extension);
                    if (!empty($result['media'])) {
                        $tmaMediaId = $result['media']['orig'];
                        return $tmaMediaId;
                    }
                } 
            }
        }
        return false;
    }
    

    protected function getStudent()
    {
        if ($this->_student === null) {
            $this->_student = Student::findIdentity(Yii::$app->student->identity->id);
        }
        return $this->_student;
    }

    public function save()
    {
        $transaction = \Yii::$app->db->beginTransaction();
        try{
            $tma_media_id = $this->uploadTma();
            if(empty($tma_media_id)){
                return false;
            }
            
            $studentSubjectModal = \common\models\StudentSubject::findByStudentId($this->studentId, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                'subjectCode' => $this->subject_code
            ]);
    
            if(empty($studentSubjectModal)){
                throw new \Exception('Opps! An error has occured. Tma not uploaded.');
            }

            $oldTmaMedia = $studentSubjectModal->tma_media_id;
            $studentSubjectModal->tma_media_id = $tma_media_id;
            if($studentSubjectModal->save(true,['tma_media_id'])){
                //echo 'asdfghjk';die;
                $loggingParams = [
                    'student_id' => $this->studentId,
                    'status' => $this->status,
                    'subject_code' => $this->subject_code,
                    //'role_id' => $this->roleId,
                    //'ip_address' => $this->ipaddress,
                    //'datetime' => date('Y-m-d H:i:s'),
                    //'useragent' => $this->useragent,
                    
                ];
                \common\models\StudentSubjectTmaLog::saveLog($loggingParams);
            }
           
            if(!empty($oldTmaMedia)){
                $media = \common\models\Media::findById($oldTmaMedia,[
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
                ]);
                $media->delete();
            }
            $transaction->commit();
            return true;
        } catch(\Exception $e){
            $transaction->rollBack();
            return false;
        }

    }

}
