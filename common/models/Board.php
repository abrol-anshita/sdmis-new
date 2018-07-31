<?php

namespace common\models;

use Yii;
use common\models\base\Board as BaseBoard;
use common\components\caching\base\Cache as BaseCache;

/**
 * Description of Board
 *
 * @author Azam
 */
class Board extends BaseBoard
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
            \components\behaviors\GuidBehavior::className()
        ];
    }
    
    public function afterSave($insert, $changedAttributes) 
    {
        $cache = new BaseCache();
        $cache->key = self::className();
        if ($cache->exists()) {
            $cache->delete();
	}
        return parent::afterSave($insert, $changedAttributes);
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

        if (isset($params['code'])) {
            $modelAQ->andWhere($tableName.'.code =:code', [':code' => $params['code']]);
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName.'.guid =:guid', [':guid' => $params['guid']]);
        }
        $modelAQ->orderBy(['board.name' => (isset($params['sort']) ? $params['sort'] : SORT_ASC)]);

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
    
    public static function findByCode($code, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['code' => $code], $params));
    }
    
    public static function getBoardDropdown($code = NULL)
    {
        $cache = new BaseCache();
	$cache->key = self::className();
        if (!$cache->exists()) {
            $boards = self::findByParams([
                'isDeleted' => caching\ModelCache::IS_DELETED_NO,
                'status' => caching\ModelCache::IS_ACTIVE_YES,
                'resultCount' => caching\ModelCache::RETURN_ALL,
                'code' => $code,
            ]);

            $board = [];
            foreach($boards as $list) {
                $board[$list['code']] = $list['name'];
            }
            $cache->set(base64_encode(serialize($board)));
	}else {
		$board = unserialize(base64_decode($cache->get()));
	}
        return $board;
    }
    
    public static function getName($code, $params = [])
    {
        $data = self::findByCode($code);
        if(!empty($data)){
            return $data['name'];
        }
        return 'Invalid Value';
    }
    
}
