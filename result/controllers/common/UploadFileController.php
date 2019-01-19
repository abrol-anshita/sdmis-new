<?php

namespace result\controllers\common;

/**
 * Description of UploadFileController
 *
 * @author Pawan kumar
 */
class UploadFileController extends \result\controllers\AdminController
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
                'only' => ['upload'],
            ]
        ];

        return \yii\helpers\ArrayHelper::merge($controllerBehaviors, parent::behaviors());
    }

    public function actionUpload()
    {

        $response = [
            'success' => 1,
        ];
        
          return \components\Helper::outputJsonResponse($response);

        if (\Yii::$app->request->isPost) {

            $file = \yii\web\UploadedFile::getInstanceByName('file');

            $uploadDir = \Yii::$app->params['upload.dir'] . "/" . \Yii::$app->params['upload.dir.tempFolderName'];
            $fileName = time() . '_' . $file->name;
            $filePath = $uploadDir . '/' . $fileName;

            //saving the file to temporary folder
            if ($file->saveAs($filePath)) {

                $options = [
                    'ProcessLocalFile' => true,
                    'RenameFile' => true,
                    'isResult' => true
                ];
                
                $filePath = \Yii::getAlias('@webroot') . \Yii::$app->params['upload.baseHttpPath.relative'] . '/' . \Yii::$app->params['upload.dir.tempFolderName'] . '/' . $fileName;

                $model = new \common\models\Media;
                $mediaResponse = $model->processLocalFileAndCreateNewMedia($filePath, $options);

                (new \common\models\ResultStats)->saveResult([
                    'file_name' => $file->name,
                    'media_id' => $mediaResponse["orig"]
                ]);

                $response = ['success' => 1];
            }
            else {
                $response = ['success' => 0, 'error' => 'Unable to saving image or file.'];
            }
        }

        return \components\Helper::outputJsonResponse($response);
    }

}
