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
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasSubAdminRole() 
                && !Yii::$app->user->hasAccountantRole() && !Yii::$app->user->hasAccountsMakerRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        $searchModel = new TransactionSearch;
        $searchModel->status = Transaction::TYPE_STATUS_PAID;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
        
        $processRefundForm = new ProcessRefundForm;
        $processRefundForm->scenario = ProcessRefundForm::SCENARIO_INITIATE_REFUND;
        
        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
                    'processRefundForm' => $processRefundForm
        ]);
    }
    
    public function actionInitiate()
    {
        $model = new ProcessRefundForm;
        $model->scenario = ProcessRefundForm::SCENARIO_INITIATE_REFUND;
        
        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Transaction refund initiated successfully.');
                return $this->redirect(Yii::$app->request->referrer);
            }
            
            $this->setErrorMessage('Transaction refund initiation failed.');
            return $this->redirect(Yii::$app->request->referrer);
        }
    }
    
    public function actionSummary()
    {
        if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasAccountsMakerRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        $searchModel = new TransactionSearch;
        $dataProvider = $searchModel->refundSearch(\Yii::$app->request->queryParams);
        
        $processRefundForm = new ProcessRefundForm;
        $processRefundForm->setScenario(ProcessRefundForm::SCENARIO_PROCESS_REFUND);
        
        return $this->render('summary', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
                    'processRefundForm' => $processRefundForm
        ]);
    }
    
    public function actionProcess()
    {
        if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasAccountsMakerRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        $model = new ProcessRefundForm;
        $model->scenario = ProcessRefundForm::SCENARIO_PROCESS_REFUND;
        
        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->processRefund()) {
                $this->setSuccessMessage('Transaction refund processed successfully.');
                return $this->redirect(Yii::$app->request->referrer);
            }
            
            $this->setErrorMessage('Transaction process refund failed.');
            return $this->redirect(Yii::$app->request->referrer);
        }
    }
}
