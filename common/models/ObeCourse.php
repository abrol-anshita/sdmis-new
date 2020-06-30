<?php

namespace common\models;

use Yii;
use common\models\base\ObeCourse as BaseObeCourse;

/**
 * Description of ObeCourse
 *
 * @author Nitish Mallick
 */
class ObeCourse extends BaseObeCourse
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
                'attributes' => ['name']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'name' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'name' => 'cleanEncodeUTF8',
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

        if (isset($params['code'])) {
            $modelAQ->andWhere($tableName.'.code =:code', [':code' => $params['code']]);
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName.'.guid =:guid', [':guid' => $params['guid']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findByGuid($guid, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }

    public static function findByLevel($level, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['level' => $level], $params));
    }

    public static function getLevelDropdown($params = [])
    {
        $courses = self::findByParams([
            'isDeleted' => caching\ModelCache::IS_DELETED_NO,
            'status' => caching\ModelCache::IS_ACTIVE_YES,
            'resultCount' => caching\ModelCache::RETURN_ALL
        ]);
        
        $course = [];
        foreach($courses as $list) {
            $course[$list['level']] = $list['level'];
        }
        
        return $course;
    }
    
    public static function getCoursesList($params = [])
    {
        return self::findByParams($params);
    }
    
    public static function getNameByCode($code)
    {
        $data = self::findByCode($code, []);
        if(!empty($data)){
            return $data['name'];
        }
        return '';
    }
    
    public static function getCourseCodeByName($courseName)
    {
        $data = self::find()->where('name LIKE :query')
                ->addParams([':query'=> '%'.$courseName.'%'])->one();
        if(!empty($data)){
            return $data['code'];
        }
        return '';
    }
}
