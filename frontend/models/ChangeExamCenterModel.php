<?php

namespace frontend\models;

use Yii;
use common\models\StudentEservice;
use common\models\Eservice;

/**
 * Description of ChangeExamCenterModel
 *
 * @author Nitish
 */
class ChangeExamCenterModel extends \yii\base\Model
{
    public $regional_center_code;
    public $examCenterData = [];
    public $current_exam_center_id;
    public $exam_center_id;
    public $student_id;
    public $updatedRecords;
    public $mobile_no;
    public $mobile_verified;
    public $supporting_document;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['exam_center_id', 'supporting_document', 'regional_center_code'], 'required'],
            [['exam_center_id', 'current_exam_center_id', 'student_id', 'mobile_no', 'mobile_verified'], 'integer'],
            [['supporting_document'], 'file', 'extensions' => ['pdf'], 'maxSize' => 1024 * 1024],
        ];
    }

    public function save($params = [])
    {
        try {
            $transaction = Yii::$app->db->beginTransaction();

            if(empty($this->updatedRecords)){
                throw new \components\exceptions\AppException('Oops!! something went wrong while saving the exam center data');
            }
            foreach ($this->updatedRecords as $id) {
                $publicExamCenterChangeModel = \common\models\PublicExamCentreChange::find()->where(['id' => $id])->one();
                $publicExamCenterChangeModel->requested_no_student = $publicExamCenterChangeModel->requested_no_student + 1;
                $publicExamCenterChangeModel->save(true, ['requested_no_student']);
            }
            
            $model = new StudentEservice();
            $model->eservice_id = Eservice::CHANGE_EXAM_CENTER;
            $model->student_id = $this->student_id;
            $model->updated_details = $this->exam_center_id;
            $model->previous_details = $this->current_exam_center_id;
            $model->media_id = $params['mediaId'];
            $model->previous_media_id = NULL;
            $model->comments = NULL;
            $model->document = NULL;
            $model->delivery_mode = NULL;
            $model->student_fees_id = NULL;
            $model->document = NULL;
            $model->created_by = $this->student_id;
            $model->modified_by = $this->student_id;
            $model->status = StudentEservice::IS_NOT_PROCESS;
            if ($model->save()) {
                $studentEserviceId = $model->id;
                StudentEservice::generateRequestId($model->eservice_id, $studentEserviceId);
            }
            $transaction->commit();
        }
        catch (\Exception $ex) {
            $transaction->rollBack();
            throw new \components\exceptions\AppException($ex->getMessage());
        }
        return true;
    }

    public function validateData()
    {
        // Count total no of students applied in the selected exam center.
        $studentEserviceCount = StudentEservice::findByExamCenterId($this->exam_center_id, [
                    'eserviceId' => Eservice::CHANGE_EXAM_CENTER,
                    'requestStatus' => StudentEservice::IS_NOT_PROCESS,
                    'countOnly' => true
        ]);

        // Create center list array
        $centerList = [];
        if (!empty($this->examCenterData) && !empty($this->examCenterData['listOfExamCenters'])) {
            foreach ($this->examCenterData['listOfExamCenters'] as $key => $center) {
                $centerList[$center['id']] = $center;
            }
        }
        if (empty($centerList)) {
            return [
                'status' => false,
                'message' => 'No exam centers found.'
            ];
        }

        // Get the selected exam center for processing.
        $selectedCenter = $centerList[$this->exam_center_id];
        if (empty($selectedCenter)) {
            return [
                'status' => false,
                'message' => 'Please select one exam center.'
            ];
        }

        // Check if there are vacancies available in the exam center based on the no of seats.
        if (($selectedCenter['totalAllocation'] + $studentEserviceCount) >= $selectedCenter['capacity']) {
            return [
                'status' => false,
                'message' => "All vacant seats are filled in {$selectedCenter['name']}."
            ];
        }

        $mediumCode = NULL;
        if (substr($this->examCenterData['code'], 0, 1) == '5' || substr($this->examCenterData['code'], 0, 1) == '6') {
            $mediumCode = substr($this->examCenterData['code'], 1, 2);
        }

        //Check if all subjects exist in qp details of the exam center.
        $studentSubjects = $this->examCenterData['subjects'];
        $examCenterSubjects = \yii\helpers\ArrayHelper::getColumn($selectedCenter['qpDetails'], 'subject_code');

        if (!empty(array_diff($studentSubjects, $examCenterSubjects))) {
            return [
                'status' => false,
                'message' => "You are not eligilbe to select {$selectedCenter['name']} as this exam center won't be conductiong all your examinations subjects."
            ];
        }

        // Add QP details in temp table for QP and answer book check.
        $publicExamCenterChange = new \common\models\PublicExamCentreChange();
        $publicExamCenterChange->saveOrUpdate($selectedCenter['qpDetails']);

        //Check subject wise QP.
        $qpAvailable = true;
        $updateArray = [];
        foreach ($studentSubjects as $subjectCode) {
            $publicExamCenterChangeAQ = \common\models\PublicExamCentreChange::find()->where([
                'exam_year' => Yii::$app->params['public.exam.year'],
                'exam_block_code' => Yii::$app->params['public.exam.block'],
                'exam_centre_id' => $this->exam_center_id,
                'subject_code' => $subjectCode,
            ]);
            if (!empty($mediumCode)) {
                $publicExamCenterChangeAQ->andWhere(['medium_code' => $mediumCode]);
            }
            $changeData = $publicExamCenterChangeAQ->one();
            if (empty($changeData)) {
                $qpAvailable = false;
                break;
            }
            $qp = ceil(($changeData->updated_no_of_students * 1.1) / 15) * 15;
            if (($changeData->updated_no_of_students + $changeData->requested_no_student + 10) > $qp) {
                $qpAvailable = false;
                break;
            }
            $updateArray[] = $changeData->id;
        }


        //Chack course wise AB
        $abAvailable = true;
        $publicExamCenterChangeAQ = \common\models\PublicExamCentreChange::find()->select([
            new \yii\db\Expression('SUM(updated_no_of_students) updated_no_of_students'),
            new \yii\db\Expression('SUM(requested_no_student) requested_no_student'),
                ])->where([
            'exam_year' => Yii::$app->params['public.exam.year'],
            'exam_block_code' => Yii::$app->params['public.exam.block'],
            'exam_centre_id' => $this->exam_center_id,
            'course_code' => $this->examCenterData['course'],
        ])->groupBy(['course_code']);
        
        $changeDataAB = $publicExamCenterChangeAQ->one();
        
        if(empty($changeDataAB)){
            $abAvailable = false;
        }
        
        $ab = ceil(($changeDataAB->updated_no_of_students * 1.1) / 200) * 200;
        
        if(($changeDataAB->updated_no_of_students + $changeDataAB->requested_no_student + 10) > $ab){
            $abAvailable = false;
        }
        
        if($abAvailable == false || $qpAvailable == false){
            return [
                'status' => false,
                'message' => "You are not eligilbe to select {$selectedCenter['name']} as the exam center is already full."
            ];
        }
        
        $this->updatedRecords = $updateArray;
        return [
            'status' => true,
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
    
    public static function getCenterData($enrollmentNo, $params = [])
    {
        $hallTicketModel = new \frontend\models\HallTicketForm();
        $hallTicketModel->roll_number = $enrollmentNo;
        if(!empty($params['regionalCenterCode'])){
            $hallTicketModel->regional_center_code = $params['regionalCenterCode'];
        }
        $centerData = $hallTicketModel->getCenterData();
        return $centerData;
    }

}
