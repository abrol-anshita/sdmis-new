<?php

namespace components\behaviors;

use yii\db\ActiveRecord;

/**
 * Description of ModelCacheBehavior
 *
 * @author Pawan Kumar
 */
class ModelCacheBehavior extends \yii\base\Behavior
{

    public function events()
    {
        return [
            ActiveRecord::EVENT_AFTER_INSERT => 'afterInsert',
            ActiveRecord::EVENT_AFTER_UPDATE => 'afterUpdate',
        ];
    }

    public function afterInsert()
    {
        (new \common\models\caching\ModelCache($this->owner->className(), ['forceCache' => TRUE]))->removeModelCache();
    }

    public function afterUpdate()
    {
        (new \common\models\caching\ModelCache($this->owner->className(), ['forceCache' => TRUE]))->removeModelCache();
    }
}
