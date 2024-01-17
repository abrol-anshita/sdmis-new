<?php
namespace common\components\rbac;

use Yii;
use yii\rbac\Item As BaseItem;


class Item extends BaseItem
{

    public $guid;
    public $is_system;
    public $is_end_user_role;
    public $createdOn;
    public $modifiedOn;

}