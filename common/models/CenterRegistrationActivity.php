<?php

namespace common\models;

use Yii;
use common\models\base\CenterRegistrationActivity as BaseCenterRegistrationActivity;

/**
 * Description of CenterRegistrationActivity
 *
 * @author Amit Handa
 */
class CenterRegistrationActivity extends BaseCenterRegistrationActivity
{
    
    public static function primaryKey() {
        return ['center_registration_id'];
    }
    
    const APPLICATION_STATUS_PENDING = 0; // 1
    const APPLICATION_STATUS_APPROVED = 1; // 2
    const APPLICATION_STATUS_REJECTED = 2; // 3
    const APPLICATION_STATUS_DOC_REQUIRED = 3; //4
    const APPLICATION_STATUS_VERIFIED = 4; //5
    
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_on'],
                ],
            ],
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['device_type', 'ip_address', 'useragent']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'device_type' => 'cleanEncodeUTF8',
                        'ip_address' => 'cleanEncodeUTF8',
                        'useragent' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'device_type' => 'cleanEncodeUTF8',
                        'ip_address' => 'cleanEncodeUTF8',
                        'useragent' => 'cleanEncodeUTF8',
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

        if (isset($params['centerRegistrationId'])) {
            $modelAQ->andWhere($tableName.'.center_registration_id =:centerRegistrationId', [':centerRegistrationId' => $params['centerRegistrationId']]);
        }
        
        if (isset($params['applicationStatus'])) {
            $modelAQ->andWhere($tableName.'.application_status =:applicationStatus', [':applicationStatus' => $params['applicationStatus']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }
    
    public static function findByCenterRegistrationId($centerRegistrationId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['centerRegistrationId' => $centerRegistrationId], $params));
    }
    
    public static function findByApplicationStatus($applicationStatus, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['applicationStatus' => $applicationStatus], $params));
    }
    
    /**
     * get status
     * @param type $applicationStatus
     * @return string
     */
    public static function getApplicationStatusByRegistrationId($centerRegistrationId)
    {
        $data = self::findByCenterRegistrationId($centerRegistrationId, [
            'orderBy' => ['created_on' => SORT_DESC]
        ]);
        if(!empty($data)){
            return $data['application_status'];
        }
        return '';
    }
    
    /**
     * status drop-down
     * @return type
     */
    public static function getStatusDropdown()
    {
        return [
            self::APPLICATION_STATUS_APPROVED => 'Approved',
            self::APPLICATION_STATUS_VERIFIED => 'Verified',
            self::APPLICATION_STATUS_PENDING => 'Pending',
            self::APPLICATION_STATUS_REJECTED => 'Rejected',
            self::APPLICATION_STATUS_DOC_REQUIRED => 'Document Required',
        ];
    }
    
    /**
     * get application-status
     * @param type $getStatusDropdown
     * @return string
     */
    public static function getApplicationStatusName($getStatusDropdown)
    {
        $data = self::getStatusDropdown();
        if(isset($data[$getStatusDropdown])){
            return $data[$getStatusDropdown];
        }
        return '';
    }
    
    /**
     * save application-status
     * @param type $centerRegistrationId
     * @param type $applicationStatus
     */
    public static function saveApplicationStatus($centerRegistrationId, $applicationStatus)
    {
        $model = self::findByCenterRegistrationId($centerRegistrationId, [
            'resultFormat' => caching\ModelCache::RETURN_TYPE_OBJECT
        ]);
        
        if(empty($model)){
            $model = new CenterRegistrationActivity;
        }
        
        $model->center_registration_id = $centerRegistrationId;
        $model->application_status = $applicationStatus;
        $model->created_on = time();
        $model->save(true, ['center_registration_id', 'application_status']);
    }
}
