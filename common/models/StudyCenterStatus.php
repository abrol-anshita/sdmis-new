<?php

namespace common\models;
use Yii;
use common\models\base\StudyCenterStatus as BaseStudyCenterStatus;

/**
 * Description of Study Center Status
 *
 * @author Jasbeer Singh
 */
class StudyCenterStatus extends BaseStudyCenterStatus
{
    
    const STATUS_ACTIVE = 1;
    const STATUS_INACTIVE = 0;
    const STATUS_DISACCREDIATED = 2;
    const REQUEST_PENDING = 0;
    const REQUEST_APPROVED = 1;
    const REQUEST_REJECTED = 2;
    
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
                'attributes' => ['comments','status','status_reason_id','media_id','is_approved']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'comments' => 'cleanEncodeUTF8',
                        'status' => 'cleanEncodeUTF8',
                        'status_reason_id' => 'cleanEncodeUTF8',
                        'media_id' => 'cleanEncodeUTF8',
                        'is_approved' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'comments' => 'cleanEncodeUTF8',
                        'status' => 'cleanEncodeUTF8',
                        'status_reason_id' => 'cleanEncodeUTF8',
                        'media_id' => 'cleanEncodeUTF8',
                        'is_approved' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
            \components\behaviors\GuidBehavior::className(),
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

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName . '.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName . '.guid =:guid', [':guid' => $params['guid']]);
        }

        if (isset($params['studyCenterId'])) {
            $modelAQ->andWhere($tableName . '.study_center_id =:studyCenterId', [':studyCenterId' => $params['studyCenterId']]);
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
    
    public static function findByStudyCenterId($studyCenterId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studyCenterId' => $studyCenterId], $params));
    }

    public static function getStudyCenterStatusArr() 
    {
        return [
            self::STATUS_ACTIVE => 'Active',
            self::STATUS_INACTIVE => 'Inactive',
            self::STATUS_DISACCREDIATED => 'DisAccrediated',
        ];
    }
    
    public static function getStudyCenterStatusTitle($status = false) 
    {
        $statusArr = self::getStudyCenterStatusArr();
        if (isset($statusArr[$status])) {
            return $statusArr[$status];
        }
        return '';
    }

}
