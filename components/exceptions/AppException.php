<?php

namespace components\exceptions;

/**
 * Description of AppException
 *
 * @author Pawan Kumar
 */
class AppException extends \yii\base\UserException
{
    public function __construct($message = "", $httpCode = 0, $code = 0, \Exception $previous = null, $payTmaLateFee = false, $heading = '')
    {
        if($payTmaLateFee){
            \Yii::$app->session->setFlash('showPayButton', true);
        }
        if(!empty($heading)){
            \Yii::$app->session->setFlash('exceptionHeadingTitle', $heading);
        }
        if ($httpCode > 0) {
            throw new \yii\web\HttpException($httpCode, $message, $code, $previous);
        }
        else {
            parent::__construct($message, $code, $previous);
        }
    }
}
