<?php

namespace common\models;

use Yii;
use common\models\base\ExamCenter as BaseExamCenter;

/**
 * Description of ExamCenter
 *
 * @author Pawan Kumar
 */
class ExamCenter extends BaseExamCenter
{
    const ATTENDANCE_DOWNLOAD_TIME = '10:00';
    const ATTENDANCE_RECORD_LIMIT = 100;
    
    const IS_PUBLIC_EXAM_CENTER_YES = 1;
    const IS_PUBLIC_EXAM_CENTER_NO = 0;
    
    const NIOS_HQ_CODE = 10000;
    const NIOS_HQ_NAME = 'NIOS, HQ (NOIDA), Delhi/NCR';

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
                'attributes' => ['address', 'name', 'address1', 'address2','type','country_code','state_code','district_code','pincode','seats_available']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'address' => 'cleanEncodeUTF8',
                        'name' => 'cleanEncodeUTF8',
                        'address1' => 'cleanEncodeUTF8',
                        'address2' => 'cleanEncodeUTF8',
                        'type' => 'cleanEncodeUTF8',
                        'country_code' => 'cleanEncodeUTF8',
                        'state_code' => 'cleanEncodeUTF8',
                        'district_code' => 'cleanEncodeUTF8',
                        'pincode' => 'cleanEncodeUTF8',
                        'seats_available' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'address' => 'cleanEncodeUTF8',
                        'name' => 'cleanEncodeUTF8',
                        'address1' => 'cleanEncodeUTF8',
                        'address2' => 'cleanEncodeUTF8',
                        'type' => 'cleanEncodeUTF8',
                        'country_code' => 'cleanEncodeUTF8',
                        'state_code' => 'cleanEncodeUTF8',
                        'district_code' => 'cleanEncodeUTF8',
                        'pincode' => 'cleanEncodeUTF8',
                        'seats_available' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
            \components\behaviors\GuidBehavior::className()
        ];
    }
    
    public function afterSave($insert, $changedAttributes)
    {
        (new caching\ModelCache(self::className(), ['forceCache' => true]))->removeModelCache();
        return parent::afterSave($insert, $changedAttributes);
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

        if (isset($params['joinUserConnection'])) {
            $modelAQ->innerJoin('user_connection', 'exam_center.code = user_connection.exam_center_code');
        }

        if (isset($params['code'])) {
            $modelAQ->andWhere($tableName . '.code =:code', [':code' => $params['code']]);
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName . '.guid =:guid', [':guid' => $params['guid']]);
        }

        if (isset($params['regionalCode'])) {
            $modelAQ->andWhere($tableName . '.regional_code =:regionalCode', [':regionalCode' => $params['regionalCode']]);
        }

        if (isset($params['examCenterCode'])) {
            $modelAQ->andWhere($tableName . '.exam_center_code =:examCenterCode', [':examCenterCode' => $params['examCenterCode']]);
        }

        if (isset($params['userId'])) {
            $modelAQ->andWhere('user_connection.user_id =:userId', [':userId' => $params['userId']]);
        }
        
        if (isset($params['districtCode'])) {
            $modelAQ->andWhere($tableName . '.district_code =:districtCode', [':districtCode' => $params['districtCode']]);
        }
        
        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findByIdAndGuid($id, $guid, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id, 'guid' => $guid], $params));
    }

    public static function findByCode($code, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['code' => $code], $params));
    }

    public static function findByGuid($guid, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }

    public static function findByUserId($userId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['userId' => $userId, 'joinUserConnection' => TRUE], $params));
    }
    
    public static function getExamCenterDropdown($params = [])
    {
        $queryParams = [
            'selectCols' => [
                'exam_center.code', 'exam_center.name'
            ],
            'status' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
            'isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO,
            'resultCount' => 'all',
            'forceCache' => true
        ];
        $examCenterModel = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        $list = [];
        if ($examCenterModel !== NULL) {
            foreach ($examCenterModel as $examCenter) {
                $list[$examCenter['code']] = $examCenter['name'];
            }
        }
        if(!empty($params['districtCode'])){
            $districtModel = \common\models\location\District::findByCode($params['districtCode']);
            if(!empty($districtModel['state_code']) && $districtModel['state_code'] == \common\models\location\State::DELHI_STATE){
                $list[self::NIOS_HQ_CODE] = self::NIOS_HQ_NAME;
            }
        }
       
        return $list;
    }
    
    public static function findByRegionalCode($examCenterCode)
    {
        $data = self::findByCode($examCenterCode);
        
        if(empty($data)){
            throw new \components\exceptions\AppException('Exam center not found');
        }
        
        return $data['regional_code'];
    }
    
    public static function getRcExamCenterDropdown($params = [])
    {
        $queryParams = [
            'selectCols' => [
                new \yii\db\Expression('distinct regional_code')
            ],
            'status' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
            'isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO,
            'resultCount' => 'all',
            'forceCache' => true
        ];
        $examCenterModel = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        $list = [];
        if ($examCenterModel !== NULL) {
            foreach ($examCenterModel as $examCenter) {
                $list[$examCenter['regional_code']] = Regional::getName($examCenter['regional_code']);
            }
        }
       
        return $list;
    }

}
