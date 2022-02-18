<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace api\modules\ai\controllers;

use Yii;
// use common\models\StudyCentre;
use common\models\caching\ModelCache;
use common\models\Student;
use common\models\StudentSubject;
use common\models\PcpBatch;
use common\models\PcpCalendar;
use common\models\PcpBatchCalendarMedia;

/**
 * Description of StudyCentreController
 *
 * @author Pawan Kumar
 */
class StudyCentreController extends BaseApiController
{
    public $extensions = ['mp4', 'avi', 'jpg', 'png'];

    public function actionDashboard()
    {
        $studyCenterModel = Yii::$app->session->get('studyCenterModel');
        $studyCenterId = $studyCenterModel['id'];
        $params['studyCenterId'] = $studyCenterId;
        $params['isNotNullStudyCenter'] = true;
        $totalStudents = Student::getTotalStudents($params);
        $params['payStatus'] = \common\models\Student::PAY_STATUS_PAID;
        $totalPaidStudents = \common\models\Student::getTotalStudents($params);
        $params['payStatus'] = \common\models\Student::PAY_STATUS_UNPAID;
        $totalUnpaidStudents = \common\models\Student::getTotalStudents($params);
        unset($params['payStatus']);
        $tmaParams['joinWithStudent'] = 'innerJoin';
        $tmaParams['selectCols'] = ['COUNT(*) AS total'];
        $tmaParams['inTmaReceived'] = [StudentSubject::TMA_UPLOADED_ONLINE, StudentSubject::TMA_UPLOADED_ONLINE_WITH_LATE_FEE];
        $tmaRecievedNoOfSubjects = StudentSubject::findByStudyCenterId($studyCenterId, $tmaParams);
        $tmaParams['groupBy'] = 'student_subject.student_id';
        $tmaRecievedNoOfStudents = StudentSubject::findByStudyCenterId($studyCenterId, $tmaParams);

        $batches = PcpBatch::findByStudyCenterId($studyCenterId, ['resultCount' => ModelCache::RETURN_ALL]);

        $batchData = [];
        foreach ($batches as $bk => $batch) {
            $batchData[$bk] = [
                'guid' => $batch['guid'],
                'title' => $batch['name'],
                'academic_year_code' => $batch['academic_year_code'],
                'block_code' => $batch['block_code']
            ];
            $pcpCalendars = PcpCalendar::findByPcpBatchId($batch['id'], ['resultCount' => ModelCache::RETURN_ALL]);
            $batchData[$bk]['calendars'] = [];
            foreach ($pcpCalendars as $pk => $pcpCalendar) {
                $batchData[$bk]['calendars'][$pk] = [
                    'guid' =>  $pcpCalendar['guid'],
                    'batch_id' => $batch['id'],
                    'date' =>  $pcpCalendar['date'],
                    'start_time' =>  $pcpCalendar['start_time'],
                    'end_time' =>  $pcpCalendar['end_time'],
                    'tutor_name' =>  $pcpCalendar['tutor_name']
                ];
                $batchData[$bk]['calendars'][$pk]['media'] = [];
                $pcpBatchCalendarMedia = PcpBatchCalendarMedia::findByPcpCalendarId($pcpCalendar['id'], [
                    'selectCols' => ['pcp_batch_calendar_media.*',  'media.id AS mediaId', 'media.filename', 'media.cdn_path', 'media.media_type'],
                    'joinMedia' => 'innerJoin',
                    'resultCount' => ModelCache::RETURN_ALL
                ]);
                // print_r($pcpBatchCalendarMedia);die;
                foreach ($pcpBatchCalendarMedia as $pmk => $media) {
                    $batchData[$bk]['calendars'][$pk]['media'][$pmk] = [
                        'media_id' => $media['media_id'],
                        'media_type' => PcpBatchCalendarMedia::getTypeName($media['type']),
                        // 'cdn_path' => Yii::$app->amazons3->getPrivateMediaUrl($media['cdn_path'])
                    ];
                }
            }
        }

        // echo json_encode([
        //     'total_students' => $totalStudents['total'],
        //     'total_paid_students' => $totalPaidStudents['total'],
        //     'total_unpaid_students' => $totalUnpaidStudents['total'],
        //     'tma_details' => [
        //         'no_of_student' => $tmaRecievedNoOfStudents['total'],
        //         'no_of_subject' => $tmaRecievedNoOfSubjects['total'],
        //     ],
        //     'batches' => $batchData
        // ]);die;

        return $this->successReponse(
            $this->statusCode,
            [
                'total_students' => $totalStudents['total'],
                'total_paid_students' => $totalPaidStudents['total'],
                'total_unpaid_students' => $totalUnpaidStudents['total'],
                'tma_details' => [
                    'no_of_student' => $tmaRecievedNoOfStudents['total'],
                    'no_of_subject' => $tmaRecievedNoOfSubjects['total'],
                ],
                'batches' => $batchData
            ],
            'Login successfully'
        );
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
            return $this->failedResponse('ERR041');
        } else {
            return $this->failedResponse('ERR041');
        }
    }
}
