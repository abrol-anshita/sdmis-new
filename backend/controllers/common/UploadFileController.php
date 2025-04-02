<?php

namespace backend\controllers\common;

use Yii;

/**
 * Description of UploadFileController
 *
 * @author Pawan kumar
 */
class UploadFileController extends \backend\controllers\AdminController
{

    /**
     * Access Control
     *
     * @return type
     */
    public function behaviors()
    {
        $controllerBehaviors = [
            'ajax' => [
                'class' => \components\filters\AjaxFilter::className(),
                'only' => ['upload-modal', 'upload'],
            ]
        ];

        return \yii\helpers\ArrayHelper::merge($controllerBehaviors, parent::behaviors());
    }

    public function actionUploadModal()
    {
        return $this->renderPartial('/layouts/partials/_upload-modal.php');
    }

    public function actionUpload()
    {
        $response = [
            'success' => 0, 
            'url' => ''
        ];
        if (Yii::$app->request->isPost) {

            $file = \yii\web\UploadedFile::getInstanceByName('file');

            $uploadDir = \Yii::$app->params['upload.dir'] . "/" . \Yii::$app->params['upload.dir.tempFolderName'];
            $fileName = time() . '_' . $file->name;
            $filePath = $uploadDir . '/' . $fileName;
            $extension = $file->extension;
            
            // checking content type
            $fileValidator = new \yii\validators\FileValidator(['mimeTypes' => Yii::$app->params['mime.type']]);
            if (!$fileValidator->validate($file, $error)) {
                throw new \components\exceptions\AppException("Invalid file type.");
            }
            
            //saving the file to temporary folder
            if ($file->saveAs($filePath)) {
                
                // checking upload file content
                if (!\components\Helper::checkUploadFileContent($filePath)) {
                    @unlink($filePath);
                    throw new \components\exceptions\AppException("Invalid File");
                }
                
                $options = [
                    'ProcessLocalFile' => true,
                    'RenameFile' => true,
                ];
                $filePath = \Yii::getAlias('@webroot') . \Yii::$app->params['upload.baseHttpPath.relative'] . '/' . \Yii::$app->params['upload.dir.tempFolderName'] . '/' . $fileName;

                $model = new \common\models\Media;
                $awsResponse = $model->processLocalFileAndCreateNewMedia($filePath, $options);
                
                
                // $handle = fopen($file, "r");
                // if ($handle) {
                //     while (($line = fgets($handle)) !== false) {
                //         print_r($line); die;
                //     }

                //     fclose($handle);
                // } else {
                //     // error opening the file.
                // }
                
                
                $response = ['success' => 1, 'extension' => $extension, 'fileName' => $file->name, 'media' => $awsResponse];
            }
            else {
                $response = ['success' => 0, 'error' => 'Unable to saving image or file.'];
            }
        }

        return \components\Helper::outputJsonResponse($response);
    }
    
    public function actionUploadAwardEntry()
    {
        $response = [
            'success' => 0, 
            'url' => ''
        ];
        if (Yii::$app->request->isPost) {
            $file = \yii\web\UploadedFile::getInstanceByName('file');
            $uploadDir = \Yii::$app->params['upload.dir'] . "/" . \Yii::$app->params['upload.dir.tempFolderName'];
            $extension = $file->extension;
            $fileName = time() . '_' . $file->baseName;
            $filePath = $uploadDir . '/' . $fileName;
            
            // checking content type
            $fileValidator = new \yii\validators\FileValidator(['mimeTypes' => Yii::$app->params['mime.type']]);
            if (!$fileValidator->validate($file, $error)) {
                throw new \components\exceptions\AppException("Invalid file type.");
            }
            
            if ($file->saveAs($filePath)) {
                
                // checking upload file content
                if (!\components\Helper::checkUploadFileContent($filePath)) {
                    @unlink($filePath);
                    throw new \components\exceptions\AppException("Invalid File");
                }
                
                $result = \common\models\Media::saveOnS3($fileName . '.' . $extension, $extension);
                // pr($result);
                $response = ['success' => 1, 'extension' => $extension, 'fileName' => $file->name, 'media' => $result];
            }
            else {
                $response = ['success' => 0, 'error' => 'Unable to saving image or file.'];
            }
        }
        return \components\Helper::outputJsonResponse($response);
    }

}
