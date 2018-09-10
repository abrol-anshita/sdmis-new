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
        
        if (isset($params['eserviceId'])) {
            $modelAQ->andWhere($tableName.'.eservice_id =:eserviceId', [':eserviceId' => $params['eserviceId']]);
        }
        
        if (isset($params['joinEServiceDetail'])) {
            $modelAQ->innerJoin('eservice', 'eservice_detail.eservice_id = eservice.id');
            $modelAQ->andWhere('eservice_detail.with_effect_date >=:withEffectDate', [':withEffectDate' => date('Y-m-d')]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }
    
     public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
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
    
    public static function getAllEservices($params = [])
    {
        $queryParams = [
            'selectCols' => [
                'title', 'eservice.id', 'eservice_detail.fee'
            ],
            'status' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
            'isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO,
            'resultCount' => 'all',
            'joinEServiceDetail' => TRUE
        ];
        $eservices = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        return $eservices;
    }
}
