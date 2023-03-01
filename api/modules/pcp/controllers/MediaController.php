<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace api\modules\pcp\controllers;

use Yii;
// use common\models\StudyCentre;
use common\models\caching\ModelCache;
use common\models\PcpBatch;
use common\models\PcpCalendar;
use common\models\Media;
use common\models\PcpBatchCalendarMedia;
use Exception;

/**
 * Description of MediaController
 *
 * @author Jasbeer Singh
 */
class MediaController extends BaseApiController
{
    public $extensions = ['mp4', 'avi', 'jpg', 'png'];

    public function actionUpload()
    {
        die('sss');
        if (!Yii::$app->request->isPost) {
            return $this->failedResponse('ERR001');
        }
        $requestedParams = Yii::$app->request->post();
        if (!isset($requestedParams['type']) || empty($requestedParams['type'])) {
            return $this->failedResponse('ERR015', "Type cannot be empty");
        }
        // print_r($_POST);die;
        $file = \yii\web\UploadedFile::getInstanceByName('file');
        // var_dump($file);die;
        if (!isset($file) || empty($file)) {
            return $this->failedResponse('ERR013', "File cannot be empty");
        }
        $fileName = time() . '_' . $file->name;
        // $studentId = $requestedParams['student_id'];
        $filePath = \Yii::getAlias('@api/web') . \Yii::$app->params['upload.baseHttpPath.relative'] . '/' . \Yii::$app->params['upload.dir.tempFolderName'] . '/' . $fileName;

        $extension = $file->extension;
        if (!\yii\helpers\ArrayHelper::isIn($extension, $this->extensions)) {
            return $this->failedResponse('ERR016', "Only MP4 or AVI is valid");
        }

        //saving the file to temporary folder
        if ($file->saveAs($filePath)) {
            $options = [
                'ProcessLocalFile' => true,
                'RenameFile' => true,
                'type' => $requestedParams['type']
            ];
            $filePath = \Yii::getAlias('@api/web') . \Yii::$app->params['upload.baseHttpPath.relative'] . '/' . \Yii::$app->params['upload.dir.tempFolderName'] . '/' . $fileName;
            $model = new \common\models\Media;
            $awsResponse = $model->processLocalFileAndCreateNewMedia($filePath, $options);

            if (!empty($awsResponse)) {
                $awsResponse['cdnPath'] = Yii::$app->amazons3->getPrivateMediaUrl($awsResponse['cdnPath']);
                return $this->successResponse(
                    $this->statusCode,
                    [
                        'media_id' => $awsResponse['orig'],
                        'media_type' => $awsResponse['media_type'],
                        'cdn_path' => $awsResponse['cdnPath']
                    ],
                    'Uploaded successfully'
                );
            }
            return $this->failedResponse('ERR041');
        } else {
            return $this->failedResponse('ERR041');
        }
    }

    public function actionSave()
    {
        if (!Yii::$app->request->isPost) {
            return $this->failedResponse('ERR001');
        }
        $requestedParams = Yii::$app->request->post();

        if (!isset($requestedParams['pcp_calendar_id']) || empty($requestedParams['pcp_calendar_id'])) {
            return $this->failedResponse('ERR015', "Id cannot be empty");
        }

        $pcp_calendar_id = $requestedParams['pcp_calendar_id'];

        $pcpCalendarModel = PcpCalendar::findByGuid($pcp_calendar_id);

        if (!$pcpCalendarModel) {
            return $this->failedResponse('ERR015', "Id is not valid");
        }

        $mediaArr = $requestedParams['media'] ?? [];

        if (!is_array($mediaArr) || count($mediaArr) == 0) {
            return $this->failedResponse('ERR016', "Media cannot be empty");
        }
        $transaction = \Yii::$app->db->beginTransaction();
        try {
            foreach ($mediaArr as $mk => $media) {
                if (!is_array($media) || count($media) == 0) {
                    return $this->failedResponse('ERR016', "Id is not valid");
                }

                $media_id = $media['media_id'] ?? '';
                if (!$media_id) {
                    return $this->failedResponse('ERR016', "Id is not valid");
                }
                $mediaModel = Media::findById($media_id);
                if (!$mediaModel) {
                    return $this->failedResponse('ERR016', "Id is not valid");
                }

                $pcpMediaParams = [
                    'pcpCalendarId' => $pcpCalendarModel['id'],
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
                ];

                $pcpBatchCalendarMediaModel = PcpBatchCalendarMedia::findByMediaId($media_id, $pcpMediaParams);
                if (!$pcpBatchCalendarMediaModel) {
                    $pcpBatchCalendarMediaModel = new PcpBatchCalendarMedia();
                }
                
                $pcpBatchCalendarMediaModel->media_id = $media_id;
                $pcpBatchCalendarMediaModel->pcp_batch_id = $pcpCalendarModel['pcp_batch_id'];
                $pcpBatchCalendarMediaModel->pcp_calendar_id = $pcpCalendarModel['id'];
                if ($mediaModel['media_type'] == Media::TYPE_IMAGE) {
                    $pcpBatchCalendarMediaModel->type = PcpBatchCalendarMedia::TYPE_IMAGE;
                } else if ($mediaModel['media_type'] == Media::TYPE_VIDEO) {
                    $pcpBatchCalendarMediaModel->type = PcpBatchCalendarMedia::TYPE_VIDEO;
                }
                $pcpBatchCalendarMediaModel->is_deleted = PcpBatchCalendarMedia::IS_DELETED_NO;
                $pcpBatchCalendarMediaModel->status = PcpBatchCalendarMedia::STATUS_ACTIVE;
                $pcpBatchCalendarMediaModel->save();
            }
            $transaction->commit();
            return $this->successResponse(
                $this->statusCode,
                ['msg' => 'Media updated successfully']
            );
        } catch (Exception $e) {
            $transaction->rollBack();
            return $this->failedResponse('ERR041', "Media not updated");
        }
    }

    public function actionDelete()
    {
        if (!Yii::$app->request->isPost) {
            return $this->failedResponse('ERR001');
        }
        $requestedParams = Yii::$app->request->post();

        if (!isset($requestedParams['pcp_calendar_id']) || empty($requestedParams['pcp_calendar_id'])) {
            return $this->failedResponse('ERR015', "Id cannot be empty");
        }

        $pcp_calendar_id = $requestedParams['pcp_calendar_id'];

        $pcpCalendarModel = PcpCalendar::findByGuid($pcp_calendar_id);

        if (!$pcpCalendarModel) {
            return $this->failedResponse('ERR015', "Id is not valid");
        }
        
        $mediaArr = $requestedParams['media'] ?? [];

        if (!is_array($mediaArr) || count($mediaArr) == 0) {
            return $this->failedResponse('ERR016', "Media cannot be empty");
        }
        $transaction = \Yii::$app->db->beginTransaction();
        try {
            foreach ($mediaArr as $mk => $media) {
                if (!is_array($media) || count($media) == 0) {
                    return $this->failedResponse('ERR016', "Id is not valid");
                }
                $media_id = $media['media_id'] ?? '';

                if (!$media_id) {
                    return $this->failedResponse('ERR016', "Id is not valid");
                }

                $pcpMediaParams = [
                    'pcpCalendarId' => $pcpCalendarModel['id'],
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
                ];

                $pcpBatchCalendarMediaModel = PcpBatchCalendarMedia::findByMediaId($media_id, $pcpMediaParams);
                if (!$pcpBatchCalendarMediaModel) {
                    return $this->failedResponse('ERR016', "Id is not valid");
                }
                $pcpBatchCalendarMediaModel->delete();

                $mediaModel = Media::findById($media_id, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
                if (!$mediaModel) {
                    return $this->failedResponse('ERR016', "Id is not valid");
                }

                $mediaModel->delete();

                // $pcpBatchCalendarMediaModel->is_deleted = PcpBatchCalendarMedia::IS_DELETED_YES;
                // $pcpBatchCalendarMediaModel->status = PcpBatchCalendarMedia::STATUS_INACTIVE;
                // $pcpBatchCalendarMediaModel->save(true, ['is_deleted', 'status']);
            }
            $transaction->commit();
            return $this->successResponse(
                $this->statusCode,
                ['msg' => 'Media updated successfully']
            );
        } catch (Exception $e) {
            $transaction->rollBack();
            return $this->failedResponse('ERR041', "Media not updated");
        }
    }
}
