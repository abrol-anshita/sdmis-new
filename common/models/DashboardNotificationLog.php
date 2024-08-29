<?php

namespace common\models;

use Yii;
use common\models\base\DashboardNotificationLog as BaseDashboardNotificationLog;


/**
 * Description of DashboardNotification
 *
 * @author Jasbeer Singh
 */
class DashboardNotificationLog extends BaseDashboardNotificationLog
{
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
                'attributes' => ['notification_id','reference_type','reference_id','is_viewed']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'notification_id' => 'cleanEncodeUTF8',
                        'reference_type' => 'cleanEncodeUTF8',
                        'reference_id' => 'cleanEncodeUTF8',
                        'is_viewed' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'notification_id' => 'cleanEncodeUTF8',
                        'reference_type' => 'cleanEncodeUTF8',
                        'reference_id' => 'cleanEncodeUTF8',
                        'is_viewed' => 'cleanEncodeUTF8',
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
      
        if (isset($params['referenceType'])) {
            $modelAQ->andWhere($tableName.'.reference_type =:referenceType', [':referenceType' => $params['referenceType']]);
        }

        if (isset($params['referenceId'])) {
            $modelAQ->andWhere($tableName.'.reference_id =:referenceId', [':referenceId' => $params['referenceId']]);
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
