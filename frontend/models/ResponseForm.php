<?php
namespace frontend\models;

use Yii;
use yii\base\Model;
use common\models\Student;
use common\models\StudentProfile;

/**
 * Duplicate Document form
 */
class ResponseForm extends Model
{
    public $is_books_received;
    public $books_received_response_date;
    
    public $_studentProfile;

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

    public function getStudentProfile()
    {
        if ($this->_studentProfile === null) {
            $this->_studentProfile = StudentProfile::findOne(['student_id' => Yii::$app->student->identity->id]);
        }
        return $this->_studentProfile;
    }

    public function save()
    {
        $studentProfile = $this->_studentProfile;
        if(!empty($studentProfile)){
            $studentProfile->is_books_received = $this->is_books_received;
            $studentProfile->books_received_response_date = date("y-m-d",strtotime($this->books_received_response_date));
            return $studentProfile->save();
        }
       
        return false;
    }
}
