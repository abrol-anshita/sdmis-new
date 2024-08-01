<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace backend\models;

use Yii;
use common\models\Tma;

/**
 * Description of UploadForm
 *
 * @author Hp
 */
class UploadTmaForm extends \yii\base\Model
{

    
    public $file;
    //public $subjectId;
    public $subject_code;
    public $course_code;
    public $medium;
    //public $tmaPaperId;
    public $media_id;
    public $academic_year_code;
    public $mediun_code;
    public $tma_papers;
    public $tma;
    public $weightage_marks;

    /**
     * @return array the validation rules.
     */
    public function rules()
    {
        return [

            [['file'], 'file', 'extensions' => 'pdf', 'maxSize' => 5242880, 'tooBig' => 'The file size is too big. its size cannot exceed 5 mb.'],
            [['medium','subject_code','academic_year_code','mediun_code','course_code'], 'integer'],
            [['media_id'], 'integer'],
            [['weightage_marks'], 'number'],
            [['tma_papers',], 'safe']
        ];
    }

    public function save()
    {
        
        $transaction = \Yii::$app->db->beginTransaction();
         try {
            $this->tma_papers = array_keys($this->file);
            
            foreach ($this->tma_papers as $tma_paper) {
                 $this->subject_code = $tma_paper;

                if (is_array($this->file[$tma_paper])) {
                    $mediums = array_keys($this->file[$tma_paper]);
                    
                    foreach ($mediums as $medium) {
                        $this->tma = \yii\web\UploadedFile::getInstances($this, "file[$this->subject_code][$medium]");
                        
                        foreach ($this->tma as $file) {
                            $uploadDir = \Yii::$app->params['upload.dir.back'] . "/" . \Yii::$app->params['upload.dir.tempFolderName'];
                            $extension = $file->extension;
                            $fileName = time() . '_' . $file->baseName;
                            $filePath = $uploadDir . '/' . $fileName . '.' . $extension;
                            // checking content type
                            $fileValidator = new \yii\validators\FileValidator(['mimeTypes' => Yii::$app->params['mime.type']]);
                            if (!$fileValidator->validate($file, $error)) {
                                throw new \components\exceptions\AppException("Invalid file type.");
                            }
                            //saving the file to temporary folder
                            if ($file->saveAs($filePath)) {
                                // checking upload file content
                                if (!\components\Helper::checkUploadFileContent($filePath)) {
                                    @unlink($filePath);
                                    throw new \components\exceptions\AppException("Invalid File");
                                }

                                $result = \common\models\Media::saveOnS3($fileName . '.' . $extension, $extension);
                                if (!empty($result['media'])) {
                                    $media_id = $result['media']['orig'];
                                    // return $media_id;
                                }

                                $modelTma = Tma::findBySubjectCode($this->subject_code,[
                                    'academicYearCode' => $this->academic_year_code,
                                    'mediumCode' => $medium,
                                    'isActive' => \common\models\Tma::IS_ACTIVE_YES,
                                    //'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
                                    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
                                ]);
                                
                                
                                if(!empty($modelTma)){
                                    $tmaIds = \yii\helpers\ArrayHelper::getColumn($modelTma,'id');
                                    Tma::updateAll(['is_active' => \common\models\Tma::IS_ACTIVE_NO], 'id IN(' . implode(',', array_values($tmaIds)) . ')');
                                    
                                }

                                $model = new Tma;
                                $model->isNewRecord = TRUE;
                                
                                $model->medium_code = $medium;
                                $model->academic_year_code = $this->academic_year_code;
                                $model->subject_code = $this->subject_code;
                                $model->media_id = $media_id;
                                $model->weightage_marks = $this->weightage_marks[$this->subject_code];
                                $model->created_by = Yii::$app->user->id;

                                if (!$model->save()) {
                                    throw new \components\exceptions\AppException(\components\Helper::convertModelErrorsToString($model->errors));
                                }
                            }
                        }
                    }
                }
                else {
                    $this->tma = \yii\web\UploadedFile::getInstances($this, "file[$this->subject_code]");
                    foreach ($this->tma as $file) {
                        $uploadDir = \Yii::$app->params['upload.dir.back'] . "/" . \Yii::$app->params['upload.dir.tempFolderName'];
                            $extension = $file->extension;
                            $fileName = time() . '_' . $file->baseName;
                            $filePath = $uploadDir . '/' . $fileName . '.' . $extension;
                        // checking content type
                        $fileValidator = new \yii\validators\FileValidator(['mimeTypes' => Yii::$app->params['mime.type']]);
                        if (!$fileValidator->validate($file, $error)) {
                            throw new \components\exceptions\AppException("Invalid file type.");
                        }

                        //saving the file to temporary folder
                        if ($file->saveAs($filePath)) {

                            // checking upload file content
                            if (!\components\Helper::checkUploadFileContent($filePath)) {
                                @unlink($filePath);
                                throw new \components\exceptions\AppException("Invalid File");
                            }

                            $result = \common\models\Media::saveOnS3($fileName . '.' . $extension, $extension);
                            if (!empty($result['media'])) {
                                $media_id = $result['media']['orig'];
                                // return $media_id;
                            }

                            $modelTma = Tma::findBySubjectCode($this->subject_code,[
                                'academicYearCode' => $this->academic_year_code,
                                'isActive' => \common\models\Tma::IS_ACTIVE_YES,
                                // 'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
                                'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
                            ]);

                            if(!empty($modelTma)){
                                $tmaIds = \yii\helpers\ArrayHelper::getColumn($modelTma,'id');
                                Tma::updateAll(['is_active' => \common\models\Tma::IS_ACTIVE_NO], 'id IN(' . implode(',', array_values($tmaIds)) . ')');
                                
                            }

                            $model = new Tma;
                            $model->isNewRecord = TRUE;
                            
                            //$model->medium_code = $medium;
                            $model->academic_year_code = $this->academic_year_code;
                            $model->subject_code = $this->subject_code;
                            $model->media_id = $media_id;
                            $model->weightage_marks = $this->weightage_marks[$this->subject_code];
                            $model->created_by = Yii::$app->user->id;
                            if (!$model->save()) {
                                throw new \components\exceptions\AppException(\components\Helper::convertModelErrorsToString($model->errors));
                            }
                            
                        }
                    }
                }
            }
            $transaction->commit();
            return TRUE;
        }
        catch (\Exception $ex) {
            $transaction->rollBack();
            return false;
        }
    }
    

}
