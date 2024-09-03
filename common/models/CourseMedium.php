<?php

namespace common\models;

use Yii;
use common\models\base\CourseMedium as BaseCourseMedium;

/**
 * Description of CourseMedium
 *
 * @author Pawan Kumar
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
            ],
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['course_code','medium_code']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'course_code' => 'cleanEncodeUTF8',
                        'medium_code' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'course_code' => 'cleanEncodeUTF8',
                        'medium_code' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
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
            'forceCache' => TRUE
        ];

        if (isset($courseCode)) {
            $params ['courseCode'] = $courseCode;
        }

        $mediumModel = self::findByParams($params);
        $list = [];
        if ($mediumModel !== NULL) {
            foreach ($mediumModel as $value) {
                $list[$value['code']] = $value['name'];
            }
        }

        return $list;
    }

}
