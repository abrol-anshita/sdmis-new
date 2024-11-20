<?php

namespace common\models;

use Yii;
use common\models\base\LogAwdStudentSubject as BaseLogAwdStudentSubject;
use components\Helper;

class LogAwdStudentSubject extends BaseLogAwdStudentSubject
{

    const VERIFY_AWARD_ENTRY = 1;
    const REJECT_AWARD_ENTRY = 2;

    const MOBILE_DEVICE = 'Mobile';
    const DESKTOP_DEVICE = 'Desktop';
    const TAB_DEVICE = 'Tablet';

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['awd_status_on'],
                ],
            ],
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['theory_marks', 'practical_marks', 'tma_marks','is_appear']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'theory_marks' => 'cleanEncodeUTF8',
                        'practical_marks' => 'cleanEncodeUTF8',
                        'tma_marks' => 'cleanEncodeUTF8',
                        'is_appear' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'theory_marks' => 'cleanEncodeUTF8',
                        'practical_marks' => 'cleanEncodeUTF8',
                        'tma_marks' => 'cleanEncodeUTF8',
                        'is_appear' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
            \components\behaviors\GuidBehavior::className()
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

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }
    
    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }
   
    /**
     * Save Action Log 
     * @param type $data
     * @return boolean
     * @throws \common\models\Exception
     */
    public function saveLog($data)
    {
        try {
            $params = \yii\helpers\ArrayHelper::merge($data, [
                'ip_address' => \components\Helper::getAllClientIPs(),
                'device_type' => self::getDeviceType(),
                'useragent' => Yii::$app->mobileDetect->getUserAgent()
            ]);

            $model = new LogAwdStudentSubject;
            $model->isNewRecord = TRUE;
            $model->setAttributes($params);
            if ($model->save()) {
                return $model->student_id;
            }
        }
        catch (\Exception $ex) {
            throw $ex;
        }
        return false;
    }

    /**
     * Get the device type via mobileDetect component.
     * @return type
     */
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