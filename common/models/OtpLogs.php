<?php

namespace common\models;

use Yii;
use common\models\base\OtpLogs as BaseOtpLogs;

/**
 * This is the model class for table "otp_logs".
 *
 * @property int $id
 * @property int $otp_type
 * @property string $otp
 * @property int $is_verified
 * @property string $created_on
 * @property string $modified_on
 */
class OtpLogs extends BaseOtpLogs
{
    const EMAIL_OTP = 1;
    const MOBILE_OTP = 2;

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
            ]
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

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName.'.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['type'])) {
            $modelAQ->andWhere($tableName.'.otp_type =:type', [':type' => $params['type']]);
        }
        
        if (isset($params['otp'])) {
            $modelAQ->andWhere($tableName.'.otp =:otp', [':otp' => $params['otp']]);
        }

        return (new caching\ModelCache)->getOrSetByParams($modelAQ, $params);
    }
    
    public static function findByOtpIdAndOtp($params = [])
    {
        return self::findByParams($params);
    }
    
    public function generateOtp($type = NULL)
    {
        if(empty($type)){
            throw new \components\exceptions\AppException('Type can\'t be empty or Invalid Type');
        }
        
        $model = new \common\models\OtpLogs();
        $model->otp_type = $type;
        $model->otp = (string)mt_rand(1000, 10000);
        if($model->save()){
            return $model->id;
        }
        
    }
}
