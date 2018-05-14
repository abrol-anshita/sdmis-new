<?php

namespace components\exceptions;

/**
 * Description of LogException
 *
 * @author Pawan Kumar
 */
class LogException extends \yii\base\UserException
{
    public function __construct($message = "", $code = 0, \Exception $previous = null, $category = null)
    {
        if ($category !== null) {
            \Yii::error($message, $category);
            throw new \Exception($message);
        }
        
        parent::__construct($message, $code, $previous);
    }
}

