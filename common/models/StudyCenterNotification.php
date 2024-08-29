<?php

namespace common\models;

use Yii;
use common\models\base\StudyCenterNotification as BaseStudyCenterNotification;
use common\models\caching\ModelCache;
use yii\data\ActiveDataProvider;

class StudyCenterNotification extends BaseStudyCenterNotification
{

    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [ 'created_on'],
                    
                ],
            ],
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['message','type']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'message' => 'cleanEncodeUTF8',
                        'type' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'message' => 'cleanEncodeUTF8',
                        'type' => 'cleanEncodeUTF8',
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
        
        if (isset($params['studyCenterId'])) {
            $modelAQ->andWhere($tableName.'.study_center_id =:studyCenterId', [':studyCenterId' => $params['studyCenterId']]);
        }
        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findByStudyCenterId($study_center_id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studyCenterId' => $study_center_id], $params));
    }  

   public static function getRemark($study_center_id)
   {
        $query = StudyCenterNotification::find();
    
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
            'pageSize' => 10,
            ],
        ]);
        
        $query->andFilterWhere([
            'study_center_id' => $study_center_id,         
        ]); 
        return $dataProvider;
    }
}
