<?php

namespace common\models;

use Yii;
use common\models\base\LogUserActivity as BaseLogUserActivity;
use common\models\caching\ModelCache;

/**
 * This is the model class for table "log_user_activity".
 *
 * @author Pawan Kumar
 */
class LogUserActivity extends BaseLogUserActivity
{
    const MOBILE_DEVICE = 'Mobile';
    const DESKTOP_DEVICE = 'Desktop';
    const TAB_DEVICE = 'Tablet';

    const USER_LOGIN = 'LOGIN';
    const USER_LOGOUT = 'LOGOUT';
    const USER_RESET_PASSWORD = 'RESET_PASSWORD';
    const USER_FORGOT_PASSWORD = 'FORGOT_PASSWORD';
    const SUCCESS = 1;
    const FAILED = 0;

    const MAX_ATTEMPTS = 4;
    const ACCOUNT_LOCKING_MINUTES = '5';

    public $studentName;
    public $userUsername;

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
                'attributes' => ['student_id', 'user_id', 'type','status', 'device_type','ip_address','useragent']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'student_id' => 'cleanEncodeUTF8',
                        'user_id' => 'cleanEncodeUTF8',
                        'device_type' => 'cleanEncodeUTF8',
                        'ip_address' => 'cleanEncodeUTF8',
                        'useragent' => 'cleanEncodeUTF8',
                        'type' => 'cleanEncodeUTF8',
                        'status' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'student_id' => 'cleanEncodeUTF8',
                        'user_id' => 'cleanEncodeUTF8',
                        'device_type' => 'cleanEncodeUTF8',
                        'ip_address' => 'cleanEncodeUTF8',
                        'useragent' => 'cleanEncodeUTF8',
                        'type' => 'cleanEncodeUTF8',
                        'status' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
            \components\behaviors\GuidBehavior::className()
        ];
    }

    public function afterSave($insert, $changedAttributes)
    {
        if (!empty($this->student_id)) {
            $model = Student::findById($this->student_id, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
        } else {
            $model = User::findIdentity($this->user_id);
        }

        if ($this->type == self::USER_LOGIN) {
            if ($this->status == self::FAILED && $model->failed_attempt <= self::MAX_ATTEMPTS) {
                $model->failed_attempt = $model->failed_attempt + 1;
                $model->failed_timestamp = $model->failed_attempt == self::MAX_ATTEMPTS ? (time() + 300) : time();
            } else if ($this->status == self::SUCCESS) {
                $model->failed_attempt = 0;
                $model->failed_timestamp = NULL;
            }
        } else if ($this->type == self::USER_RESET_PASSWORD) {
            $model->old_password3 = $model->old_password2;
            $model->old_password2 = $model->old_password1;
            $model->old_password1 = $model->password_hash;
        }
        $model->save();
        return parent::afterSave($insert, $changedAttributes);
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
}
