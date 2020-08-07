<?php

namespace common\components\caching\base;

use Yii;

/**
 * Description of Cache
 *
 * @author Pawan Kumar
 */
class Cache extends \yii\base\Component
{
    const CACHE_30_SECS = 30;
    const CACHE_60_SECS = 60;
    const CACHE_120_SECS = 120;
    const CACHE_300_SECS = 300;
    const CACHE_1000_SECS = 1000;
    const CACHE_FOR_1HR = 3600;
    const CACHE_FOR_1DAY = 86400;

    public $key;
    public $class;
    private $cache;
    protected $cachePeriod = self::CACHE_300_SECS; // 5 min 
    
    protected $enableCaching = false;
    
    public function init()
    {
        $this->cache = Yii::$app->cache;
        parent::init();
    }
    
    public function setCachePeriod($cachePeriod = self::CACHE_1000_SECS)
    {
        $this->cachePeriod = $cachePeriod;
        return $this;
    }
    
    private function setCache($key, $data, $cachePeriodInSecs = 0)
    {
        $cachePeriod = ($cachePeriodInSecs == 0) ? $this->cachePeriod : $cachePeriodInSecs;
        $this->cache->set($key, $data, $cachePeriod);
        return TRUE;
    }

    private function getCache($key)
    {
        return $this->cache->get($key);
    }
    
    private function checkKeyExists($key)
    {
        return $this->cache->exists($key);
    }
    
    private function deleteCache()
    {
        return $this->cache->delete($this->key);
    }
    
    public function exists()
    {
        return $this->checkKeyExists($this->key);
    }
    
    public function get()
    {
        return $this->getCache($this->key);
    }

    public function set($data)
    {
        return $this->setCache($this->key, $data);
    }

    public function delete()
    {
        return $this->deleteCache();
    }
    
    public function getKeys($pattern = '*')
    {
        return $this->cache->keys($pattern);
    }
    
    public function persist()
    {
        return $this->cache->persist($this->key);
    }
    
    public function removeModelCache()
    {
        if ($this->enableCaching) {
            $cacheList = $this->cache->redis->executeCommand("KEYS ". "*". $this->class . "__*");
            if (!empty($cacheList)) {
                foreach ($cacheList as $key) {
                    $this->cache->redis->executeCommand("DEL $key");
                }
            }
        }
        return TRUE;
    }

}
