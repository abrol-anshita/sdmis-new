<?php

namespace result\controllers\common;

use Yii;
use result\models\ResultMedia;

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
        $resultDate = Yii::$app->request->post('date', NULL);
        $resultType = Yii::$app->request->post('result_type', NULL);
        $examYear = Yii::$app->request->post('exam_year', NULL);
        $examBlock = Yii::$app->request->post('exam_block', NULL);
        $file = \yii\web\UploadedFile::getInstanceByName('file');
        $uploadDir = ResultMedia::getMediaUploadDirectory();
        $fileName = $file->name;
        $filePath = $uploadDir . '/' . $fileName;

        if (!$file->saveAs($filePath)) {
            return \components\Helper::outputJsonResponse(['success' => 0, 'error' => 'Unable to saving image or file.']);
        }

        //Upload file on aws s3 bucket
        $options = [
            'ProcessLocalFile' => true,
            'resultFile' => true,
            'folder' => \Yii::$app->params['amazons3.bucket.result.dir'],
            'uploadedDate' => date('Y-m-d', strtotime($resultDate)),
            'RenameFile' => false,
        ];

        $model = new ResultMedia;
        $filePath = ResultMedia::getMediaRelatedPath($fileName);
        $mediaResponse = $model->processLocalFileAndCreateNewMedia($filePath, $options);

        if (!empty($mediaResponse["orig"])) {
            (new \result\models\ResultStats)->saveResult([
                'file_name' => $file->name,
                'result_type' => $resultType,
                'media_id' => $mediaResponse["orig"],
                'exam_year' => $examYear,
                'exam_block' => $examBlock,
                'result_date' => date('Y-m-d', strtotime($resultDate)),
            ]);
        }
        
        return \components\Helper::outputJsonResponse(['success' => 1]);
    }

}
