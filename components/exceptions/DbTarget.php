<?php

namespace components\exceptions;

/**
 * Description of DbTarget
 *
 * @author rohit
 */
class DbTarget extends \yii\log\DbTarget
{
    public function getMessagePrefix($message)
    {
        $applicationArea = \Yii::$app->id;
        
        return "[$applicationArea]" . parent::getMessagePrefix($message);
    }
}
