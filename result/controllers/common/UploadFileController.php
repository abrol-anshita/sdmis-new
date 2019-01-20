<?php

namespace result\controllers\common;

use Yii;
use common\models\Media;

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
            ],
            'verbs' => [
                'class' => \yii\filters\VerbFilter::className(),
                'actions' => [
                    'upload' => ['POST'],
                ],
            ],
        ];

        return \yii\helpers\ArrayHelper::merge($controllerBehaviors, parent::behaviors());
    }

    public function actionUpload()
    {

//        $response = [
//            'success' => 1,
//        ];
//
//        return \components\Helper::outputJsonResponse($response);

        $examType = Yii::$app->request->post('exam_type', 0);
        $file = \yii\web\UploadedFile::getInstanceByName('file');

        $uploadDir = Media::getMediaUploadDirectory();
        $fileName = $file->name;
        $filePath = $uploadDir . '/' . $fileName;

        if (!$file->saveAs($filePath)) {
            return \components\Helper::outputJsonResponse(['success' => 0, 'error' => 'Unable to saving image or file.']);
        }

        //Upload file on aws s3 bucket
        $options = [
            'ProcessLocalFile' => true,
            'RenameFile' => true,
            'isResult' => true
        ];

        $model = new Media;
        $filePath = Media::getMediaRelatedPath($fileName);
        $mediaResponse = $model->processLocalFileAndCreateNewMedia($filePath, $options);

        if (!empty($mediaResponse["orig"])) {
            (new \common\models\ResultStats)->saveResult([
                'file_name' => $file->name,
                'media_id' => $mediaResponse["orig"],
                'exam_type' => $examType
            ]);
        }
        
        return \components\Helper::outputJsonResponse(['success' => 1]);
    }

}
