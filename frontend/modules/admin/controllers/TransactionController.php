<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace frontend\modules\admin\controllers;

use Yii;

/**
 * Description of TransactionController
 *
 * @author Pawan Kumar
 */
class TransactionController extends AdminController
{

    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasAccountantRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        $response = [];
        if (Yii::$app->request->isPost) {
            $txnId = Yii::$app->request->post('txnid');
            $method = Yii::$app->request->post('method');
            if (empty($txnId) || empty($method)) {
                $this->setErrorMessage('Transaction Id or payment method cannot be empty.');
                return $this->redirect(\yii\helpers\Url::toRoute(['transaction/index']));
            }

            $payu = new \components\PayuMoney(['paymentMethod' => $method]);
            $payu->verifyPayment($txnId);
            $response = $payu->response;
        }

        return $this->render('index', [
                    'transaction' => $response
        ]);
    }

}
