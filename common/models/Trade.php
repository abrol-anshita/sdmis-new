<?php

namespace common\models;

use Yii;
use common\models\base\Trade as BaseTrade;

/**
 * Description of Trade
 *
 * @author Nitish Mallick
 */
class Trade extends BaseTrade
{

    const TRADE_GROUP_ITI = 1;
    const TRADE_GROUP_ARMY = 2;
    const TRADE_GROUP_AIRFORCE = 3;
    const TRADE_GROUP_NAVY = 4;
    
    private static function findByParams($params = [])
    {
        $modelAQ = self::find();
        $tableName = self::tableName();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        else {
            $modelAQ->select($tableName . '.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName . '.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName . '.guid =:guid', [':guid' => $params['guid']]);
        }
        
        if (isset($params['courseCode'])) {
            $modelAQ->andWhere($tableName . '.course_code =:courseCode', [':courseCode' => $params['courseCode']]);
        }
        
        if (isset($params['tradeGroup'])) {
            $modelAQ->andWhere($tableName . '.trade_group =:tradeGroup', [':tradeGroup' => $params['tradeGroup']]);
        }

        // echo $modelAQ->createCommand()->rawSql; die;

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    /***
     * Get all data from table
     */
    public static function getAll($params = [])
    {
        $queryParams = \yii\helpers\ArrayHelper::merge([
            'resultCount' => 'all',
        ],$params);
        return self::findByParams($queryParams);
    }

    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public static function getTradeDropdown($courseCode = NULL, $params = [])
    {
        $queryparams = [
            'resultCount' => caching\ModelCache::RETURN_ALL
        ];
        if(!empty($courseCode)){
            $queryparams['courseCode'] = $courseCode;
        }
        $tradeModels = self::findByParams(\yii\helpers\ArrayHelper::merge($queryparams, $params));
        if (empty($tradeModels)) {
            return [];
        }
        return \yii\helpers\ArrayHelper::map($tradeModels, 'id', 'name');
    }
    
    public static function tradeMapping(){
        return[
        Student::SPECIAL_CATEGORY_AGNIVEER_ID_ARMY => self::TRADE_GROUP_ARMY,
        Student::SPECIAL_CATEGORY_AGNIVEER_ID_AIRFORCE => self::TRADE_GROUP_AIRFORCE,
        Student::SPECIAL_CATEGORY_AGNIVEER_ID_NAVY => self::TRADE_GROUP_NAVY
        ];
    }

    public static function getNameById($id)
    {
        if (empty($id)) {
        return '';
        }
        $data = self::findById($id, []);
        if(!empty($data)){
            return $data['name'];
        }
        return '';
    }

}
