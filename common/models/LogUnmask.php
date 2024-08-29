<?php

namespace common\models;

use Yii;
use common\models\base\LogUnmask as BaseLogUnmask;
use common\models\caching\ModelCache;

/**
 * This is the model class for table "log_unmask".
 *
 * @author Jaspreet
 */
class LogUnmask extends BaseLogUnmask
{
    const MOBILE_DEVICE = 'Mobile';
    const DESKTOP_DEVICE = 'Desktop';
    const TAB_DEVICE = 'Tablet';

    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_on']
                ],
            ],
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['student_id', 'action', 'device_type','ip_address','useragent']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'student_id' => 'cleanEncodeUTF8',
                        'action' => 'cleanEncodeUTF8',
                        'device_type' => 'cleanEncodeUTF8',
                        'ip_address' => 'cleanEncodeUTF8',
                        'useragent' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'student_id' => 'cleanEncodeUTF8',
                        'action' => 'cleanEncodeUTF8',
                        'device_type' => 'cleanEncodeUTF8',
                        'ip_address' => 'cleanEncodeUTF8',
                        'useragent' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
            \components\behaviors\GuidBehavior::className()
        ];
    }
    
    public static function getDeviceType()
    {
        if (Yii::$app->mobileDetect->isMobile()) {
            return self::MOBILE_DEVICE;
        }
        else if (Yii::$app->mobileDetect->isTablet()) {
            return self::TAB_DEVICE;
        }
        else {
            return self::DESKTOP_DEVICE;
        }
    }

    public function saveLog($data)
    {
        try {
            $params = \yii\helpers\ArrayHelper::merge($data, [
                'ip_address' => \components\Helper::getAllClientIPs(),
                'device_type' => LogUnmask::getDeviceType(),
                'useragent' => Yii::$app->mobileDetect->getUserAgent(),
                'created_by' => Yii::$app->user->id,
            ]);

            $model = new LogUnmask;
            $model->isNewRecord = TRUE;
            $model->setAttributes($params);
            if ($model->save()) {
                return true;
            }
        }
        catch (\Exception $ex) {
            throw $ex;
        }
        return false;
    }
}
