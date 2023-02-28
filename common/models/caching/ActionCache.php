<?php

namespace common\models\caching;
use common\components\caching\base\Cache as BaseCache;
use Yii;

/**
 * Description of ActionCache
 *
 * @author Amit Handa
 */
class ActionCache extends BaseCache
{
    public function __construct($params, $enableCaching = false)
    {
        //generating a new key for the cache
        $this->key = md5(base64_encode(serialize($params)));

        if (isset($params['forceCache']) && $params['forceCache']) {
            $this->enableCaching = true;
        }

        if ($this->enableCaching && !empty($params['cacheTime']) && $params['cacheTime'] > 0) {
            $this->cachePeriod = (int) $params['cacheTime'];
        }

        parent::__construct();
    }

    public function setData($data)
    {
        $this->set($data);
    }
}