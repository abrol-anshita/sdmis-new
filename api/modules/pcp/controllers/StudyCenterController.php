<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace api\modules\pcp\controllers;

use common\models\AcademicYear;
use Yii;
use common\models\StudyCenter;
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
class StudyCenterController extends BaseApiController
{
    public function beforeAction($action)
    {
        // $this->encryption = false;
        return parent::beforeAction($action);
    }
    public function actionDashboard()
    {
        $studyCenterId = $this->studyCenterModel->id;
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
        
        $ongoingAcademicYear = AcademicYear::findOngoingAcademicYear();
        $academicYearCode = date('Y');
        if (!empty($ongoingAcademicYear)) {
            $academicYearCode = $ongoingAcademicYear['code'];
        }

        $batches = PcpBatch::findByStudyCenterId($studyCenterId, ['resultCount' => ModelCache::RETURN_ALL, 'academicYearCode' => $academicYearCode]);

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

        return $this->successResponse(
            $this->statusCode,
            [
                'total_students' => $totalStudents['total'],
                'total_paid_students' => $totalPaidStudents['total'],
                'total_unpaid_students' => $totalUnpaidStudents['total'],
                // 'tma_details' => [
                //     'no_of_student' => $tmaRecievedNoOfStudents['total'],
                //     'no_of_subject' => $tmaRecievedNoOfSubjects['total'],
                // ],
                'schedule_list' => [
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

    /**
     * student count for pcp screen
     * @return type
     */
    public function actionPcpScheduleStudentCount()
    {
        Yii::$app->db->createCommand("SET SESSION sql_mode=(SELECT REPLACE(@@sql_mode,'ONLY_FULL_GROUP_BY',''))")->execute();

        // $studyCenterModel = StudyCenter::findById($this->studyCenterModel->id);
        
        $params = [
            'studyCenterCode' => $this->studyCenterModel->code,
            'regionalCode' => $this->studyCenterModel->regional_center_code,
        ];
       
        $totalStudents = \common\models\Student::getStudentsCountForPcp($params);
        
        $nonFunctionalCentres = \common\models\PcpStudyCentreAllocation::getStudyCentreByPcp($this->studyCenterId);
       
        foreach($totalStudents as $key => $val){
                $mappedParams = [
                'inStudyCentreIds' => $nonFunctionalCentres,
                'regionalCode' => $this->studyCenterModel->regional_center_code,
                'subjectCode' => $val['subject_code'],
                'mediumCode' => $val['medium_code'],
                'courseCode' => $val['course_code']
                ];
                $mappedStudents = \common\models\Student::getMappedStudentsCountForPcp($mappedParams);
                if(empty($mappedStudents)){
                     $totalStudents[$key]['mappedStudents'] = 0;
                }else{
                    $totalStudents[$key]['mappedStudents'] = $mappedStudents['Totalstudents'];
                }
        }
        // echo '<pre>'; print_r($totalStudents);die;
        
        return $this->successResponse(
            $this->statusCode,
            [
                'totalStudents' => $totalStudents
            ],
            'Login successfully'
        );
        return $this->render('pcp-student-count', );
    }
}
