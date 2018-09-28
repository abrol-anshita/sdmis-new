<?php

namespace common\models;

use Yii;
use common\models\base\ActionLog as BaseActionLog;

/**
 * @author Nitish Mallick
 */
class ActionLog extends BaseActionLog
{
    const MOBILE_DEVICE = 'Mobile';
    const DESKTOP_DEVICE = 'Desktop';
    const TAB_DEVICE = 'Tablet';
    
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
    public function saveActionLog($data)
    {
        if(empty($data)){
            return false;
        }
        
        try {
            $model = new ActionLog;
            $data['user_by'] = Yii::$app->user->id;
            $data['device_type'] = self::getDeviceType();
            $data['ip_address'] = Yii::$app->getRequest()->getUserIP();
            $data['browser_name'] = self::getBrowserDetails();
            $data['created_on'] = time();
            
            $model->setAttributes($data);
            
            if ($model->save()) {
                return true;
            }
        }
        catch (Exception $ex) {
            throw $ex;
        }
        return false;
    }
    
    /**
     * Get the device type viw mobileDetect component.
     * @return type
     */
    public static function getDeviceType()
    {
        if(Yii::$app->mobileDetect->isMobile()){
            return self::MOBILE_DEVICE;
        }else if(Yii::$app->mobileDetect->isTablet()){
            return self::TAB_DEVICE;
        }else if(!Yii::$app->mobileDetect->isMobile() && !Yii::$app->mobileDetect->isMobile()){
            return self::DESKTOP_DEVICE;
        }    
    }
    
    /**
     * Get the name of the user's browser.
     * @return string
     */
    public static function getBrowserDetails()
    {
        $user_agent = $_SERVER['HTTP_USER_AGENT']; 
        if (preg_match('/MSIE/i', $user_agent)) { $browser = "Internet Explorer";} 
        elseif (preg_match('/Firefox/i', $user_agent)){
            $browser = "Mozilla Firefox";
        } 
        elseif (preg_match('/Chrome/i', $user_agent)){
            $browser = "Google Chrome";
        } 
        elseif (preg_match('/Safari/i', $user_agent)){
            $browser = "Safari";
        } 
        elseif (preg_match('/Opera/i', $user_agent)){
            $browser = "Opera";
        }
        else {
            $browser = "Other";
        }
        
        return $browser;
    }
}
