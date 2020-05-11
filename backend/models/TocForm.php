<?php

namespace backend\models;
use Yii;
use yii\base\Model;
use yii\web\UploadedFile;
use yii\data\ActiveDataProvider;
use common\models\caching\ModelCache;
use common\models\StudentPreviousSubject;
use common\models\Student;

/**
 * Description of TocForm
 *
 * @author HP
 */
class TocForm extends Model
{
    public $file;
    public $enrollment_no;
    public $subject_code;
    public $status;
    public $comment;
    public $academic_year_code;
    public $stream_code;
    public $course_code;
    public $toc_status;
    public $is_toc = 1;
    
    public function rules()
    {
        return[
            [['file'], 'file', 'extensions' => ['csv', 'CSV']],
            [['enrollment_no', 'comment'], 'string'],
            [['subject_code', 'status', 'academic_year_code', 'stream_code', 'course_code', 'toc_status', 'is_toc'], 'integer'],
        ];
    }
    
    public function save()
    {
        $this->file = UploadedFile::getInstance($this, 'file');
            $uploadDir = \Yii::$app->params['upload.dir.back'] . "/" . \Yii::$app->params['upload.dir.tempFolderName'];
            $extension = $this->file->extension;
            $fileName = time() . '_' . $this->file->baseName;
            $filePath = $uploadDir . '/' . $fileName. '.' . $extension;
            if ($this->file->saveAs($filePath)) {
                $handle = fopen($filePath, "r");
                $i = 0;
                $successData = 0;
                $failedData = 0;
                $transaction = \Yii::$app->db->beginTransaction();

                try {
                    while (($tocEntry = fgetcsv($handle, 1000, ",")) !== false) 
                        {
                            if($i != 0 ){
                                $this->enrollment_no = $tocEntry[0];
                                $this->subject_code = $tocEntry[1];
                                $this->status = $tocEntry[2];
                                $this->comment = $tocEntry[3];

                                $studentModel = \common\models\Student::findByEnrollment($this->enrollment_no);
                                if(empty($studentModel)){
                                    $failedData++;
                                    continue;
                                }
                                $params = [
                                    'resultCount' => ModelCache::RETURN_ONE,
                                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                                    'subjectCode' => $this->subject_code,
                                ]; 

                                $studentPreviousSubject = StudentPreviousSubject::findByStudentId($studentModel['id'], $params);
                                if(!empty($studentPreviousSubject)){
                                    $studentPreviousSubject->transfer_of_credit_status = !empty($this->status)? $this->status : $studentPreviousSubject->transfer_of_credit_status;
                                    $studentPreviousSubject->modified_by = Yii::$app->user->id;
                                    $studentPreviousSubject->save(true, ['transfer_of_credit_status', 'modified_by']);
                                }else{
                                    $failedData++;
                                    continue;
                                }

                                $studentSubject = \common\models\StudentSubject::findByStudentId($studentModel['id'], $params);
                                if(!empty($studentSubject) && $this->status == StudentPreviousSubject::TOC_STATUS_REJECTED){
                                    $studentSubject->delete();
                                }elseif(!empty($studentSubject)){
                                    $studentSubject->transfer_of_credit_status = !empty($this->status)? $this->status : $studentPreviousSubject->transfer_of_credit_status;
                                    $studentSubject->modified_by = Yii::$app->user->id;
                                    $studentSubject->save();
                                }else{
                                    $failedData++;
                                    continue;
                                }   

                                $data = [
                                    'student_id' => $studentModel['id'],
                                    'message' => $this->comment,
                                    'type' => \common\models\Notification::TYPE_TOC_UPDATE,
                                    'user_created_by' => Yii::$app->user->id
                                ];

                                (new \common\models\Notification)->saveNotification($data);
                                $successData++;
                            }
                            $i++;
                        }
                        unlink($filePath);
                        $transaction->commit();
                    }
                    catch (\Exception $ex) {
                        $transaction->rollBack();
                        throw new \components\exceptions\AppException($ex->getMessage());
                    }    
                   
            }
        $info = [
            'success' => $successData,
            'failed' => $failedData
        ];
         return $info;   
    }
    
    public function getExportData($params){
        $query = Student::find()
                ->select(['id'])
                ->where('is_toc = :isToc',[':isToc' => $this->is_toc]);
        
        if(isset($params['academicYearCode'])){
            $query->andWhere('student.academic_year_code = :academicYearCode', ['academicYearCode' => $params['academic_year_code']]);
        }
        
        
        
        $model = $query->asArray()->all();
       
       return $model;
    }
    
}
