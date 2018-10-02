<?php

namespace frontend\controllers;

use Yii;
use components\Security;

/**
 * Description of SearchController
 *
 * @author Pawan Kumar
 */
class SearchController extends AppController
{

    public function actionIndex()
    {
        $model = new \frontend\models\HallTicketForm;
        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->validate()) {
                $studentHallTicket = $model->search(); 
                if (!empty($studentHallTicket)) {
                    if ($model->type == \frontend\models\HallTicketForm::TYPE_THEORY) {
                        $this->layout = FALSE;
                        return $this->render('hall-ticket', [
                                    'student' => $studentHallTicket
                        ]);
                    }
                    else {
                        $this->layout = FALSE;
                        return $this->render('practical-hall-ticket', [
                                    'student' => $studentHallTicket
                        ]);
                    }
                } 
                else {
                    $this->setErrorMessage("Sorry, This enrollment number record doesn't exist.");
                }
            }
        }
        return $this->render('index', [
                    'model' => $model
        ]);
    }
    
    public function actionQrcode($params)
    {
        if(empty($params)){
            return;
        }
        $text = "";
        $decrypt = Security::decrypt(Yii::$app->params['hashKey'], $params);
        $params = $decrypt->getData();
        $getParams = unserialize($params);
        
        foreach ($getParams as $key => $value) {
            $text .= "{$key}={$value}|";
        }
        $encrypt = Security::encrypt(Yii::$app->params['hashKey'], $text);
        $text = $encrypt->getData();
        $qrcode = Yii::$app->get('qrcode');
        Yii::$app->response->format = \yii\web\Response::FORMAT_RAW;
        Yii::$app->response->headers->add('Content-Type', $qrcode->getContentType());

        return $qrcode
            ->setText($text)
            ->setSize(130)
            ->setMargin(5)
            ->writeString();
    }

}
