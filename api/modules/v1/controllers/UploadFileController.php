<?php

namespace api\modules\v1\controllers;

use Yii;

/**
 * Description of UploadFileController
 *
 * @author Pawan Kumar
 */
class UploadFileController extends BaseApiController {

    public $extensions = ['mp4', 'avi', 'jpg', 'png'];  
    
    public function beforeAction($action) {
        $this->postType = FALSE;
        $this->encryption = FALSE;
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

        if (!isset($requestedParams['media_id']) || empty($requestedParams['media_id'])) {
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
    
//    public function actionUpload() {
//        if (!Yii::$app->request->isPost) {
//            return $this->failedResponse('ERR001');
//        }
//        
//        $requestedParams = \Yii::$app->request->post();
//        $file = $_FILES['file'];
//
//        if (!isset($file) || empty($file)) {
//            return $this->failedResponse('ERR036');
//        }
//
//        $extension = $extension = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
//        $uploadDir = \Yii::$app->params['upload.dir'] . "/" . \Yii::$app->params['upload.dir.tempFolderName'];
//        $fileName = time() . '.' . $extension;
//        $filePath = $uploadDir . '/' . $fileName;
//
//        // checking content type
////        if (!in_array($extension, $allowed)) {
////            echo 'error';
////        }
////        if ($this->mime2ext($contentType) != $extension) {
////            return $this->failedResponse('ERR042');
////        }
//       
//        //saving the file to temporary folder
//        if (file_put_contents($filePath, $file)) {
//
//            $fileSize = filesize($filePath); /* get the image size */
//            
//            if ($fileSize > 6144000) {
//                return $this->failedResponse('ERR092');
//            }
//
//            $options = [
//                'ProcessLocalFile' => true,
//                'RenameFile' => true,
//                'studentId' => 2366775,
//                'type' => $requestedParams['type']// temporary basis media table not updated
//            ];
//            $studentId = $requestedParams['student_id'];
//            $filePath = \Yii::getAlias('@frontend/web') . \Yii::$app->params['upload.baseHttpPath.relative'] . '/' . \Yii::$app->params['upload.dir.tempFolderName'] . '/' . $fileName;
//            $model = new \common\models\Media;
//            $awsResponse = $model->processLocalFileAndCreateNewMedia($filePath, $options);
//            if (!empty($awsResponse)) {
//                \common\models\StudentDocument::saveVideo($studentId, $awsResponse['orig']);
//                @unlink($filePath);
//                $this->encryption = TRUE;
//                return $this->successReponse($this->statusCode, ['id' => $awsResponse['orig']]);
//            }
//            return $this->failedResponse('ERR041');
//        } else {
//            return $this->failedResponse('ERR041');
//        }
//    }
    
    public function actionUpload()
    {
        if (!Yii::$app->request->isPost) {
            return $this->failedResponse('ERR001');
        }
        $requestedParams = \Yii::$app->request->post();
        if (!isset($requestedParams['student_id']) || empty($requestedParams['student_id'])) {
            return $this->failedResponse('ERR012', "student Id cannot be empty");
        }
        
        if (!isset($requestedParams['format']) || empty($requestedParams['format'])) {
            return $this->failedResponse('ERR014', "Format cannot be empty");
        }
        
        if (!isset($requestedParams['type']) || empty($requestedParams['type'])) {
            return $this->failedResponse('ERR015', "Format cannot be empty");
        }
        
       
        $file = \yii\web\UploadedFile::getInstanceByName('file');
        if(!isset($file) || empty($file)){
           return $this->failedResponse('ERR013', "File cannot be empty"); 
        }
        $fileName = time() . '_' . $file->name;
        $studentId = $requestedParams['student_id'];
        $filePath = \Yii::getAlias('@api/web') . \Yii::$app->params['upload.baseHttpPath.relative'] . '/' . \Yii::$app->params['upload.dir.tempFolderName'] . '/' . $fileName;
       
        $extension = $file->extension;

        if (!\yii\helpers\ArrayHelper::isIn($extension, $this->extensions)) {
            throw new \components\exceptions\AppException("File type should be mp4 or avi");
        }

        //saving the file to temporary folder
        if ($file->saveAs($filePath)) {
            $options = [
                'ProcessLocalFile' => true,
                'RenameFile' => true,
                'studentId' => $studentId,
                'type' => $requestedParams['type']
            ];
            $filePath = \Yii::getAlias('@api/web') . \Yii::$app->params['upload.baseHttpPath.relative'] . '/' . \Yii::$app->params['upload.dir.tempFolderName'] . '/' . $fileName;
            $model = new \common\models\Media;
            $awsResponse = $model->processLocalFileAndCreateNewMedia($filePath, $options);
            if (!empty($awsResponse)) {
                \common\models\StudentDocument::saveVideo($studentId, $awsResponse['orig']);
               // @unlink($filePath);
                $this->encryption = TRUE;
                return $this->successReponse($this->statusCode, ['id' => $awsResponse['orig']]);
            }
           return $this->failedResponse('ERR041');
        } else {
            return $this->failedResponse('ERR041');
        }
    }


    private function mime2ext($mime) {
        $mime_map = [
            'image/jpeg' => 'jpeg',
            'image/png' => 'png',
            'video/mp4' => 'mp4'
        ];

        return isset($mime_map[$mime]) ? $mime_map[$mime] : '';
    }

}
