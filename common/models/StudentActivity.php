<?php

namespace common\models;

use Yii;
use common\models\base\StudentActivity as BaseStudentActivity;

/**
 * @author Nitish Mallick
 */
class StudentActivity extends BaseStudentActivity
{
    const MOBILE_DEVICE = 'Mobile';
    const DESKTOP_DEVICE = 'Desktop';
    const TAB_DEVICE = 'Tablet';
    
    const APPLICATION_TYPE_ADMISSION = 'Admission';
    const APPLICATION_TYPE_ESERVICE = 'Eservice';
    
    public static function primaryKey()
    {
        return [
            'student_id', 'application_status'
        ];
    }
    
    
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_on']
                ],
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
            $modelAQ->select($tableName . '.*');
        }

        if (isset($params['studentId'])) {
            $modelAQ->andWhere($tableName . '.student_id =:studentId', [':studentId' => $params['studentId']]);
        }

        if (isset($params['applicationStatus'])) {
            $modelAQ->andWhere($tableName . '.application_status =:applicationStatus', [':applicationStatus' => $params['applicationStatus']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findByStudentId($studentId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId], $params));
    }
    
    public static function findByApplicationStatus($applicationStatus, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['applicationStatus' => $applicationStatus], $params));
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
                        'ip_address' => \components\Helper::GetUserIp(),
                        'device_type' => self::getDeviceType(),
                        'useragent' => Yii::$app->mobileDetect->getUserAgent()
            ]);

            $model = new StudentActivity;
            $model->isNewRecord = TRUE;
            $model->setAttributes($params);
            if ($model->save()) {
                return $model->student_id;
            }
        }
        catch (Exception $ex) {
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
    
    /**
     * Get the device type via mobileDetect component.
     * @return type
     */
    public static function getDeviceTypeDropDown()
    {
        return [
            self::MOBILE_DEVICE => 'Mobile',
            self::TAB_DEVICE => 'Tab',
            self::DESKTOP_DEVICE => 'Desktop',
        ];
    }
    
     public static function getApplicationTypeDropDown()
    {
        return [
            self::APPLICATION_TYPE_ADMISSION => 'Admission',
            self::APPLICATION_TYPE_ESERVICE => 'Eservice',
        ];
    }
    
    

}
