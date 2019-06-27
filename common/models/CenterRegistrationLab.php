<?php

namespace common\models;

use Yii;
use common\models\base\CenterRegistrationLab as BaseCenterRegistrationLab;

/**
 * Description of CenterRegistrationLab
 *
 * @author Amit Handa
 */
class CenterRegistrationLab extends BaseCenterRegistrationLab
{
    const LAB_COMPOSITE = 1;
    const LAB_PHYSICS = 2;
    const LAB_CHEMISTRY = 3;
    const LAB_BIOLOGY = 4 ;
    const LAB_MATH = 5;
    const LAB_HOME_SCIENCE = 6;
    const LAB_COMPUTER = 7;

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
