<?php

namespace frontend\components\caching;

use frontend\components\caching\BaseCache;

/**
 * Description of DashboardCache
 *
 * @author Pawan Kumar
 */
class DashboardCache extends BaseCache
{
    public $cacheKeyPrefix = 'dashboard-';

    public function __construct($key = NULL, $params = [])
    {
        parent::__construct($key, $params);
    }

}
