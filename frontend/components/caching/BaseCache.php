<?php

namespace frontend\components\caching;

use common\components\caching\base\Cache as Cache;
use Yii;

/**
 * Description of BaseCache
 *
 * @author Pawan Kumar
 */
class BaseCache extends Cache
{

    public $cacheKeyPrefix;

    public function __construct($key = NULL, $params = [])
    {
        if (isset($params['forceCache']) && $params['forceCache']) {
            $this->enableForceCache();
        }

        if ($this->enableCaching && !empty($params['cacheTime']) && $params['cacheTime'] > 0) {
            $this->cachePeriod = (int) $params['cacheTime'];
        }
        
        $this->generateKey($key);
        
        parent::__construct();
    }

    public function generateKey($key)
    {
        $generateKey = is_array($key) ? md5(base64_encode(serialize($key))) : md5($key);
        $this->key = $this->cacheKeyPrefix . $generateKey;
    }

    public function enableForceCache()
    {
        $this->enableCaching = TRUE;
    }

    public function get()
    {
        if ($this->enableCaching) {
            if (($data = parent::get())) {
                return unserialize(base64_decode($data));
            }
        }

        return false;
    }

    public function set($data)
    {
        if ($this->enableCaching) {
            return parent::set(base64_encode(serialize($data)));
        }
        return true;
    }

}
