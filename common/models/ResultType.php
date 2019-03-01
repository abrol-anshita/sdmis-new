<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace common\models;

use Yii;
use common\models\base\ResultType as BaseResultType;

/**
 * Description of ResultType
 *
 * @author Pawan Kumar
 */
class ResultType extends BaseResultType
{
    
    const TYPE_PASS = 1;
    const TYPE_IMPROVEMENT = 2;
    const TYPE_FAIL = 3;
    const TYPE_ABSENT = 4;
    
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
            \components\behaviors\GuidBehavior::className()
        ];
    }
    
    public static function getTypeArray($key = null)
    {
        $typeArr = [
            self::TYPE_PASS => 'Pass',
            self::TYPE_FAIL => 'Fail',
            self::TYPE_IMPROVEMENT => 'Improvement',
            self::TYPE_ABSENT => 'Absent'
        ];

        return ($key !== null) ? $typeArr[$key] : $typeArr;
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
        
        if (isset($params['type'])) {
            $modelAQ->andWhere($tableName.'.type =:type', [':type' => $params['type']]);
        }
        
        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }
    
    public static function findById($id, $params =[])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }
    
    public static function findByGuid($guid, $params =[])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }
    
    public static function findByType($type, $params =[])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['type' => $type, 'resultCount' => caching\ModelCache::RETURN_ALL], $params));
    }
}
