<?php

namespace common\models;

use Yii;
use common\models\base\CourseMedium as BaseCourseMedium;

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

        return (new caching\ModelCache)->getOrSetByParams($modelAQ, $params);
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
        
        $mediumModel =  self::find()
                ->select('course_medium.*, medium.code, medium.name')
                ->leftJoin('medium', 'medium.code = course_medium.medium_code')
                ->where('course_medium.course_code=:courseCode', [':courseCode' => $courseCode])
                ->orderBy(['medium.name' => SORT_ASC])
                ->asArray()
                ->all();
        $list = [];
        if ($mediumModel !== NULL) {
            foreach ($mediumModel as $value) {
                $list[$value['code']] = $value['name'];
            }
        }
       
        return $list;
       
    }
}
