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
    public $mediumCode;
    public $academicYearCode;
    public $blockCode;

    // public $is_tma_draft;

    // const SCENARIO_DRAFT_SUBMIT = 'draft-submit';

    /**
     * @return array the validation rules.
     */
    public function rules()
    {
        return [
            [['subject_code','studentId','academicYearCode', 'blockCode','tma_papers'], 'required'],
            // [['tma_papers'],'required','on' => self::SCENARIO_DRAFT_SUBMIT],
            [['tma_papers'], 'file', 'extensions' => 'pdf', 'maxSize' => 5242880, 'tooBig' => 'The file size is too big. its size cannot exceed 5 mb.'],
            [['tma_media_id','mediumCode'], 'integer'],
            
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
            
            $subjectModelParams =[
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                'subjectCode' => $this->subject_code
            ]; 

            $studentSubjectModal = \common\models\StudentSubject::findByStudentId($this->studentId, $subjectModelParams);
    
            if(empty($studentSubjectModal)){
                throw new \Exception('Opps! An error has occured. Tma not uploaded.');
            }

            $oldTmaMedia = $studentSubjectModal->tma_media_id;
            $oldTmaReceived = $studentSubjectModal->tma_received;
            $tmaUploadedDate = $studentSubjectModal->tma_upload_date;
            $studentSubjectModal->tma_media_id = $tma_media_id;

            $studentSubjectModal->tma_medium_code  = !empty($this->mediumCode) ? $this->mediumCode : "" ;

            //If student upload TMA first time then tma_upload_date will change otherwise remain same
            if(in_array($studentSubjectModal->tma_received, [StudentSubject::TMA_UPLOADED_ONLINE_WITH_LATE_FEE, StudentSubject::TMA_UPLOADED_ONLINE])){
                $studentSubjectModal->tma_upload_date = $tmaUploadedDate;
            }else{
                $studentSubjectModal->tma_upload_date = date('Y-m-d');
            }

            //When student Re-upload TMA then tma_reupload_date will change otherwise null
            if(in_array($studentSubjectModal->tma_received, [StudentSubject::TMA_UPLOADED_ONLINE_WITH_LATE_FEE, StudentSubject::TMA_UPLOADED_ONLINE, StudentSubject::WRONG_TMA_UPLOADED])){
                $studentSubjectModal->tma_reupload_date = date('Y-m-d');
            }else{
                $studentSubjectModal->tma_reupload_date = NULL;
            }

            if($oldTmaReceived == StudentSubject::TMA_FEE_RECEIVED){
                $studentSubjectModal->tma_received = StudentSubject::TMA_UPLOADED_ONLINE_WITH_LATE_FEE; 
            }else{ 
                $studentSubjectModal->tma_received = StudentSubject::TMA_UPLOADED_ONLINE; 
            }

            if($studentSubjectModal->save(true,['tma_media_id', 'tma_received','tma_medium_code', 'tma_upload_date', 'tma_reupload_date'])){
                $loggingParams = [
                    'student_id' => $this->studentId,
                    'status' => $this->status,
                    'subject_code' => $this->subject_code,
                    'media_id' => $studentSubjectModal->tma_media_id,
                    'academic_year_code' => $this->academicYearCode,
                    'block_code' => $this->blockCode
                    
                ];
                (new \common\models\StudentSubjectTmaLog)->saveLog($loggingParams);
            }else
            {
                throw new \Exception('Opps! An error has occured. Tma not uploaded.');
                //print_r($studentSubjectModal->errors);exit;
            }
           
            $transaction->commit();
            return true;
        } catch(\Exception $e){
            $transaction->rollBack();
            return false;
        }

    }

    //Process To save TMA as Draft
    // public function saveDraft()
    // {
    //     $transaction = \Yii::$app->db->beginTransaction();
    //     try{
    //         $this->tma_media_id = $this->uploadTma();
    //         if(empty($this->tma_media_id)){
    //             return false;
    //         }

    //         $subjectModelParams =[
    //             'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
    //             'subjectCode' => $this->subject_code
    //         ]; 

    //         $studentSubjectModal = \common\models\StudentSubject::findByStudentId($this->studentId, $subjectModelParams);
    
    //         if(empty($studentSubjectModal)){
    //             throw new \Exception('Opps! An error has occured. Tma not uploaded.');
    //         }
          
    //         $studentSubjectModal->tma_media_id = $this->tma_media_id;
    //         $this->is_tma_draft = \common\models\StudentSubject::IS_TMA_DRAFT_YES;
    //         $studentSubjectModal->is_tma_draft = $this->is_tma_draft;

    //         if(!$studentSubjectModal->save(true,['tma_media_id','is_tma_draft'])){
    //             print_r($studentSubjectModal->errors);exit;
    //         }
           
    //         $transaction->commit();
    //         return true;
    //     } catch(\Exception $e){
    //         $transaction->rollBack();
    //         return false;
    //     }
    // }

    // //Load TMA draft data to preview tma
    // public function loadData()
    // {
    //     $subjectModelParams =[
    //         'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
    //         'subjectCode' => $this->subject_code
    //     ]; 

    //     $studentSubjectModal = \common\models\StudentSubject::findByStudentId($this->studentId, $subjectModelParams);

    //     if(empty($studentSubjectModal)){
    //         throw new \Exception('Opps! An error has occured. Tma not uploaded.');
    //     }

    //     $this->is_tma_draft = $studentSubjectModal->is_tma_draft;
    //     $this->tma_media_id = $studentSubjectModal->tma_media_id;
    // }

}
