<?php

namespace common\models;

use Yii;
use common\models\base\Subject as BaseSubject;
use common\components\caching\base\Cache as BaseCache;

/**
 * Description of Subject
 *
 * @author Azam
 */
class Subject extends BaseSubject
{

    const IS_PRACTICAL_NO = 0;
    const IS_PRACTICAL_YES = 1;
    const IS_ON_DEMAND_NO = 0;
    const IS_ON_DEMAND_YES = 1;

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

        if(isset($params['onDemand'])){
            $modelAQ->andWhere($tableName.'.on_demand =:onDemand', [':onDemand' => $params['onDemand']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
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

    public static function getSubjectDropdown($courseCode = NULL, $options = [])
    {
        $params = [
            'isDeleted' => caching\ModelCache::IS_DELETED_NO,
            'status' => caching\ModelCache::IS_ACTIVE_YES,
            'resultCount' => caching\ModelCache::RETURN_ALL
        ];
        if(!empty($courseCode)){
            $params['courseCode'] = $courseCode;
        }
        if(isset($options['onDemand'])){
            $params['onDemand'] = $options['onDemand'];
        }
        $cache = new BaseCache();
        $cache->key = self::className() . '-' . md5(base64_encode(serialize($params)));
        
        if (!$cache->exists()) {
            $subjects = self::findByParams($params);
            $subjectArr = [];
            foreach($subjects as $list) {
                $subjectArr[$list['code']] = $list['name']. '-'.$list['code'];
            }
            $cache->set(base64_encode(serialize($subjectArr)));
	}else {
            $subjectArr = unserialize(base64_decode($cache->get()));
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
