<?php
namespace frontend\models\eservices;

use Yii;
use yii\base\Model;
use common\models\Student;

/**
 * Duplicate Document form
 */
class DuplicateIdCardForm extends Model
{

    public $document_type;
    public $enrollment_no;
    public $supporting_document;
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
            [['document_type', 'enrollment_no'], 'required'],
            ['enrollment_no', 'string'],
            ['enrollment_no', 'exist',
                'targetClass' => '\common\models\Student',
                'filter' => ['is_active' => \common\models\caching\ModelCache::IS_ACTIVE_YES],
                'message' => 'There is no student with this Enrollment No.'
            ],
            [['supporting_document'],
                'file', 'extensions' => ['png', 'jpg', 'jpeg', 'gif'], 'maxSize' => 1024 * 1024],
        ];
    }

    /**document_type
     * Finds student by [[username number]]
     *
     * @return student|null
     */
    protected function getStudent()
    {
        if ($this->_student === null) {
            $this->_student = Student::findIdentity(Yii::$app->student->identity->id);
        }
        return $this->_student;
    }
}
