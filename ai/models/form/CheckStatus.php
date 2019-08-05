<?php
namespace ai\models\form;

use Yii;
use yii\base\Model;
use common\models\User;

/**
 * Check Ai Registration status
 */
class CheckStatus extends Model
{
    public $application_no;


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['application_no'], 'trim'],
            [['application_no'], 'required'],
            ['application_no', 'exist',
                'targetClass' => '\common\models\CenterRegistration',
                'filter' => ['is_active' => \common\models\caching\ModelCache::IS_ACTIVE_YES],
                'message' => 'There is no student with this Application No.'
            ]
        ];
    }
    
    public function validateForm()
    {
        if(empty($this->application_no)){
            throw new \components\exceptions\AppException('Please fill Application No');
        }
        
        return true;
    }
}
