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
     * get lab listing
     * @return type
     */
    public static function getLabDropDownList()
    {
        return [
            self::LAB_COMPOSITE => 'Composite Lab',
            self::LAB_PHYSICS => 'Physics Lab',
            self::LAB_CHEMISTRY => 'Chemistry Lab',
            self::LAB_BIOLOGY => 'Biology Lab',
            self::LAB_MATH => 'Math Lab',
            self::LAB_HOME_SCIENCE => 'Home Science Lab',
            self::LAB_COMPUTER => 'Computer Lab',
            
        ];
    }
    
    /**
     * get Name
     * @param type $code
     * @return string
     */
    public static function getLabName($code)
    {
        $data = self::getLabDropDownList($code);
        if(!empty($data)){
            return $data[$code];
        }
        return 'Invalid Value';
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
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_on'],
                ],
            ],
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['lab_type','is_available']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'lab_type' => 'cleanEncodeUTF8',
                        'is_available' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'lab_type' => 'cleanEncodeUTF8',
                        'is_available' => 'cleanEncodeUTF8',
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
}
