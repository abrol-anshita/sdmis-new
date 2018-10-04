<?php
namespace common\models;

use Yii;
use yii\base\Model;
use common\models\Student;

/**
 * Password reset request form
 */
class StudentExamAttendanceForm extends Model
{
    public $enrollmentNo;
    public $attendance;


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['attendance', 'enrollmentNo'], 'required'],
            [['enrollmentNo'], 'integer'],
            ['enrollmentNo', 'exist',
                'targetClass' => '\common\models\Student',
                'targetAttribute' => ['enrollmentNo' => 'enrollment_no'],
                'filter' => ['is_active' => \common\models\caching\ModelCache::IS_ACTIVE_YES],
                'message' => 'There is no student with this Enrollment No.'
            ],
        ];
    }
}
