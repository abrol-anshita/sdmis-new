<?php

namespace common\models;

use Yii;
use common\models\base\Medium as BaseMedium;

/**
 * Description of Medium
 *
 * @author Azam
 */
class Medium extends BaseMedium
{
    const HINDI = 1;
    const ENGLISH = 2;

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
                'attributes' => ['name','code']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'name' => 'cleanEncodeUTF8',
                        'code' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'name' => 'cleanEncodeUTF8',
                        'code' => 'cleanEncodeUTF8',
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
        } else {
            $modelAQ->select($tableName . '.*');
        }

        if (isset($params['code'])) {
            if(is_array($params['code'])){
                $modelAQ->andWhere(['IN', $tableName . '.code', $params['code']]);
            } else {
                $modelAQ->andWhere($tableName . '.code =:code', [':code' => $params['code']]);
            }
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName . '.guid =:guid', [':guid' => $params['guid']]);
        }
        
        // if (isset($params['courseCode'])) {
        //     $modelAQ->andWhere($tableName.'.course_code =:courseCode', [':courseCode' => $params['courseCode']]);
        // }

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

    public static function findByCode($code, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['code' => $code], $params));
    }

    public static function findByGuid($guid, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }

    public static function getMediumList($params = [])
    {
        return self::findByParams($params);
    }

    public static function getStudyMediumDropdown($courseCode = NULL, $params = [])
    {
        $queryParams = [
            'selectCols' => [
                'medium.code',
                'medium.name'
            ],
            'status' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
            'isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO,
            'resultCount' => 'all',
            'forceCache' => true
        ];
        if (!empty($courseCode)) {
            $queryParams['courseCode'] = $courseCode;
        }
        $mediumModel = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        $list = [];
        if ($mediumModel !== NULL) {
            foreach ($mediumModel as $value) {
                $list[$value['code']] = $value['name'];
            }
        }

        return $list;
    }

    public static function getName($code, $params = [])
    {
        $data = self::findByCode($code, $params);
        if (!empty($data)) {
            return $data['name'];
        }
        return 'Invalid Value';
    }

    public static function getMediumCodeByName($mediumName)
    {
        $data = self::find()->where('name LIKE :query')
            ->addParams([':query' => '%' . $mediumName . '%'])->one();
        if (!empty($data)) {
            return $data['code'];
        }
        return '';
    }
}
