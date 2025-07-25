<?php

namespace frontend\modules\admin\models;

use Yii;
use common\models\Student;
use common\models\StudentProfile;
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
                //         ->where('id=:id', [':id' => $id])
                //         ->andWhere('guid=:guid', [':guid' => $guid])
                //         ->one();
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
        }
        catch (\Exception $ex) {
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

}
