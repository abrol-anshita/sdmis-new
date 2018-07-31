<?php

namespace common\models;

use Yii;
use common\models\base\CourseMedium as BaseCourseMedium;
use common\components\caching\base\Cache as BaseCache;

/**
 * This is the model class for table "course_medium".
 *
 * @property int $course_code
 * @property int $medium_code
 * @property int $is_active
 * @property int $is_deleted
 * @property int $created_on
 * @property int $created_by
 * @property int $modified_on
 * @property int $modified_by
 *
 * @property Course $courseCode
 * @property User $createdBy
 * @property Medium $mediumCode
 * @property User $modifiedBy
 */
class CourseMedium extends BaseCourseMedium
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
            ]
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

        if (isset($params['courseCode'])) {
            $modelAQ->andWhere($tableName.'.course_code =:courseCode', [':courseCode' => $params['courseCode']]);
        }
        
        if (isset($params['mediumCode'])) {
            $modelAQ->andWhere($tableName.'.medium_code =:mediumCode', [':mediumCode' => $params['mediumCode']]);
        }
        
        if(isset($params['joinWithMedium']) && in_array($params['joinWithMedium'], ['innerJoin', 'leftJoin', 'rightJoin'])) {
            $modelAQ->{$params['joinWithMedium']}('medium', 'medium.code = course_medium.medium_code');
        }
        if(isset($params['isActive'])) {
            $modelAQ->andWhere($tableName.'.is_active =:isActive', [':isActive' => $params['isActive']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }
    
    public static function findByCourseCode($courseCode, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['courseCode' => $courseCode], $params));
    }
    
    public static function findByMediumCode($mediumCode, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['mediumCode' => $mediumCode], $params));
    }
    
    public static function findByKeys($params = [])
    {
        return self::findByParams($params);
    }
    
    public static function getMediumDropdown($courseCode = NULL)
    {
        $params = [
            'selectCols' => 'course_medium.*, medium.code, medium.name',
            'joinWithMedium' => 'leftJoin',
            'isActive' => 1,
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
            'orderBy' => ['medium.name' => SORT_ASC],
        ];
        if(isset($courseCode)){
            $params ['courseCode'] = $courseCode;
        }
        $cache = new BaseCache();
        $cache->key = self::className() . '-' . md5(base64_encode(serialize($params)));
        if (!$cache->exists()) {
            $mediumModel = self::findByParams($params);
            $list = [];
            if ($mediumModel !== NULL) {
                foreach ($mediumModel as $value) {
                    $list[$value['code']] = $value['name'];
                }
            }
            $cache->set(base64_encode(serialize($list)));
	}else {
            $list = unserialize(base64_decode($cache->get()));
	}
       
        return $list;
       
    }
}
