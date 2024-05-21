<?php

namespace api\modules\payment\controllers;

use components\exceptions\AppException;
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
        if (empty($postParams)) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }
        
        return parent::actionSuccess($postParams);
    }

    public function actionFailed($postParams = null)
    {
        $postParams = Yii::$app->request->post();
        if (empty($postParams)) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }
        
        return parent::actionFailed($postParams);
    }
}
