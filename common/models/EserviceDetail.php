<?php

namespace common\models;

use Yii;
use common\models\base\EserviceDetail as BaseEserviceDetail;


class EserviceDetail extends BaseEserviceDetail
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
                'attributes' => ['eservice_id','with_effect_date','fee','international_fee']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'eservice_id' => 'cleanEncodeUTF8',
                        'with_effect_date' => 'cleanEncodeUTF8',
                        'fee' => 'cleanEncodeUTF8',
                        'international_fee' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'eservice_id' => 'cleanEncodeUTF8',
                        'with_effect_date' => 'cleanEncodeUTF8',
                        'fee' => 'cleanEncodeUTF8',
                        'international_fee' => 'cleanEncodeUTF8',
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

         if (isset($params['id'])) {
            $modelAQ->andWhere($tableName.'.id =:id', [':id' => $params['id']]);
        }
        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName.'.guid =:guid', [':guid' => $params['guid']]);
        }
        
        if (isset($params['eserviceId'])) {
            $modelAQ->andWhere($tableName.'.eservice_id =:eserviceId', [':eserviceId' => $params['eserviceId']]);
        }
        
        if (isset($params['joinEServiceDetail'])) {
            $modelAQ->innerJoin('eservice', 'eservice_detail.eservice_id = eservice.id');
            $modelAQ->andWhere('eservice_detail.with_effect_date <=:withEffectDate', [':withEffectDate' => date('Y-m-d')]);
            $modelAQ->orderBy('eservice_detail.with_effect_date desc');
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
    
    public static function findByEserviceId($eserviceId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['eserviceId' => $eserviceId], $params));
    }
    
    public function beforeSave($insert)
    {
        $this->with_effect_date = date('Y-m-d', strtotime($this->with_effect_date));
        return parent::beforeSave($insert);
    }
    
     public function afterFind()
    {
        $this->with_effect_date = date('d-m-Y', strtotime($this->with_effect_date));
        return parent::afterFind();
    }
}
