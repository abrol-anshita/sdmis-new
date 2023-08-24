<?php
namespace common\components\rbac;

use Yii;

class Permission extends Item
{
  /**
     * {@inheritdoc}
     */
    public $type = Item::TYPE_PERMISSION;
  
}