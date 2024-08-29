<?php

namespace common\models;

use Yii;
use common\models\base\OtherFeeDetail as BaseOtherFeeDetail;

class OtherFeeDetail extends BaseOtherFeeDetail
{
    const RENEWAL_FEE = 1;
    const APPLICATION_FORM_FEE = 2;
    const RENEWAL_LATE_FEE = 3;
    
    const STUDY_CENTER_RENEWAL_FEES = 15000;
    const STUDY_CENTER_RENEWAL_LATE_FEES_30_DAYS = 1000;
    const STUDY_CENTER_RENEWAL_LATE_FEES_60_DAYS = 2000;
    const STUDY_CENTER_RENEWAL_LATE_FEES_90_DAYS = 4000;
    const STUDY_CENTER_RENEWAL_LATE_FEES_180_DAYS = 8000;
    const ACCREDITATION_REGISTRATION_FEES = 20000;
    const ONLINE_FEES = 50;
    
    const FOREIGN_STUDY_CENTER_RENEWAL_FEES = 500;
    const FOREIGN_ONLINE_FEES = 20;
    const FOREIGN_STUDY_CENTER_RENEWAL_LATE_FEES_30_DAYS = 50;
    const FOREIGN_STUDY_CENTER_RENEWAL_LATE_FEES_60_DAYS = 75;
    const FOREIGN_STUDY_CENTER_RENEWAL_LATE_FEES_90_DAYS = 100;
    const FOREIGN_STUDY_CENTER_RENEWAL_LATE_FEES_180_DAYS = 200;
    
   /**
     * @inheritdoc
     */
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
                'attributes' => ['component_type','component_amount','unit_rate','no_of_unit']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'component_type' => 'cleanEncodeUTF8',
                        'component_amount' => 'cleanEncodeUTF8',
                        'unit_rate' => 'cleanEncodeUTF8',
                        'no_of_unit' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'component_type' => 'cleanEncodeUTF8',
                        'component_amount' => 'cleanEncodeUTF8',
                        'unit_rate' => 'cleanEncodeUTF8',
                        'no_of_unit' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
        ];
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

        if (isset($params['otherFeesId'])) {
            $modelAQ->andWhere($tableName.'.other_fees_id =:otherFeesId', [':otherFeesId' => $params['otherFeesId']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }
    
    public static function findByOtherFeesId($otherFeesId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['otherFeesId' => $otherFeesId], $params));
    }
    
    public static function findByKeys($otherFeesId, $params = [])
    {
        $data = self::findByParams(\yii\helpers\ArrayHelper::merge(['otherFeesId' => $otherFeesId], $params));
        $list = [];
        if(empty($data)){
            return $list; 
        }
        
        foreach ($data as $key => $value) {
            $list[$value['component_type']] = $value['component_amount'];
        }
        return $list;
    }
    
    public static function getOtherFeeType()
    {
        return [ 
            self::RENEWAL_FEE => 'Renewal Fee',
            self::RENEWAL_LATE_FEE => 'Renewal Late Fee',
            self::APPLICATION_FORM_FEE => 'Application form fees',
        ];
    }
    
    public static function primaryKey()
    {
        return ['other_fees_id', 'component_type'];
    }
}
