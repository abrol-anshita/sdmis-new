<?php
namespace frontend\models;

use Yii;
use yii\base\Model;
use common\models\User;

/**
 * Password reset request form
 */
class CheckStatus extends Model
{
    public $email;
    public $reference_no;
    public $enrollment_no;


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['email', 'reference_no', 'enrollment_no'], 'trim'],
            ['email', 'email'],
            ['email', 'required'],
            ['reference_no', 'string'],
            ['enrollment_no', 'string'],
            
            ['email', 'exist',
                'targetClass' => '\common\models\Student',
                'filter' => ['is_active' => \common\models\caching\ModelCache::IS_ACTIVE_YES],
                'message' => 'There is no student with this Email address.'
            ],
            ['reference_no', 'exist',
                'targetClass' => '\common\models\Student',
                'filter' => ['is_active' => \common\models\caching\ModelCache::IS_ACTIVE_YES],
                'message' => 'There is no student with this Reference No.'
            ],
            
            ['enrollment_no', 'exist',
                'targetClass' => '\common\models\Student',
                'filter' => ['is_active' => \common\models\caching\ModelCache::IS_ACTIVE_YES],
                'message' => 'There is no student with this Enrollment No.'
            ],
        ];
    }
}
