<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace backend\models;

use Yii;
use common\models\ExaminationPaper;

/**
 * Description of UploadForm
 *
 * @author Pawan
 */
class UploadForm extends \yii\base\Model
{

    /**
     * @var UploadedFile|Null file attribute
     */
    public $file;
    public $subject_id;
    public $subjects;
    public $course_code;
    public $hash_password;

    /**
     * @return array the validation rules.
     */
    public function rules()
    {
        return [
            [['course_code'], 'required'],
            [['file'], 'file', 'extensions' => 'pdf', 'maxSize' => 5242880, 'tooBig'=>'The file size is too big. its size cannot exceed 5 mb.'],
            [['subject_id', 'course_code'], 'integer'],
            [['subjects','hash_password'], 'safe']
        ];
    }

    public function save()
    {

        $transaction = \Yii::$app->db->beginTransaction();
        try {

            $courseModel = \common\models\Course::findByCode($this->course_code);
            if ($courseModel === NULL) {
                throw new \components\exceptions\AppException("Invalid course.");
            }

            $this->subjects = array_keys($this->file);
            foreach ($this->subjects as $subject) {
                $this->subject_id = $subject;
                $this->file = \yii\web\UploadedFile::getInstances($this, "file[$this->subject_id]");
                foreach ($this->file as $file) {

                    $uploadDir = \Yii::$app->params['upload.dir'] . "/" . \Yii::$app->params['upload.dir.paperFolderName'];
                    $fileName = time() . '_' . $file->name;
                    $filePath = $uploadDir . '/' . $fileName;
                    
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
                        
                        $params = [
                            'courseCode' => $this->course_code,
                            'date' => date('Y-m-d'),
                            'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
                        ];

                        $examinationPaperModel = \common\models\ExaminationPaper::findBySubjectId($this->subject_id, $params);
                        if ($examinationPaperModel !== NULL) {
                            $examinationPaperModel->delete();
                        }


                        $subjectModel = \common\models\Subject::findByCourseCode($courseModel['code'], ['code' => $this->subject_id]);
                        if ($subjectModel === NULL) {
                            throw new \components\exceptions\AppException("Invalid Subject.");
                        }

                        $password = !empty($this->hash_password[ $this->subject_id ]) ? $this->hash_password[ $this->subject_id ] : '';
                        

                        $model = new ExaminationPaper;
                        $model->isNewRecord = TRUE;
                        $model->course_code = $this->course_code;
                        $model->subject_code = $this->subject_id;
                        $model->date = date('Y-m-d');
                        $model->filename = $courseModel['name'] . '-' . $subjectModel['name'] . '-' . $subjectModel['code'] . '.pdf';
                        $model->filecontent = base64_encode(file_get_contents($filePath));
                        $model->hash_password = base64_encode($password);
                        $model->created_by = Yii::$app->user->id;
                        $model->save();

                        unlink($filePath);
                    }
                }
            }

            $transaction->commit();
            return TRUE;
        }
        catch (\Exception $ex) {
            $transaction->rollBack();
            throw $ex;
        }
    }

}
