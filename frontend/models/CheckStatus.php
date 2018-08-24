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
            ['reference_no', 'string'],
            ['enrollment_no', 'string'],
//            ['email', 'required', 'when' => function ($model) {
//                return $model->reference_no == NULL;
//            }, 'whenClient' => "function (attribute, value) {
//                return $('#checkstatus-reference_no').val() == '';
//            }"],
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
    
    public function validateForm()
    {
        if(empty($this->email) && empty($this->reference_no) && empty($this->enrollment_no)){
            throw new \components\exceptions\AppException('Please fill atleast on of email, Reference No or Enrollment No');
        }
        
        return true;
    }
}
