<?php

namespace api\modules\payment\controllers;

use Yii;

/**
 * Description of UploadFileController
 *
 * @author Jasbeer Singh
 */
class PayuController extends BaseApiController
{
    public function beforeAction($action)
    {
        $this->payuAuthorization = false;
        $this->authentication = false;
        $this->postType = FALSE;
        // $this->basicAuthorization = FALSE;
        $this->roleDetails = FALSE;
        //         $noAuthenticationActions = [
        //            'upload', 'get-media' ,'upload-new'
        //        ];
        //        if (in_array($action->id, $noAuthenticationActions)) {
        //            $this->roleDetails = FALSE;
        //            $this->basicAuthorization = false;
        //        }
        return parent::beforeAction($action);
    }

    public function actionSuccess($postParams = null)
    {
        $postParams = Yii::$app->request->post();
        print_r($postParams);die;
        if (empty($postParams) || !is_array($postParams)) {
            return $this->failedResponse('ERR301', 'Oops! We are unable to process this payment due to invalid response from payment gateway.');
        }

        // echo '<pre>'; print_r($postParams); die;

        $subPaisaObj = new \components\SabPaisa(['paymentMethod' => \common\models\StudentFee::PAYMENT_MODE_BOI]);
        $decrResponse = $subPaisaObj->decrypt($subPaisaObj->authKey, $subPaisaObj->authIV, $postParams['responseQuery']);

        if (empty($decrResponse)) {
            return $this->failedResponse('ERR302', 'Oops! We are unable to process this payment due to invalid responseQuery from payment gateway.');
        }
        
        // echo '<pre>'; print_r($decrResponse);
        // // $respArr = explode("&", $decrResponse);
        // parse_str($decrResponse, $respArr);
        // print_r($respArr);
        // die;

        if (!$respArr || !is_array($respArr)) {
            return $this->failedResponse('ERR303', 'Oops! We are unable to process this payment due to invalid responseQuery params from payment gateway.');
        }

        if (isset($respArr['statusCode']) && $respArr['statusCode'] == '0000') {
            return parent::actionSuccess($respArr);
        }

        return parent::actionFailed($respArr);
    }
}
