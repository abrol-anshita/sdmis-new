<?php

namespace common\models;

use Yii;
use common\models\base\StudentAddress as BaseStudentAddress;

/**
 * Description of StudentAddress
 * 
 * @author Nitish Mallick
 */
class StudentAddress extends BaseStudentAddress
{
    const TYPE_PERMANENT = 0;
    const TYPE_CORRESPONDENCE = 1;
    
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['modified_on'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['modified_on'],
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

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName.'.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['studentId'])) {
            $modelAQ->andWhere($tableName.'.student_id =:studentId', [':studentId' => $params['studentId']]);
        }
        
        if (isset($params['addressType'])) {
            $modelAQ->andWhere($tableName.'.address_type =:addressType', [':addressType' => $params['addressType']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }
    
    public static function findByStudentId($studentId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId], $params));
    }
}
