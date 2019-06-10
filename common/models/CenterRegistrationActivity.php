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
            ]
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
    
}
