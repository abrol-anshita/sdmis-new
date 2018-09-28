<?php

namespace common\models\caching;

use Yii;
use common\components\caching\base\Cache as BaseCache;
/**
 * Description of ModelCache
 *
 * @author Pawan Kumar
 */
class ModelCache extends BaseCache
{
    const RETURN_TYPE_OBJECT = 'object';
    const RETURN_ALL = 'all';
    const RETURN_ONE = 'one';
    
    const IS_ACTIVE_YES = 1;
    const IS_ACTIVE_NO = 0;
    
    const IS_DELETED_YES = 1;
    const IS_DELETED_NO = 0;

    public $enableCaching = FALSE;
    
    public function __construct($className, $params, $enableCaching = false)
    {
        //generating a new key for the cache
        $name = (new \ReflectionClass($className))->getShortName();
        $this->key = $name . '__' . md5(base64_encode(serialize($params)));

        //only enable caching for frontend sites
        if (Yii::$app->id == 'app-frontend') {
            $this->enableCaching = Yii::$app->request->isGet;

            //force enable cache
            $this->enableCaching = $enableCaching === true ? $enableCaching : $this->enableCaching;
        }

        if (isset($params['forceCache']) && $params['forceCache']) {
            $this->enableCaching = true;
        }

        if ($this->enableCaching && !empty($params['cacheTime']) && $params['cacheTime'] > 0) {
            $this->cachePeriod = (int) $params['cacheTime'];
        }

        parent::__construct();
    }

    public function getOrSetByParams($modelAQ, $params = [])
    {  
        $class = $modelAQ->modelClass;
        $tableName = $class::tableName();
        
        if (isset($params['status'])) {
            $modelAQ->andWhere($tableName.'.is_active = :status', [':status' => $params['status']]);
        }

        if (isset($params['isDeleted'])) {
            $modelAQ->andWhere($tableName.'.is_deleted = :isDeleted OR is_deleted IS NULL', [':isDeleted' => $params['isDeleted']]);
        }
        
        if (isset($params['offset']) && $params['offset'] >= 0) {
            $modelAQ->offset($params['offset']);
        }

        if (isset($params['limit']) && $params['limit'] > 0) {
            $modelAQ->limit($params['limit']);
        }

        // sort order
        if (!empty($params['orderBy'])) {
            if (is_array($params['orderBy'])) {
                $modelAQ->orderBy($params['orderBy']);
            }
            else {
                if (isset($params['orderDirection'])) {
                    $modelAQ->orderBy([$params['orderBy'] => $params['orderDirection']]);
                }
                else {
                    $modelAQ->orderBy([$params['orderBy'] => SORT_ASC]);
                }
            }
        }

        // having clause
        if (isset($params['having'])) {
            $modelAQ->having($params['having']);
        }
        
        if (isset($params['groupBy'])) {
            $modelAQ->groupBy($params['groupBy']);
        }

        // result format : array or object
        if (!isset($params['resultFormat']) || $params['resultFormat'] != self::RETURN_TYPE_OBJECT) {
            $modelAQ->asArray();
        }

        $returnAllOrOne = (isset($params['resultCount']) && $params['resultCount'] == self::RETURN_ALL) ? self::RETURN_ALL : self::RETURN_ONE;

        if (isset($params['existOnly']) && $params['existOnly']) {
            $returnAllOrOne = 'exists';
        }

        if (isset($params['countOnly']) && $params['countOnly']) {
            $returnAllOrOne = 'count';
        }
        
        if(isset($params['forceCache']) && $params['forceCache'] === FALSE) {
            $this->enableCaching = false;
        }

        //echo $modelAQ->createCommand()->rawSql; die;
        return $this->getOrSet($modelAQ, $returnAllOrOne);
    }

    public function getOrSet($modelAQ, $returnAllOrOne = 'all')
    {
//        if ($this->enableCaching) {
//            if (!$this->exists()) {
//                $data = $modelAQ->{$returnAllOrOne}();
//                $this->set(base64_encode(serialize($data)));
//            }
//            else {
//                $data = unserialize(base64_decode($this->get()));
//            }
//        }
//        else {
            $data = $modelAQ->{$returnAllOrOne}();
       // }
        return $data;
    }

}
