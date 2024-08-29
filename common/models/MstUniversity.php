<?php

namespace common\models;

use Yii;
use common\models\base\MstUniversity as BaseMstUniversity;

class MstUniversity extends BaseMstUniversity
{
    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_on', 'modified_on'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['modified_on']
                ]
            ],
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['name','state_code','parent_id']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'name' => 'cleanEncodeUTF8',
                        'state_code' => 'cleanEncodeUTF8',
                        'parent_id' => 'cleanEncodeUTF8',
                        
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'name' => 'cleanEncodeUTF8',
                        'state_code' => 'cleanEncodeUTF8',
                        'parent_id' => 'cleanEncodeUTF8',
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
            $modelAQ->select($tableName . '.*');
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName.'.guid =:guid', [':guid' => $params['guid']]);
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName . '.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['parentId'])) {
            $modelAQ->andWhere($tableName . '.parent_id =:parentId', [ ':parentId' => $params['parentId']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public static function findByGuid($guid, $params = [])
    {
        return self:: findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }

    public static function getUniversityDropdown($params = [])
        {
            $queryParams = [
                'selectCols' => [
                    'mst_university.id', 'mst_university.name'
                ],
               'status' => caching\ModelCache::IS_ACTIVE_YES,
               'isDeleted' => caching\ModelCache::IS_DELETED_NO,
                'resultCount' => 'all',
                'orderBy' => ['mst_university.name' => SORT_ASC],
            ];
            $universityModel = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
            $list = \yii\helpers\ArrayHelper::map($universityModel, 'id', 'name');
    
            return $list;
        }
}