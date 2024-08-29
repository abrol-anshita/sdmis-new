<?php

namespace common\models;

use Yii;
use common\models\base\MstConfiguration as BaseMstConfiguration;

/**
 * Description of MstConfiguration
 *
 * @author Pawan Kumar
 */
class MstConfiguration extends BaseMstConfiguration {

    const PAYMENT_PAYU = 'PAYU';
    const PAYMENT_ICICI = 'ICICI';
    const PAYMENT_CSC = "CSC";
    
    const EMAIL_AES = 'AES';
    const SMS = 'SMS';
    const AWSS3 = 'AWSS3';
    const MAINTANCENCE = 'MAINTANCENCE';
      
    const PAYU_UBI = 'UBI';
    const PAYU_IDBI = 'IDBI';
    const PAYU_HDFC = 'HDFC';
    
    const EZYSMS = 'EZYSMS';
    
    const TYPE_VERSION = 'version';
    const PLATFORM_ANDROID = '1';
    const PLATFORM_IOS = '2';

    /**
     * @inheritdoc
     */
    public function behaviors() {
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
                'attributes' => ['type','config_val1','config_val2','config_val3','config_val4','config_val5','config_val6','config_val7','config_val8','config_val9','config_val10']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'type' => 'cleanEncodeUTF8',
                        'config_val1' => 'cleanEncodeUTF8',
                        'config_val2' => 'cleanEncodeUTF8',
                        'config_val3' => 'cleanEncodeUTF8',
                        'config_val4' => 'cleanEncodeUTF8',
                        'config_val5' => 'cleanEncodeUTF8',
                        'config_val6' => 'cleanEncodeUTF8',
                        'config_val7' => 'cleanEncodeUTF8',
                        'config_val8' => 'cleanEncodeUTF8',
                        'config_val9' => 'cleanEncodeUTF8',
                        'config_val10' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'type' => 'cleanEncodeUTF8',
                        'config_val1' => 'cleanEncodeUTF8',
                        'config_val2' => 'cleanEncodeUTF8',
                        'config_val3' => 'cleanEncodeUTF8',
                        'config_val4' => 'cleanEncodeUTF8',
                        'config_val5' => 'cleanEncodeUTF8',
                        'config_val6' => 'cleanEncodeUTF8',
                        'config_val7' => 'cleanEncodeUTF8',
                        'config_val8' => 'cleanEncodeUTF8',
                        'config_val9' => 'cleanEncodeUTF8',
                        'config_val10' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
        ];
    }
    
    public static function getTypeArr()
    {
        return [
            self::PAYMENT_PAYU,
            self::EMAIL_AES,
            self::SMS,
            self::AWSS3,
            self::MAINTANCENCE
        ];
    }

    private static function findByParams($params = []) {
        $modelAQ = self::find();
        $tableName = self::tableName();

        $modelAQ->select($tableName . '.*');
        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName . '.id =:id', [':id' => $params['id']]);
        }
        
        if (isset($params['type'])) {
            $modelAQ->andWhere($tableName . '.type =:type', [':type' => $params['type']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findByType($type, $params = []) {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['type' => $type], $params));
    }

    public static function findById($id, $params = []) {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public static function getDeviceVersion($deviceType)
    {
        $data = self::findByType(self::TYPE_VERSION);
        if(empty($data)){
            return false;
        }

        if($deviceType == self::PLATFORM_ANDROID){
            return $data['config_val1'];
        }

        if($deviceType == self::PLATFORM_IOS){
            return $data['config_val2'];
        }

        return false;
    }

}
