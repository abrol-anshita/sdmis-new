<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace api\modules\ai\controllers;

use common\models\AcademicYear;
use common\models\Block;
use common\models\BlockDate;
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
        
        $pcpActiveBlockDate = BlockDate::findByKeys([
            'is_pcp_active' => 1
        ]);
        $academicYearCode = date('Y');
        $blockCode = Block::BLOCK_1CODE;
        if (!empty($pcpActiveBlockDate)) {
            $academicYearCode = $pcpActiveBlockDate['academic_year_code'];
            $blockCode = $pcpActiveBlockDate['block_code'];
        }

        $batches = PcpBatch::findByStudyCenterId($studyCenterId, [
            'resultCount' => ModelCache::RETURN_ALL, 
            'academicYearCode' => $academicYearCode,
            'blockCode' => $blockCode 
        ]);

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
                    'isDeleted' => PcpBatchCalendarMedia::IS_DELETED_NO,
                    'resultCount' => ModelCache::RETURN_ALL
                ]);
                // print_r($pcpBatchCalendarMedia);die;
                foreach ($pcpBatchCalendarMedia as $pmk => $media) {
                    $batchData[$bk]['calendars'][$pk]['media'][$pmk] = [
                        'media_id' => $media['media_id'],
                        'media_type' => PcpBatchCalendarMedia::getTypeName($media['type']),
                        'cdn_path' => Yii::$app->amazons3->getPrivateMediaUrl($media['cdn_path'])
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
                'media_list' => [
                    [
                        'name' => 'PCP Media',
                        'description' => 'Upload media for pcp batch',
                        'icon' => Yii::$app->params['staticHttpPath'].'/app-icons/pcp.svg',
                        'batches' => $batchData
                    ],
                    [
                        'name' => 'Practical Media',
                        'description' => 'Upload media for practicals',
                        'icon' => Yii::$app->params['staticHttpPath'].'/app-icons/pcp.svg',
                        'batches' => []
                    ]                   
                ]
            ],
            'Login successfully'
        );
    }
}
