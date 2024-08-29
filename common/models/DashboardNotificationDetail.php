<?php

namespace common\models;

use Yii;
use common\models\base\DashboardNotificationDetail as BaseDashboardNotificationDetail;


/**
 * Description of DashboardNotification
 *
 * @author Jasbeer Singh
 */
class DashboardNotificationDetail extends BaseDashboardNotificationDetail
{
    /**
     * @inheritdoc
     */
    const ALL_REFERENCE_ID = 0;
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
                'attributes' => ['notification_id','reference_type','reference_id','academic_year_code','stream_code','block_code','course_code','application_status','pay_status']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'notification_id' => 'cleanEncodeUTF8',
                        'reference_type' => 'cleanEncodeUTF8',
                        'reference_id' => 'cleanEncodeUTF8',
                        'academic_year_code' => 'cleanEncodeUTF8',
                        'stream_code' => 'cleanEncodeUTF8',
                        'block_code' => 'cleanEncodeUTF8',
                        'course_code' => 'cleanEncodeUTF8',
                        'application_status' => 'cleanEncodeUTF8',
                        'pay_status' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'notification_id' => 'cleanEncodeUTF8',
                        'reference_type' => 'cleanEncodeUTF8',
                        'reference_id' => 'cleanEncodeUTF8',
                        'academic_year_code' => 'cleanEncodeUTF8',
                        'stream_code' => 'cleanEncodeUTF8',
                        'block_code' => 'cleanEncodeUTF8',
                        'course_code' => 'cleanEncodeUTF8',
                        'application_status' => 'cleanEncodeUTF8',
                        'pay_status' => 'cleanEncodeUTF8',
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

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName.'.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName.'.guid =:guid', [':guid' => $params['guid']]);
        }
        if (isset($params['academicYearCode'])) {
            $modelAQ->andWhere($tableName.'.academic_year_code =:academicYearCode', [':academicYearCode' => $params['academicYearCode']]);
        }
        
        if (isset($params['streamCode'])) {
            $modelAQ->andWhere($tableName.'.stream_code =:streamCode', [':streamCode' => $params['streamCode']]);
        }
        
        if (isset($params['courseCode'])) {
            $modelAQ->andWhere($tableName.'.course_code =:courseCode', [':courseCode' => $params['courseCode']]);
        }
        
        if (isset($params['admissionType'])) {
            $modelAQ->andWhere($tableName.'.admission_type =:admissionType', [':admissionType' => $params['admissionType']]);
        }

        if (isset($params['categoryId'])) {
            $modelAQ->andWhere($tableName.'.category_id =:categoryId', [':categoryId' => $params['categoryId']]);
        }

        // echo $modelAQ->createCommand()->getRawSql();die;

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }
    
    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public static function findByGuid($guid, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }
    
    public static function findByKeys($params = [])
    {
        return self::findByParams($params);
    }
    
    public static function getAdmissionType()
    {
        return [
            1 => 'Domestic',
            2 => 'Foreign'
        ];
    }
}
