<?php

namespace backend\controllers\modules;

use Yii;
use common\models\ExamCenter;
use common\models\caching\ModelCache;
use backend\models\RefundForm;
use common\models\search\RefundSummarySearch;
use common\models\AuthItem;

/**
 * Description of CscWalletController
 *
 * @author Amit Handa
 */
class CscWalletController extends \backend\controllers\AdminController
{
    private $examCenterCode;

    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::MODULE_CSC_WALLET)) {
            throw new \components\exceptions\AppException("Forbidden Access.");
        }
        // if (!Yii::$app->user->hasCSCWalletMisRole()) {
        //     throw new \components\exceptions\AppException("Forbidden Access.");
        // }

        return parent::beforeAction($action);
    }

    public function actionIndex($csv = NULL, $start = NULL, $end = NULL)
    {
        if (!Yii::$app->user->hasCSCWalletMisRole() && !Yii::$app->user->can(AuthItem::VIEW_CSC_WALLET)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        if(isset($csv) && !empty($csv)) {

            $this->layout = false;
            if(empty($start) || empty($end)) {
                throw new \components\exceptions\AppException(Yii::t('app', 'From and To date are required!'));
            }
            else if(strtotime($start) > strtotime($end)) {
                
                throw new \components\exceptions\AppException(Yii::t('app', 'From date never large to date!'));
            }
            else if(strtotime($end) > time()) {
                throw new \components\exceptions\AppException(Yii::t('app', "You can't select future dates!"));
            }

            // exam-center detail
            $params = [];
            $params['resultFormat'] = ModelCache::RETURN_TYPE_OBJECT;
            $params['resultCount'] = ModelCache::RETURN_ALL;
            $params['payStatus'] = \common\models\Transaction::TYPE_STATUS_PAID;
            if(!empty($start)) {
                $params['fromDate'] = $start;
            }
            if(!empty($end)) {
                $params['toDate'] = $end;
            }
            
            $records = \common\models\Transaction::findByType(\common\models\Transaction::TYPE_CSC, $params);

            $output = "";
            $headerFields = ['csctrxn','merchant_txn','date','amount','merchantid','productid','cscid'];
                
            for ($f = 0; $f < count($headerFields); $f++):
                $output .= '"' . $headerFields[$f] . '",';
            endfor;
            $output .="\r\n";
            
            if(!empty($records)) {
                foreach($records as $data) {

                    $response = \yii\helpers\Json::decode($data->response);

                    $output .= '"'.$response['csc_txn'].'",';
                    $output .= '"'.$response['merchant_txn'].'",';
                    $output .= '"'.$response['merchant_txn_date_time'].'",';
                    $output .= '"'.$response['txn_amount'].'",';
                    $output .= '"'.$response['merchant_id'].'",';
                    $output .= '"'.$response['product_id'].'",';
                    $output .= '"'.$response['csc_id'].'",';

                    $output .= "\r\n";
                }
            }

            $filename = 'csc-wallet_' . time() . '.csv';
            header('Content0-type: text/csv');
            header('Content-Disposition: attachment; filename='.$filename);
            echo $output;
            Yii::$app->end();

        }

        return $this->render('index');
    }
    
    public function actionProcessRefund()
    {
        if (!Yii::$app->user->can(AuthItem::PROCESS_REFUND)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = new RefundForm;
        
        if($model->load(Yii::$app->request->post()) && $model->validate()){
            $result = $model->processData();
            
            if($result['status'] == false){
                $this->setErrorMessage($result['message']);
            }
            if($result['status'] == true){
                $this->setSuccessMessage($result['message']);
            }
            return $this->refresh();
        }
        
        return $this->render('process-refund', [
            'model' => $model
        ]);
    }
    
    public function actionRefundSummary()
    {
        if (!Yii::$app->user->can(AuthItem::VIEW_REFUND)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $searchModel = new RefundSummarySearch;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('refund-summary', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }
    
    public function actionOtherRefundSummary()
    {
        if (!Yii::$app->user->can(AuthItem::VIEW_OTHER_REFUND)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $searchModel = new RefundSummarySearch;
        $dataProvider = $searchModel->searchOtherTransaction(\Yii::$app->request->queryParams);

        return $this->render('other-refund-summary', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

}
