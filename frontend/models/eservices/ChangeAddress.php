<?php
namespace frontend\models\eservices;

use Yii;
use yii\base\Model;
use common\models\User;

/**
 * Change Subject form
 */
class ChangeAddress extends Model
{
    public $house_no;
    public $street;
    public $village;
    public $state;
    public $district;
    public $pincode;
    public $std_code;
    public $telephone;
    public $supporting_document;
    


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['house_no', 'street','village','state','district','pincode'], 'required'],
            [['pincode'], 'string', 'length' => [6, 6]],
            [['supporting_document'],
                'file', 'extensions' => ['png', 'jpg', 'jpeg', 'gif'], 'maxSize' => 1024 * 1024],
            
        ];
    }
    
    public function loadAddressDetails($studentId, $type)
    {
        $address = \common\models\StudentAddress::findByStudentId($studentId, [
            'addressType' => $type
        ]);
        
        if(empty($address) && $type == \common\models\StudentAddress::TYPE_CORRESPONDENCE){
             $address = \common\models\StudentAddress::findByStudentId($studentId, [
                'addressType' => \common\models\StudentAddress::TYPE_PERMANENT
            ]);
        }
        if(!empty($address)){
            $this->house_no = $address['house_number'];
            $this->street = $address['street'];
            $this->village = $address['village'];
            //$this->permanent_state = $permanentAddress['state_code'];
            $this->state = $address['state_code'];
            $this->district = $address['district_code'];
            $this->std_code = $address['std_code'];
            $this->telephone = $address['telephone'];
            $this->pincode = $address['pincode'];
        }
    }
}
