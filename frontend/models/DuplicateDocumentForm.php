<?php
namespace frontend\models;

use Yii;
use yii\base\Model;
use common\models\Student;

/**
 * Duplicate Document form
 */
class DuplicateDocumentForm extends Model
{

    public $document_type;
    public $delivery_type;
    public $enrollment_no;
    public $supporting_document;
    public $address;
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
            [['document_type', 'delivery_type', 'enrollment_no','address'], 'required'],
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
