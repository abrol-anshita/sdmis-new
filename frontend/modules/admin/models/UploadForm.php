<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace frontend\modules\admin\models;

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

    /**
     * @return array the validation rules.
     */
    public function rules()
    {
        return [
            [['course_code'], 'required'],
            [['file'], 'file', 'extensions' => 'pdf'],
            [['subject_id', 'course_code'], 'integer'],
            [['subjects'], 'safe']
        ];
    }

    public function save()
    {

        $transaction = \Yii::$app->db->beginTransaction();
        try {
            
            $this->subjects = array_keys($this->file);
            
            foreach ($this->subjects as $subject) {
                $this->subject_id = $subject;
                $this->file = \yii\web\UploadedFile::getInstances($this, "file[$this->subject_id]");
                foreach ($this->file as $file) {

                    $uploadDir = \Yii::$app->params['upload.dir'] . "/" . \Yii::$app->params['upload.dir.paperFolderName'];
                    $fileName = time() . '_' . $file->name;
                    $filePath = $uploadDir . '/' . $fileName;

                    //saving the file to temporary folder
                    if ($file->saveAs($filePath)) {

                        $params = [
                            'courseCode' => $this->course_code,
                            'date' => date('Y-m-d'),
                            'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
                        ];

                        $model = \common\models\ExaminationPaper::findBySubjectId($this->subject_id, $params);
                        if ($model !== NULL) {
                            $model->delete();
                        }

                        $model = new ExaminationPaper;
                        $model->isNewRecord = TRUE;
                        $model->course_code = $this->course_code;
                        $model->subject_code = $this->subject_id;
                        $model->date = date('Y-m-d');
                        $model->filename = $fileName;
                        $model->filecontent = base64_encode(file_get_contents($filePath));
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
