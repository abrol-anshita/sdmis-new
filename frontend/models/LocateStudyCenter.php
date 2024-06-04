<?php
namespace frontend\models;

use Yii;
use yii\base\Model;
use common\models\User;

/**
 * Locate Study Center form
 */
class LocateStudyCenter extends Model
{
    public $country_code;
    public $state_code;
    public $regional_code;
    public $district_code;
    public $code;
    public $stream_code;
    public $study_center_type;
    public $category;
    public $status;
    public $renewal_from_date;
    public $renewal_to_date;
    public $accreditation_from_date;
    public $accreditation_to_date;
    public $study_medium_code;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['country_code', 'state_code', 'regional_code','district_code', 'stream_code', 'study_center_type', 'category', 'status','study_medium_code'], 'integer'],
            [['code'], 'string', 'max' => 6],
            [['renewal_from_date','renewal_to_date','accreditation_from_date','accreditation_to_date'], 'safe']

        ];
    }
    
    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['modified_on', 'created_on'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['modified_on'],
                ],
            ],
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['code','renewal_from_date','renewal_to_date','accreditation_from_date','accreditation_to_date']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'code' => 'cleanEncodeUTF8',
                        'renewal_from_date' => 'cleanEncodeUTF8',
                        'renewal_to_date' => 'cleanEncodeUTF8',
                        'accreditation_from_date' => 'cleanEncodeUTF8',
                        'accreditation_to_date' => 'cleanEncodeUTF8'
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'code' => 'cleanEncodeUTF8',
                        'renewal_from_date' => 'cleanEncodeUTF8',
                        'renewal_to_date' => 'cleanEncodeUTF8',
                        'accreditation_from_date' => 'cleanEncodeUTF8',
                        'accreditation_to_date' => 'cleanEncodeUTF8'
                    ]
                ]
            ],
            \components\behaviors\GuidBehavior::className()
        ];
    }
    
    public function validateForm()
    {
//        if(empty($this->email) && empty($this->reference_no) && empty($this->enrollment_no)){
//            throw new \components\exceptions\AppException('Please fill atleast on of email, Reference No or Enrollment No');
//        }
//        
//        return true;
    }
}
