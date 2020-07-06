<?php

namespace common\models;

use Yii;
use common\models\base\ObeStudent as BaseObeStudent;

/**
 * Description of ObeStudent
 *
 * @author Nitish Mallick
 */
class ObeStudent extends BaseObeStudent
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
                'attributes' => ['gender', 'enrollment_no', 'previous_qualification', 'name', 'father_name', 'mother_name', 'guardian_name']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'gender' => 'cleanEncodeUTF8',
                        'enrollment_no' => 'cleanEncodeUTF8',
                        'previous_qualification' => 'cleanEncodeUTF8',
                        'name' => 'cleanEncodeUTF8',
                        'father_name' => 'cleanEncodeUTF8',
                        'mother_name' => 'cleanEncodeUTF8',
                        'guardian_name' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'gender' => 'cleanEncodeUTF8',
                        'enrollment_no' => 'cleanEncodeUTF8',
                        'previous_qualification' => 'cleanEncodeUTF8',
                        'name' => 'cleanEncodeUTF8',
                        'father_name' => 'cleanEncodeUTF8',
                        'mother_name' => 'cleanEncodeUTF8',
                        'guardian_name' => 'cleanEncodeUTF8',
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

        if (isset($params['level'])) {
            $modelAQ->andWhere($tableName.'.level =:level', [':level' => $params['level']]);
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName.'.guid =:guid', [':guid' => $params['guid']]);
        }
        
        if (isset($params['isFilter'])) {
            $modelAQ->andWhere($tableName.'.is_filter =:isFilter', [':isFilter' => $params['isFilter']]);
        }
        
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
    
    public static function findByCode($code, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['code' => $code], $params));
    }
    
}
