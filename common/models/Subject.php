<?php

namespace common\models;

use Yii;
use common\models\base\Subject as BaseSubject;

/**
 * Description of Subject
 *
 * @author Azam
 */
class Subject extends BaseSubject
{

    const IS_PRACTICAL_NO = 0;
    const IS_PRACTICAL_YES = 1;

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
        
        if(isset($params['courseCode'])){
            $modelAQ->andWhere($tableName.'.course_code =:courseCode', [':courseCode' => $params['courseCode']]);
        }

        return (new caching\ModelCache)->getOrSetByParams($modelAQ, $params);
    }
    
    public static function findByCode($code, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['code' => $code], $params));
    }

    public static function findByGuid($guid, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }
    
    public static function findByCourseCode($courseCode, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['courseCode' => $courseCode], $params));
    }

    public static function getSubjectDropdown($course = NULL)
    {
        $subjects = self::findByParams([
            'isDeleted' => caching\ModelCache::IS_DELETED_NO,
            'status' => caching\ModelCache::IS_ACTIVE_YES,
            'resultCount' => caching\ModelCache::RETURN_ALL,
            'courseCode' => $course
        ]);
        
        $subjectArr = [];
        foreach($subjects as $list) {
            $subjectArr[$list['code']] = $list['name']. '-'.$list['code'];
        }
        
        return $subjectArr;
    }
    
    public static function getName($code)
    {
        $data = self::findByCode($code);
        if(!empty($data)){
            return $data['name'];
        }
        return '';
    }
}
