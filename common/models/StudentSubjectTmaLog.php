<?php

namespace common\models;

use Yii;
use common\models\base\StudentSubjectTmaLog as BaseStudentSubjectTmaLog;

/**
 * @author Nitish Mallick
 */
class StudentSubjectTmaLog extends BaseStudentSubjectTmaLog
{
    const MOBILE_DEVICE = 'Mobile';
    const DESKTOP_DEVICE = 'Desktop';
    const TAB_DEVICE = 'Tablet';
    
    const TMA_STATUS_PENDING = 0;
    const TMA_STATUS_RECEIVED = 3;
    const TMA_STATUS_LOCKED = 1;

    const TMA_UPLOAD = 2;
    
    const TMA_STATUS_ALLOCATED = 4;
    const TMA_STATUS_UNALLOCATED = 5;
    const TMA_STATUS_EVALUATED = 6;
    const TMA_STATUS_WRONG_TMA_UPLOADED_BY_STUDENT = 7;
    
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
        
        if (isset($params['subjectCode'])) {
            $modelAQ->andWhere($tableName . '.subject_code =:subjectCode', [':subjectCode' => $params['subjectCode']]);
        }

        if (isset($params['status'])) {
            $modelAQ->andWhere($tableName . '.status =:status', [':status' => $params['status']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findByStudentId($studentId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId], $params));
    }
    
    public static function findBySubjectCode($subjectCode, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['subjectCode' => $subjectCode], $params));
    }
    
    public static function findByStatus($status, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['status' => $status], $params));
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
           // $params = \yii\helpers\ArrayHelper::merge($data, []);

            $model = new StudentSubjectTmaLog;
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

    public static function getTmaStatus()
    {
        return [
            self::TMA_STATUS_PENDING => 'Pending',
            self::TMA_STATUS_LOCKED => 'Locked',
        ];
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

    public static function primaryKey()
    {
        return ['student_id', 'media_id','created_on'];
    }

}
