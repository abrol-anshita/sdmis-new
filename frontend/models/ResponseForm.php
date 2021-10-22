<?php
namespace frontend\models;

use Yii;
use yii\base\Model;
use common\models\Student;

/**
 * Duplicate Document form
 */
class ResponseForm extends Model
{
    public $is_books_received;
    public $books_received_response_date;
    
    public $_student;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['is_books_received'], 'required'],
            [['books_received_response_date'],'safe']
            
        ];
    }

    public function getStudent()
    {
        if ($this->_student === null) {
            $this->_student = Student::findIdentity(Yii::$app->student->identity->id);
        }
        return $this->_student;
    }

    public function save()
    {
        $student = $this->_student;
        if(!empty($student)){
            $student->is_books_received = $this->is_books_received;
            $student->books_received_response_date = date("y-m-d",strtotime($this->books_received_response_date));
            return $student->save();
        }
       
        return false;
    }
}
