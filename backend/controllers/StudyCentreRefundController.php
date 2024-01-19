<?php

namespace backend\controllers;

use Yii;
use backend\controllers\AdminController;
use common\models\OtherTransaction;
use common\models\search\OtherTransactionSearch;
use backend\models\refund\ProcessStudyCentreRefundForm;
use common\models\OtherTransactionRefund;
use common\models\AuthItem;

class StudyCentreRefundController extends AdminController
{
    public function beforeAction($action)
    {
        // if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasSubAdminRole() && !Yii::$app->user->hasAccountantRole() && !Yii::$app->user->hasAccountsMakerRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }
        if (!Yii::$app->user->hasModulePermission(AuthItem::STUDY_CENTRE_REFUND)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        if (!Yii::$app->user->can(AuthItem::STUDY_CENTRE_REFUND_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $searchModel = new OtherTransactionSearch;    
        $searchModel->status = OtherTransaction::TYPE_STATUS_PAID;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        $processRefundForm = new ProcessStudyCentreRefundForm;
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'processRefundForm' => $processRefundForm
        ]);
    }

    public function actionView($guid)
    {
        if (!Yii::$app->user->can(AuthItem::STUDY_CENTRE_REFUND_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $id = Yii::$app->security->validateData($guid, Yii::$app->params['hashKey']);
        $otherTransactionModel = OtherTransaction::findById($id, [
            'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
        ]);

        if(empty($otherTransactionModel)){
            throw new \components\exceptions\AppException("Invalid Transaction");
        }

        $transactionRefundModel = OtherTransactionRefund::findByTransactionId($otherTransactionModel->id, [
            'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
        ]);

        return $this->render('view', [
            'otherTransactionModel' => $otherTransactionModel,
            'transactionRefundModel' => $transactionRefundModel
        ]);
    }

    public function actionSchedule($guid)
    {
        if (!Yii::$app->user->can(AuthItem::STUDY_CENTRE_REFUND_SCHEDULE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $id = Yii::$app->security->validateData($guid, Yii::$app->params['hashKey']);
        $otherTransactionModel = OtherTransaction::findById($id, [
            'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
        ]);

        if(empty($otherTransactionModel)){
            throw new \components\exceptions\AppException("Invalid Transaction");
        }

        try{
            $transactionObj = new OtherTransaction();
            $result = $transactionObj->processScheduler($otherTransactionModel->id, $otherTransactionModel->type);
            if($result == true){
                $this->setSuccessMessage('Transaction has been updated successfully');
            }else{
                $this->setErrorMessage($transactionObj->schedulerJobError);
            }
            
            return $this->redirect(Yii::$app->request->referrer);
        } catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    public function actionInitiate()
    {
        if (!Yii::$app->user->can(AuthItem::STUDY_CENTRE_REFUND_INITIATE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = new ProcessStudyCentreRefundForm;
        $model->scenario = ProcessStudyCentreRefundForm::SCENARIO_INITIATE_REFUND;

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
        // if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasAccountsMakerRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }
        if (!Yii::$app->user->can(AuthItem::STUDY_CENTRE_REFUND_SUMMARY)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $searchModel = new OtherTransactionSearch;
        $dataProvider = $searchModel->refundSearch(\Yii::$app->request->queryParams);

        $processRefundForm = new ProcessStudyCentreRefundForm;
        $processRefundForm->setScenario(ProcessStudyCentreRefundForm::SCENARIO_PROCESS_REFUND);

        return $this->render('summary', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
                    'processRefundForm' => $processRefundForm
        ]);
    }

    public function actionViewRefund($guid)
    {
        if (!Yii::$app->user->can(AuthItem::STUDY_CENTRE_VIEW_REFUND)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $transactionRefundModel = OtherTransactionRefund::findByGuid($guid, [
            'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
        ]);
        if(empty($transactionRefundModel)){
            throw new \components\exceptions\AppException("Invalid Transaction");
        }
        
        return $this->render('view-refund', [
            'transactionRefundModel' => $transactionRefundModel
        ]);
    }

    public function actionProcess()
    {
        // if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasAccountsMakerRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }
        if (!Yii::$app->user->can(AuthItem::STUDY_CENTRE_REFUND_PROCESS)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $model = new ProcessStudyCentreRefundForm;
        $model->scenario = ProcessStudyCentreRefundForm::SCENARIO_PROCESS_REFUND;

        if (Yii::$app->request->isPost) {
            // echo "<pre>"; print_r(Yii::$app->request->post()); die;
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->processRefund()) {
                $this->setSuccessMessage('Transaction refund processed successfully.');
                return $this->redirect(Yii::$app->request->referrer);
            }

            $this->setErrorMessage('Transaction process refund failed.');
            return $this->redirect(Yii::$app->request->referrer);
        }
    }
}


