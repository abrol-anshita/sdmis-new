<?php

namespace api\modules\student\controllers;

use common\models\base\LogStudentProfile;
use Yii;
use common\models\StudentDocument;
use common\models\Media;
use common\models\caching\ModelCache;

/**
 * Description of UploadFileController
 *
 * @author Anshita
 */
class MediaController extends BaseApiController
{

    public $extensions = ['mp4', 'avi', 'jpg', 'jpeg', 'png'];

    public function beforeAction($action)
    {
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
        if (\Yii::$app->params['applicationEnv'] != 'PROD') {
            $this->encryption = false;
        }
        return parent::beforeAction($action);
    }

    public function actionUpload()
    {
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

        $extension = strtolower($file->extension);
        if (!\yii\helpers\ArrayHelper::isIn($extension, $this->extensions)) {
            return $this->failedResponse('ERR016', "Only JPG, JPEG, PNG, MP4 or AVI is valid");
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
                return $this->successReponse(
                    $this->statusCode,
                    [
                        'media_id' => $awsResponse['orig'],
                        'media_type' => $awsResponse['media_type'],
                        'cdn_path' => $awsResponse['cdnPath']
                    ],
                    'Uploaded successfully'
                );
            }
            return $this->failedResponse('ERR041', 'Not able to uplaod media');
        } else {
            return $this->failedResponse('ERR042', 'Not able to uplaod media');
        }
    }

    public function actionSave()
    {
        if (!Yii::$app->request->isPost) {
            return $this->failedResponse('ERR001');
        }
        $requestedParams = Yii::$app->request->post();

        if (!isset($requestedParams['student_id']) || empty($requestedParams['student_id'])) {
            return $this->failedResponse('ERR015', "Id cannot be empty");
        }

        $student_id = $requestedParams['student_id'];

        if ($this->client ==  \common\filters\auth\StudentHttpBearerAuth::CLIENT_TEJASVINI) {
            $logStudentModel = \common\models\LogStudentProfile::findByStudentId(
                $student_id,
                ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]
            );
            if (!$logStudentModel || !$logStudentModel->student) {
                return $this->failedResponse('ERR015', "Id is not valid");
            }
        } else {
            $studentModel = \common\models\Student::findByIdOrGuid($student_id);
            if (!$studentModel) {
                return $this->failedResponse('ERR015', "Id is not valid");
            }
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
                $doc_type = $media['doc_type'] ?? '';
                $docTypes = StudentDocument::getType();
                
                if (!isset($docTypes[$doc_type])) {
                    return $this->failedResponse('ERR016', "Document type not valid");
                }
                if (!$media_id) {
                    return $this->failedResponse('ERR016', "Id is not valid");
                }
                $mediaModel = Media::findById($media_id);
                if (!$mediaModel) {
                    return $this->failedResponse('ERR016', "Id is not valid");
                }

                StudentDocument::SaveDocument($studentModel['id'], $doc_type, $media_id);
            }
            $transaction->commit();
            return $this->successReponse(
                $this->statusCode,
                ['msg' => 'Media updated successfully']
            );
        } catch (\Exception $e) {
            $transaction->rollBack();
            return $this->failedResponse('ERR041', "Media not updated". $e->getMessage());
        }
    }

    public function actionDelete()
    {
        if (!Yii::$app->request->isPost) {
            return $this->failedResponse('ERR001');
        }
        $requestedParams = Yii::$app->request->post();

        if (!isset($requestedParams['student_id']) || empty($requestedParams['student_id'])) {
            return $this->failedResponse('ERR015', "Id cannot be empty");
        }

        $student_id = $requestedParams['student_id'];

        $pcpCalendarModel = PcpCalendar::findByGuid($student_id);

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
            return $this->successReponse(
                $this->statusCode,
                ['msg' => 'Media updated successfully']
            );
        } catch (Exception $e) {
            $transaction->rollBack();
            return $this->failedResponse('ERR041', "Media not updated");
        }
    }

    public function actionGetMedia()
    {
        if (!Yii::$app->request->isPost) {
            return $this->failedResponse('ERR001');
        }

        $requestedParams = \Yii::$app->request->post();

        if (!isset($requestedParams['media_id']) && empty($requestedParams['media_id'])) {
            return $this->failedResponse('ERR008');
        }

        $media = \common\models\Media::getCdnPathById($requestedParams['media_id']);

        if (!isset($media) || empty($media)) {
            return $this->failedResponse('ERR009', 'Invalid Media Id');
        }
        //print_r($media);exit;
        $cdn_path = Yii::$app->amazons3->getPrivateMediaUrl($media);
        return $this->successReponse(
            $this->statusCode,
            [
                'url' => $cdn_path,

            ],
            ' Successfully sent'
        );
    }
}
