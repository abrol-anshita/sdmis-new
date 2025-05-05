<?php

namespace backend\models;
use Yii;
use yii\base\Model;
use yii\web\UploadedFile;
use yii\data\ActiveDataProvider;
use common\models\caching\ModelCache;
use common\models\StudentPreviousSubject;
use common\models\Student;
use common\models\ExamOnDemand;
use common\models\StudentSubject;

/**
 * Description of TocForm
 *
 * @author HP
 */
class TocForm extends Model
{
    public $file;
    public $enrollment_no;
    public $regional_code;
    public $subject_code;
    public $status;
    public $comment;
    public $academic_year_code;
    public $block_code;
    public $stream_code;
    public $course_code;
    public $toc_status;
    public $is_toc = StudentSubject::IS_TOC_YES;
    public $type;


    const TOC_APPROVED = StudentSubject::TOC_STATUS_APPROVED;
    const TOC_REJECTED = StudentSubject::TOC_STATUS_REJECTED;
    
    const TYPE_CSV = 1;
    const TYPE_TXT = 2;
    
    
    public function rules()
    {
        return[
            [['file'], 'file', 'extensions' => ['csv', 'CSV']],
            [['enrollment_no', 'comment'], 'string'],
            [['subject_code', 'status', 'academic_year_code', 'stream_code', 'course_code', 'toc_status', 'is_toc', 'regional_code'], 'integer'],
            [['toc_status', 'type'], 'required'],
        ];
    }
    
    public function save()
    {
        $this->file = UploadedFile::getInstance($this, 'file');
            $uploadDir = \Yii::$app->params['upload.dir.back'] . "/" . \Yii::$app->params['upload.dir.tempFolderName'];
            $extension = $this->file->extension;
            $fileName = time() . '_' . $this->file->baseName;
            $filePath = $uploadDir . '/' . $fileName. '.' . $extension;
            
            // checking content type
            $fileValidator = new \yii\validators\FileValidator(['mimeTypes' => Yii::$app->params['mime.type']]);
            if (!$fileValidator->validate($this->file, $error)) {
                throw new \components\exceptions\AppException("Invalid file type.");
            }
            
            if ($this->file->saveAs($filePath)) {
                
                // checking upload file content
                if (!\components\Helper::checkUploadFileContent($filePath)) {
                    @unlink($filePath);
                    throw new \components\exceptions\AppException("Invalid File");
                }
                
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
    
    
    
    public function getExportData($params)
    {
        $this->load($params);
        $query = StudentPreviousSubject::find()
                ->select([
                    'student.reference_no',
                    'student.enrollment_no',
                    'student.name',
                    'student.previous_board',
                    'student.previous_year_of_passing',
                    'student.previous_roll_number',
                    'student_previous_subject.student_id',
                    'student_previous_subject.subject_code',
                    'student_previous_subject.transfer_of_credit_thory_mark',
                    'student_previous_subject.transfer_of_credit_practical_mark',
                    'student_previous_subject.transfer_of_credit_status'
                ])->andwhere('student_previous_subject.transfer_of_credit_status = :tocStatus', [':tocStatus' => $this->toc_status]);
        $query->innerJoin('student', 'student.id = student_previous_subject.student_id');
        $query->orderBy(['student.reference_no' => SORT_ASC]);
        if(!empty($this->regional_code)){
            $query->andWhere('student.regional_code = :regionalCode',[':regionalCode' => $this->regional_code]);
        }
        if(!empty($this->academic_year_code)){
            $query->andWhere('student.academic_year_code = :academicYearCode', [':academicYearCode' => $this->academic_year_code]);
        }
        if(!empty($this->block_code)) {
            $query->andWhere('student.block_code = :blockCode', [':blockCode' => $this->block_code]);
        }
        if(!empty($this->enrollment_no)){
            $query->andWhere('student.enrollment_no = :enrollmentNummber', [':enrollmentNummber' => $this->enrollment_no]);
        }
        if(!empty($this->stream_code)) {
            $query->andWhere('student.stream_code = :streamCode', [':streamCode' => $this->stream_code]);
        }
        if(!empty($this->course_code)){
            $query->andWhere('student.course_code = :courseCode', [':courseCode' => $this->course_code]);
        }

        return $query->asArray()->all();
    }
    
    public static function getExportRawData($academicYearCode, $blockCode, $fromDate, $toDate, $regionalCode, $toDateConfirm, $fromDateConfirm)
    {
        $selectCols = ['student.name', 'student.enrollment_no', 'student.reference_no', 'previous_board',
                    'student.previous_roll_number','previous_year_of_passing', "board.name AS boardName", 
                    'board.code AS boardCode', 'regional.name AS regionalName', 'regional.code AS regionalCode',
                    'student_previous_subject.subject_code', 'student_previous_subject.subject_name', 'student_previous_subject.transfer_of_credit_thory_mark', 
                    'student_previous_subject.transfer_of_credit_practical_mark'];
        $query = Student::find()
                ->select($selectCols)
                ->innerJoin('regional', 'regional.code = student.regional_code')
                ->innerJoin('student_previous_subject', 'student_previous_subject.student_id = student.id')
                ->leftJoin('board', 'board.code = student.previous_board')
                ->where('student.application_status in (1,5)')
                ->andWhere('student.pay_status = 1')
                ->andWhere('student.is_active = 1')
                ->andWhere('student.is_deleted = 0 ')
                ->andWhere('student_previous_subject.is_transfer_of_credit = 1')
                ->andWhere('is_nepia = 0')
                ->andWhere('block_code = :blockCode',[':blockCode' => $blockCode])
                ->andWhere('academic_year_code = :AcademicYearCode', [':AcademicYearCode' => $academicYearCode]);
        
        if(!empty($regionalCode) && $regionalCode != 'NULL'){
            $query->andWhere('student.regional_code = :regionalCode', [':regionalCode' => $regionalCode]);
        }
        if(($blockCode > 3) && $toDate != 'NULL'){
            $subQuery = ExamOnDemand::find()->select(['student_id', 'min(confirm_date) as confirm_date'])
                    ->where('confirm_date <= :toDate', [':toDate' => $toDateConfirm])->groupBy(['student_id']);
            $query->innerJoin(['temp' => $subQuery], 'temp.student_id = student.id');
        }
        if(($blockCode > 3) && $fromDate != 'NULL'){
            array_push($selectCols, 'temp.confirm_date');
            $query->select($selectCols);
            $query->andWhere('temp.confirm_date >= :fromDate', [':fromDate' => $fromDateConfirm]);
        }
        // if(($blockCode = 1 OR $blockCode = 2 OR $blockCode = 3) && !empty($fromDate) && $fromDate != 'NULL' ){
        //     $query->andWhere('student.created_on >= UNIX_TIMESTAMP(:fromDate)', [':fromDate' => $fromDate]);
        // }
        if(($blockCode = 1 OR $blockCode = 2 OR $blockCode = 3) && !empty($toDate) && $toDate  != 'NULL'){
            $query->andWhere('student.created_on <= UNIX_TIMESTAMP(:toDate)', [':toDate' => $toDate]);
        }
        
        $command = $query->createCommand();
        $data = $command->queryAll();
        // echo $query->createCommand()->getRawSql(); die;
        return $data;
    }
    
}
