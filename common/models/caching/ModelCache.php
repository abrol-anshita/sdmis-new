<?php

namespace common\models\caching;

use Yii;

/**
 * Description of ModelCache
 *
 * @author Pawan Kumar
 */
class ModelCache
{
    const RETURN_TYPE_OBJECT = 'object';
    const RETURN_ALL = 'all';
    const RETURN_ONE = 'one';
    
    const IS_ACTIVE_YES = 1;
    const IS_ACTIVE_NO = 0;
    
    const IS_DELETED_YES = 1;
    const IS_DELETED_NO = 0;

    public $enableCaching = FALSE;

    public function getOrSetByParams($modelAQ, $params = [])
    {  
        $class = $modelAQ->modelClass;
        $tableName = $class::tableName();
        
        if (isset($params['status'])) {
            $modelAQ->andWhere($tableName.'.is_active = :status', [':status' => $params['status']]);
        }

        if (isset($params['isDeleted'])) {
            $modelAQ->andWhere($tableName.'.is_deleted = :isDeleted', [':isDeleted' => $params['isDeleted']]);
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

        // result format : array or object
        if (!isset($params['resultFormat']) || $params['resultFormat'] != self::RETURN_TYPE_OBJECT) {
            $modelAQ->asArray();
        }

        if (isset($params['returnAll']) && $params['returnAll']) {
            $returnAllOrOne = self::RETURN_ALL;
        }
        else {
            $returnAllOrOne = (isset($params['resultCount']) && $params['resultCount'] == self::RETURN_ALL) ? self::RETURN_ALL : self::RETURN_ONE;
        }

        if ((isset($params['checkExists']) && $params['checkExists']) || (isset($params['existOnly']) && $params['existOnly']) || (isset($params['exists']) && $params['exists'])) {
            $returnAllOrOne = 'exists';
        }

        if ((isset($params['countOnly']) && $params['countOnly']) || (isset($params['count']) && $params['count'])) {
            $returnAllOrOne = 'count';
        }

        return $this->getOrSet($modelAQ, $returnAllOrOne);
    }

    public function getOrSet($modelAQ, $returnAllOrOne = 'all')
    {
        if ($this->enableCaching) {
            if (!$this->exists()) {
                $data = $modelAQ->{$returnAllOrOne}();
                $this->set(base64_encode(serialize($data)));
            }
            else {
                $data = unserialize(base64_decode($this->get()));
            }
        }
        else {
            $data = $modelAQ->{$returnAllOrOne}();
        }

        return $data;
    }

}
