<?php
namespace frontend\models\eservices;

use Yii;
use yii\base\Model;
use common\models\Student;

/**
 * Correction form
 */
class OtherDetailsForm extends Model
{

    public $correction_type;
    public $previous_details;
    public $new_details;
    /**
     * @var \common\models\User
     */
    private $_student;


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['correction_type', 'new_details'], 'required'],

        ];
    }

    protected function getStudent()
    {
        if ($this->_student === null) {
            $this->_student = Student::findIdentity(Yii::$app->student->identity->id);
        }
        return $this->_student;
    }
    
}
