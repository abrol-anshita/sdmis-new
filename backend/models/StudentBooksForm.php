<?php

namespace backend\models;

use Yii;
use common\models\Student;
use common\models\caching\ModelCache;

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
            [['csv_file'], 'file', 'extensions' => ['csv'], 'maxSize' => 1024 * 1024],
        ];
    }

    public function save($data = [])
    {
        $guid = $this->guid;
        $id = (int) $this->id;

        $transaction = \Yii::$app->db->beginTransaction();
        try {

            if ($id > 0) {
                $model = Student::find()
                    ->where('id=:id', [':id' => $id])
                    ->andWhere('guid=:guid', [':guid' => $guid])
                    ->one();
            }

            $model->attributes = $this->attributes;
            //echo '<pre>'; print_r($this->attributes);die;
            $model->dispatch_date = date('Y-m-d', strtotime($model->dispatch_date));

            if (!$model->save()) {
                $this->addErrors($model->getErrors());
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

    public static function getStudent($guid)
    {
        $model = new StudentBooksForm();

        $params = [];
        $params['resultFormat'] = ModelCache::RETURN_TYPE_OBJECT;
        $studentData = Student::findByGuid($guid, $params);;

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

        if (!isset($bookStatusData['post_office']) || empty($bookStatusData['post_office'])) {
            $this->schedulerJobError = 'Student post office not provided';
            return false;
        }
        if (!isset($bookStatusData['tracking_no']) || empty($bookStatusData['tracking_no'])) {
            $this->schedulerJobError = 'Books tracking no not provided';
            return false;
        }

        $studentModel->dispatch_date = $bookStatusData['dispatch_date'] ?? date('Y-m-d');
        $studentModel->post_office = $bookStatusData['post_office'];
        $studentModel->book_status = $bookStatusData['book_status'] ?? 1;
        $studentModel->book_status = (string) $studentModel->book_status;
        $studentModel->is_books_sent = $bookStatusData['is_books_sent'] ?? 1;
        $studentModel->tracking_no = $bookStatusData['tracking_no'];
        // print_r($studentModel);

        if (!$studentModel->save()) {
            $this->addErrors($studentModel->getErrors());
            return false;
        }
        return true;
    }
}
