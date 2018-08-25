<?php

namespace common\models;

use Yii;
use common\models\base\StudentFeeDetail as BaseStudentFeeDetail;

class StudentFeeDetail extends BaseStudentFeeDetail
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

        if (isset($params['studentFeesId'])) {
            $modelAQ->andWhere($tableName.'.student_fees_id =:studentFeesId', [':studentFeesId' => $params['studentFeesId']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }
    
    public static function findByStudentFeesId($studentFeesId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentFeesId' => $studentFeesId], $params));
    }
    
    public static function findByKeys($studentFeesId, $params = [])
    {
        $data = self::findByParams(\yii\helpers\ArrayHelper::merge(['studentFeesId' => $studentFeesId], $params));
        $list = [];
        if(empty($data)){
            return $list; 
        }
        
        foreach ($data as $key => $value) {
            $list[$value['component_type']] = $value['component_amount'];
        }
        return $list;
    }
}
