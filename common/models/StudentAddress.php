<?php

namespace common\models;

use Yii;
use common\models\base\StudentAddress as BaseStudentAddress;
use common\models\caching\ModelCache;

/**
 * Description of StudentAddress
 * 
 * @author Nitish Mallick
 */
class StudentAddress extends BaseStudentAddress
{
    const TYPE_PERMANENT = 0;
    const TYPE_CORRESPONDENCE = 1;
    
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['modified_on'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['modified_on'],
                ],
            ],
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['house_number', 'street', 'village', 'pincode', 'std_code', 'telephone']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'house_number' => 'cleanEncodeUTF8',
                        'street' => 'cleanEncodeUTF8',
                        'village' => 'cleanEncodeUTF8',
                        'pincode' => 'cleanEncodeUTF8',
                        'std_code' => 'cleanEncodeUTF8',
                        'telephone' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'house_number' => 'cleanEncodeUTF8',
                        'street' => 'cleanEncodeUTF8',
                        'village' => 'cleanEncodeUTF8',
                        'pincode' => 'cleanEncodeUTF8',
                        'std_code' => 'cleanEncodeUTF8',
                        'telephone' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
        ];
    }

    public function afterFind()
    {
        parent::afterFind();
        if ($this->hasAttribute("telephone") ) {
            if(!empty($this->telephone)){
                $this->telephone = \components\Helper::mobileMasking($this->telephone);
            }
        }
    }
    
    private static function findByParams($params = [])
    {
        $modelAQ = self::find();
        $tableName = self::tableName();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        else {
            $modelAQ->select($tableName.'.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName.'.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['studentId'])) {
            $modelAQ->andWhere($tableName.'.student_id =:studentId', [':studentId' => $params['studentId']]);
        }
        
        if (isset($params['addressType'])) {
            $modelAQ->andWhere($tableName.'.address_type =:addressType', [':addressType' => $params['addressType']]);
        }
        
        $rawSql = $modelAQ->createCommand()->getRawSql();
        if($rawSql == 'SELECT `student_address`.* FROM `student_address`'){
            throw new \components\exceptions\AppException('StudentAddress Model parameter empty case.');
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }
    
    public static function findByStudentId($studentId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId], $params));
    }
    
    public static function getStudentAddress($studentId)
    {
        $list = [];
        $studentModel = \common\models\Student::findById($studentId);
        if(empty($studentModel)){
            return $list;
        }
        
        $permanentAddress = self::findByStudentId($studentId, [
            'addressType' => self::TYPE_PERMANENT
        ]);
        
        if(!empty($permanentAddress)){
            $list['permanentAddress'] = [
                'house_number' => $permanentAddress['house_number'],
                'street' => $permanentAddress['street'],
                'village' => $permanentAddress['village'],
                'district_code' => $permanentAddress['district_code'],
                'state_code' => $permanentAddress['state_code'],
                'pincode' => $permanentAddress['pincode'],
                'std_code' => $permanentAddress['std_code'],
                'telephone' => $permanentAddress['telephone'],
            ];
            if($studentModel['same_as_permanent_address']){
                $list['correspondenceAddress'] = [
                    'house_number' => $permanentAddress['house_number'],
                    'street' => $permanentAddress['street'],
                    'village' => $permanentAddress['village'],
                    'district_code' => $permanentAddress['district_code'],
                    'state_code' => $permanentAddress['state_code'],
                    'pincode' => $permanentAddress['pincode'],
                    'std_code' => $permanentAddress['std_code'],
                    'telephone' => $permanentAddress['telephone'],
                ];
            }else{
                $correspondenceAddress = self::findByStudentId($studentId, [
                    'addressType' => self::TYPE_CORRESPONDENCE
                ]);
                if(!empty($correspondenceAddress)){
                $list['correspondenceAddress'] = [
                    'house_number' => $correspondenceAddress['house_number'],
                    'street' => $correspondenceAddress['street'],
                    'village' => $correspondenceAddress['village'],
                    'district_code' => $correspondenceAddress['district_code'],
                    'state_code' => $correspondenceAddress['state_code'],
                    'pincode' => $correspondenceAddress['pincode'],
                    'std_code' => $correspondenceAddress['std_code'],
                    'telephone' => $correspondenceAddress['telephone'],
                ];
                }
            }
        }
        return $list;
    }
    
    public static function getPostalAddress($studentId){
        $address = \common\models\StudentAddress::findByStudentId($studentId, [
            'addressType' => \common\models\StudentAddress::TYPE_CORRESPONDENCE,
            'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
        ]);

        if(empty($address)){
             $address = \common\models\StudentAddress::findByStudentId($studentId, [
                'addressType' => \common\models\StudentAddress::TYPE_PERMANENT,
                 'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
            ]);
        }

        if (!empty($address)) {
           
            $addressString = $address->house_number . ', ' .
                    $address->street . ', ' .
                    $address->village . ', ' ;
            
            if(!empty($address->district_code)){
                $addressString = $addressString . $address->districtCode->name . ', ' ;
            }
            
            if(!empty($address->state_code)){
                $addressString = $addressString . $address->stateCode->name . ', ' ;
            }
            
            if(!empty($address->country_code)){
                $addressString = $addressString . $address->countryCode->name . ', ' ;
            }
            
            $addressString = $addressString . $address->pincode;
                   
            return $addressString;
        }
    
    }
    
    public static function addPermanentAddress($studentId, $stateCode)
    {
        if(empty($studentId) || empty($stateCode)){
            return;
        }
        
        $permanentAddress = self::findByStudentId($studentId, [
            'resultType' => ModelCache::RETURN_TYPE_OBJECT,
            'addressType' => self::TYPE_PERMANENT
        ]);
        
        if(empty($permanentAddress)){
            $permanentAddress = new StudentAddress;
        }
        
        $permanentAddress->student_id = $studentId;
        $permanentAddress->state_code = $stateCode;
        $permanentAddress->address_type = self::TYPE_PERMANENT;
        $permanentAddress->save(true, ['student_id', 'state_code', 'address_type']);
    }
}
