<?php

namespace common\models;

use Yii;
use common\models\base\Board as BaseBoard;

/**
 * Description of Board
 *
 * @author Azam
 */
class Board extends BaseBoard
{
    const NIOS_BOARD_CODE = 9901;
    const CBSE_BOARD_CODE = 9902;
    const ALLOW_FILTER_YES = 1;
    const ALLOW_FILTER_NO = 0;
    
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
                'attributes' => ['name','code','is_filter','toc_min_year_limit','toc_max_year_limit','toc_subjects_limit','is_active','is_deleted']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'name' => 'cleanEncodeUTF8',
                        'code' => 'cleanEncodeUTF8',
                        'is_filter' => 'cleanEncodeUTF8',
                        'toc_min_year_limit' => 'cleanEncodeUTF8',
                        'toc_max_year_limit' => 'cleanEncodeUTF8',
                        'toc_subjects_limit' => 'cleanEncodeUTF8',
                        'is_active' => 'cleanEncodeUTF8',
                        'is_deleted' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'name' => 'cleanEncodeUTF8',
                        'code' => 'cleanEncodeUTF8',
                        'is_filter' => 'cleanEncodeUTF8',
                        'toc_min_year_limit' => 'cleanEncodeUTF8',
                        'toc_max_year_limit' => 'cleanEncodeUTF8',
                        'toc_subjects_limit' => 'cleanEncodeUTF8',
                        'is_active' => 'cleanEncodeUTF8',
                        'is_deleted' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
            \components\behaviors\GuidBehavior::className()
        ];
    }
    
    public function afterSave($insert, $changedAttributes)
    {
        (new caching\ModelCache(self::className(), ['forceCache' => true]))->removeModelCache();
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
        
        if (isset($params['isFilter'])) {
            $modelAQ->andWhere($tableName.'.is_filter =:isFilter', [':isFilter' => $params['isFilter']]);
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
    
    public static function getBoardDropdown($code = NULL, $params =[])
    {
        $queryParams = [
            'isDeleted' => caching\ModelCache::IS_DELETED_NO,
            'status' => caching\ModelCache::IS_ACTIVE_YES,
            'resultCount' => caching\ModelCache::RETURN_ALL,
            'code' => $code,
            'forceCache' => true
        ];


        $boards = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));

        $board = [];
        foreach ($boards as $list) {
            $board[$list['code']] = $list['name'];
        }
        return $board;
    }

    public static function getName($code, $params = [])
    {
        if(empty($code)){
            return '';
        }
        $data = self::findByCode($code);
        if(!empty($data)){
            return $data['name'];
        }
        return '';
    }
    
}
