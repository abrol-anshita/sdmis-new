<?php

namespace common\models;

use Yii;
use common\models\base\CenterRegistrationCourseTradeMedium as BaseCenterRegistrationCourseTradeMedium;

/**
 * Description of CenterRegistrationCourseTradeMedium
 *
 * @author Amit Handa
 */
class CenterRegistrationCourseTradeMedium extends BaseCenterRegistrationCourseTradeMedium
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
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['modified_on'],
                ],
            ],
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['center_registration_id','course_code','medium_code','trade_id']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'center_registration_id' => 'cleanEncodeUTF8',
                        'course_code' => 'cleanEncodeUTF8',
                        'medium_code' => 'cleanEncodeUTF8',
                        'trade_id' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'center_registration_id' => 'cleanEncodeUTF8',
                        'course_code' => 'cleanEncodeUTF8',
                        'medium_code' => 'cleanEncodeUTF8',
                        'trade_id' => 'cleanEncodeUTF8',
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

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }
    
    public static function findByCenterRegistrationId($centerRegistrationId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['centerRegistrationId' => $centerRegistrationId], $params));
    }
    
    /**
     * save medium
     * @param type $centerRegistrationId
     * @param type $mediumCode
     */
    public static function addMedium($centerRegistrationId, $mediumCode)
    {
        $model = self::findByCenterRegistrationId($centerRegistrationId, [
            'resultType' => caching\ModelCache::RETURN_TYPE_OBJECT
        ]);
        
        if(empty($model)){
            $model = new CenterRegistrationCourseTradeMedium;
        }
        
        $model->center_registration_id = $centerRegistrationId;
        $model->medium_code = $mediumCode;
        $model->save(true, ['center_registration_id', 'medium_code']);
    }
}
