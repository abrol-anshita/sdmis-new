<?php

namespace api\modules\student\controllers;

use Yii;

/**
 * Description of UploadFileController
 *
 * @author Anshita
 */
class MediaController extends BaseApiController {

    
    public function beforeAction($action) {
        $this->postType = FALSE;
        $this->basicAuthorization = FALSE;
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

    public function actionGetMedia(){
        if (!Yii::$app->request->isPost) {
            return $this->failedResponse('ERR001');
        }

        $requestedParams = \Yii::$app->request->post();

        if (!isset($requestedParams['media_id']) && empty($requestedParams['media_id'])) {
            return $this->failedResponse('ERR008');
        }
        
        $media = \common\models\Media::getCdnPathById($requestedParams['media_id']);
        
        if(!isset($media) || empty($media)){
             return $this->failedResponse('ERR009', 'Invalid Media Id');
        }
        //print_r($media);exit;
        $cdn_path = Yii::$app->amazons3->getPrivateMediaUrl($media);
        return $this->successReponse($this->statusCode,  [
                    'url' => $cdn_path,
                    
                ], 
                ' Successfully sent'
            );
    }
    
    
}
