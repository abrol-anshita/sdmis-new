<?php

namespace backend\controllers;

use Yii;
use common\models\Transaction;
use common\models\search\TransactionSearch;
use backend\models\refund\ProcessRefundForm;

/**
 * Description of RefundController
 *
 * @author Nitish
 */
class RefundController extends AdminController
{
    public function actionIndex()
    {
        $searchModel = new TransactionSearch;
        $processRefundForm = new ProcessRefundForm;
        $searchModel->status = Transaction::TYPE_STATUS_PAID;
        
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
        
        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
                    'processRefundForm' => $processRefundForm
        ]);
    }
    
    public function actionProcess()
    {
        $model = new ProcessRefundForm;
        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->save()) {
                $this->setSuccessMessage('Transaction refund initiated successfully.');
                return $this->redirect(Yii::$app->request->referrer);
            }
        }
    }
    
    public function actionSummary()
    {
        $searchModel = new TransactionSearch;
        $dataProvider = $searchModel->refundSearch(\Yii::$app->request->queryParams);
        return $this->render('summary', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
        ]);
    }
}
