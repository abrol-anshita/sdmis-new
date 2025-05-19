<?php

namespace backend\models;

use Yii;
use common\models\Student;
use common\models\caching\ModelCache;
use common\models\StudentProfile;

/**
 * Description of StudentBooksForm
 *
 * @author Amit Handa
 */
class StudentBooksForm extends \yii\base\Model
{

    // user table attributes
    public $id;
    public $guid;
    public $dispatch_date;
    public $post_office;
    public $book_status;
    public $is_books_sent;
    public $tracking_no;
    public $csv_file;

    public $schedulerJobError;

    public function init()
    {
        parent::init();
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['is_books_sent'], 'integer'],
            [['dispatch_date', 'post_office', 'book_status', 'tracking_no'], 'required'],
        ];
    }

    public function save($data = [])
    {
        $guid = $this->guid;
        $id = (int) $this->id;

        $transaction = \Yii::$app->db->beginTransaction();
        try {

            if ($id > 0) {
                // $model = Student::find()
                //     ->where('id=:id', [':id' => $id])
                //     ->andWhere('guid=:guid', [':guid' => $guid])
                //     ->one();
                
                $profileModel = StudentProfile::find()
                    ->where('student_id=:id', [':id' => $id])
                    ->one();
            }


            $profileModel->attributes = $this->attributes;
            //echo '<pre>'; print_r($this->attributes);die;
            $profileModel->dispatch_date = date('Y-m-d', strtotime($profileModel->dispatch_date));

            if (!$profileModel->save()) {
                $this->addErrors($profileModel->getErrors());
                $transaction->rollBack();
                return false;
            }

            $transaction->commit();
            return true;
        } catch (\Exception $ex) {
            $transaction->rollBack();
            throw $ex;
        }

        return false;
    }

    public static function getStudentProfile($guid)
    {
        $model = new StudentBooksForm();

        $params = [];
        $params['resultFormat'] = ModelCache::RETURN_TYPE_OBJECT;
        $student = Student::findByGuid(['guid' => $guid]);
        $studentData = StudentProfile::findById($student['id'], $params);

        $model->id = $studentData->id;
        $model->guid = $studentData->guid;
        $model->dispatch_date = $studentData->dispatch_date;
        $model->post_office = $studentData->post_office;
        $model->book_status = $studentData->book_status;
        $model->is_books_sent = $studentData->is_books_sent;
        $model->tracking_no = $studentData->tracking_no;

        return $model;
    }

    public function processBookStatusScheduler($bookStatusData, $bookStatusApi)
    {
        if (!is_array($bookStatusData)) {
            $this->schedulerJobError = 'Not a valid data for book status';
            return false;
        }
        if (!isset($bookStatusData['reference_no']) || empty($bookStatusData['reference_no'])) {
            $this->schedulerJobError = 'Student reference no not provided';
            return false;
        }
        $studentModel = Student::findByKeys(['referenceNo' => $bookStatusData['reference_no'], 'resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
        // var_dump($studentModel);die('8888');
        if (!$studentModel) {
            $this->schedulerJobError = 'Not a valid student reference no: ' . $bookStatusData['reference_no'];
            return false;
        }
        
        $studentProfileModel = StudentProfile::findById($studentModel->id, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
        if (!$studentProfileModel) {
            $this->schedulerJobError = 'Not a valid student';
            return false;
        }

        if (!isset($bookStatusData['post_office']) || empty($bookStatusData['post_office'])) {
            $this->schedulerJobError = 'Student post office not provided';
            return false;
        }
        if (!isset($bookStatusData['tracking_no']) || empty($bookStatusData['tracking_no'])) {
            $this->schedulerJobError = 'Books tracking no not provided';
            return false;
        }

        $studentProfileModel->dispatch_date = $bookStatusData['dispatch_date'] ?? date('Y-m-d');
        $studentProfileModel->post_office = $bookStatusData['post_office'];
        $studentProfileModel->book_status = $bookStatusData['book_status'] ?? 1;
        $studentProfileModel->book_status = (string) $studentProfileModel->book_status;
        $studentProfileModel->is_books_sent = $bookStatusData['is_books_sent'] ?? 1;
        $studentProfileModel->tracking_no = $bookStatusData['tracking_no'];
        // print_r($studentModel);

        if (!$studentProfileModel->save()) {
            $this->addErrors($studentProfileModel->getErrors());
            return false;
        }
        return true;
    }
}
