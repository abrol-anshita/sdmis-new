<?php

namespace api\modules\student\controllers;

use Yii;
use common\models\caching\ModelCache;
use common\models\Student;
use common\models\StudentSubject;
use Exception;

class DetailController extends BaseApiController
{
    protected $studentProfile = null;

    const DOC_TYPE_TRANSACTION = 'transaction';
    const DOC_TYPE_ADMISSION_FORM = 'admission-form';
    const DOC_TYPE_ID_CARD = 'idcard';
    const DOC_TYPE_PCP_HALL_TICKET = 'pcp-hall-ticket';
    const DOC_TYPE_THEORY_HALL_TICKET = 'theory-hall-ticket';
    const DOC_TYPE_PRACTICAL_HALL_TICKET = 'practical-hall-ticket';

    public function beforeAction($action)
    {
        $this->postType = FALSE;
        $this->basicAuthorization = TRUE;
        $this->encryption = TRUE;
        if (\Yii::$app->params['applicationEnv'] == 'DEV') {
            $this->encryption = FALSE;
        }

        return parent::beforeAction($action);
    }

    public function actionProfile()
    {
        $stream = \common\models\Stream::getStreamName($this->model->stream_code);

        $studentAddress = \common\models\StudentAddress::findByStudentId($this->model->id, ['type' => \common\models\StudentAddress::TYPE_PERMANENT]);
        $address = $studentAddress['house_number'] . ', ' . $studentAddress['street'] . ', ' . $studentAddress['village'];
        // echo print_r($this->model);die;
        $option = ['type' => \common\models\StudentDocument::PHOTO];
        $photo = \common\models\StudentDocument::getStudentPhotoForAttendance($this->model->id, $option);
        $data = [
            'student_id' => $this->model->id,
            'name' => $this->model->name,
            'address' => $address,
            'reference_no' => $this->model->reference_no,
            'enrollment_no' => $this->model->enrollment_no,
            'email' => $this->model->email,
            'mobile' => $this->model->mobile_no,
            'stream' => $stream,
            'block' => \common\models\Block::getNameByCode($this->model->block_code),
            'course_code' => \common\models\Course::getNameByCode($this->model->course_code),
            'application_status' => Student::getApplicationStatusNameById(\yii\helpers\ArrayHelper::toArray($this->model)),
            'photo' => $photo,
            'study_center' => [],
            'print_options' => [
                ["type" => self::DOC_TYPE_TRANSACTION, "title" => 'Payment Reciept'],
                ["type" => self::DOC_TYPE_ADMISSION_FORM, "title" => 'Admission Form'],
                ["type" => self::DOC_TYPE_ID_CARD, "title" => 'ID Card'],
                ["type" => self::DOC_TYPE_PCP_HALL_TICKET, "title" => 'PCP Hall Ticket'],
                ["type" => self::DOC_TYPE_THEORY_HALL_TICKET, "title" => 'Theory Hall Ticket'],
                ["type" => self::DOC_TYPE_PRACTICAL_HALL_TICKET, "title" => 'Practical Hall Ticket'],
            ],
            'external_links' => [
                [
                    'title' => 'Public Exam Results',
                    'link' => 'https://results.nios.ac.in/'
                ],
                [
                    'title' => 'On Demand Exam Results',
                    'link' => 'https://results.nios.ac.in/'
                ],
                [
                    'title' => 'Track Marksheet',
                    'link' => 'https://www.indiapost.gov.in/_layouts/15/dop.portal.tracking/trackconsignment.aspx'
                ]
            ]
        ];

        if (isset($this->model->studyCenter) && !empty($this->model->studyCenter)) {
            $scAddress = $this->model->studyCenter->address1;
            if (!empty($this->model->studyCenter->address2)) {
                $scAddress .= ', ' . $this->model->studyCenter->address2;
            }
            if (!empty($this->model->studyCenter->addres3)) {
                $scAddress .= ', ' . $this->model->studyCenter->address3;
            }
            if (!empty($this->model->studyCenter->district_code)) {
                $scAddress .= ', ' . \common\models\location\District::getName($this->model->studyCenter->district_code);
            }
            if (!empty($this->model->studyCenter->district_code)) {
                $scAddress .= ', ' . \common\models\location\State::getName($this->model->studyCenter->state_code);
            }
            // if (!empty($this->model->studyCenter->country_code)) {
            //     $scAddress .= ', ' . \common\models\location\Country::getName($this->model->studyCenter->country_code);
            // }
            if (!empty($this->model->studyCenter->pincode)) {
                $scAddress .= ' - ' . $this->model->studyCenter->pincode;
            }            
            $data['study_center'] = [
                'guid' => $this->model->studyCenter->guid,
                'code' => $this->model->studyCenter->code,
                'name' => $this->model->studyCenter->name,
                'address' => $scAddress,
                'std_code' => $this->model->studyCenter->std_code,
                'phone_no' => $this->model->studyCenter->phone_no,
                'mobile_no' => $this->model->studyCenter->mobile_no,
                'email' => $this->model->studyCenter->email                
            ];
        }

        // print_r($this->model->studyCenter);die;

        return $this->successReponse(
            $this->statusCode,
            [
                'student' => $data,
            ]
        );
    }

    public function actionDashboard()
    {
        $stream = \common\models\Stream::getStreamName($this->model->stream_code);

        $studentAddress = \common\models\StudentAddress::findByStudentId($this->model->id, ['type' => \common\models\StudentAddress::TYPE_PERMANENT]);
        $address = $studentAddress['house_number'] . ', ' . $studentAddress['street'] . ', ' . $studentAddress['village'];
        // echo print_r($this->model);die;
        $option = ['type' => \common\models\StudentDocument::PHOTO];
        $photo = \common\models\StudentDocument::getStudentPhotoForAttendance($this->model->id, $option);
        $data = [
            'student_id' => $this->model->id,
            'name' => $this->model->name,
            'address' => $address,
            'reference_no' => $this->model->reference_no,
            'enrollment_no' => $this->model->enrollment_no,
            'email' => $this->model->email,
            'mobile' => $this->model->mobile_no,
            'stream' => $stream,
            'block' => \common\models\Block::getNameByCode($this->model->block_code),
            'course_code' => \common\models\Course::getNameByCode($this->model->course_code),
            'application_status' => Student::getApplicationStatusNameById(\yii\helpers\ArrayHelper::toArray($this->model)),
            'photo' => $photo
        ];

        return $this->successReponse(
            $this->statusCode,
            [
                'student' => $data,
            ]
        );
    }

    public function actionPaymentHistory()
    {
        // print_r($this->model);die;
        $paymentModels = \common\models\Transaction::getAllSuccessfulTransaction($this->model->id);
        if (!$paymentModels) {
            return $this->failedResponse('ERR120', 'You have not done any payment');
        }
        $paymentDetails = [];
        foreach ($paymentModels as $paymentModel) {
            $paymentDetails[$paymentModel['module']][] = [
                'transaction_id' => $paymentModel['transaction_id'],
                'module' => $paymentModel['module'],
                'amount' => $paymentModel['amount'],
                'status' => $paymentModel['status'],
                'created_on' => date('D M Y h:i:s A', $paymentModel['created_on'])
            ];
        }

        return $this->successReponse(
            $this->statusCode,
            [
                'paymentDetails' => $paymentDetails,
            ]
        );
    }

    public function actionEservices()
    {
        $payStatus = $this->model->pay_status;
        if ($payStatus == Student::PAY_STATUS_UNPAID) {
            return $this->failedResponse('ERR080', 'Unpaid students are not allowed to access eservices');
        }

        $applicationStatus = $this->model->application_status;
        if ($applicationStatus == Student::APPLICATION_STATUS_REJECTED || $applicationStatus == Student::APPLICATION_PERMANENTLY_REJECTED) {
            return $this->failedResponse('ERR081', 'Rejected are not allowed to access eservices');
        }
        $studentId = $this->model->id;
        $eserviceModels = \common\models\StudentEservice::getStudentEservices($studentId);
        // print_r($eserviceModels);die;
        $eservices = [];
        foreach ($eserviceModels as $eserviceModel) {
            $eservices[] = [
                'guid' => $eserviceModel['guid'],
                'title' => $eserviceModel['title'],
                'transaction_id' => $eserviceModel['transaction_id'],
                'amount' => $eserviceModel['amount'],
                'status' => \common\models\StudentEservice::getStatus()[$eserviceModel['status']],
                'previous_details' => $eserviceModel['previous_details'],
                'updated_details' => $eserviceModel['updated_details']
            ];
        }

        return $this->successReponse(
            $this->statusCode,
            [
                'eservices' => $eservices,
            ]
        );
    }

    public function actionPrint()
    {
        try {
            $type = Yii::$app->request->post('type');
            if (!$type || !in_array($type, [self::DOC_TYPE_TRANSACTION, self::DOC_TYPE_ADMISSION_FORM, self::DOC_TYPE_ID_CARD, self::DOC_TYPE_PRACTICAL_HALL_TICKET, self::DOC_TYPE_THEORY_HALL_TICKET, self::DOC_TYPE_PCP_HALL_TICKET])) {
                return $this->failedResponse('ERR130', 'Not a valid type');
            }

            $value = Yii::$app->request->post('value');

            $printContent = '';
            if ($type == self::DOC_TYPE_TRANSACTION) {
                $printContent = $this->_getPaymentReciept($value);
            } elseif ($type == self::DOC_TYPE_ADMISSION_FORM) {
                $printContent = $this->_getAdmissionFormPrint();
            } elseif ($type == self::DOC_TYPE_ID_CARD) {
                $printContent = $this->_getIdCardPrint();
            } elseif ($type == self::DOC_TYPE_PCP_HALL_TICKET) {
                $printContent = $this->_getPcpHallTicket();
            } elseif ($type == self::DOC_TYPE_PRACTICAL_HALL_TICKET) {
                $printContent = $this->_getPracticalHallTicket();
            } elseif ($type == self::DOC_TYPE_THEORY_HALL_TICKET) {
                $printContent = $this->_getHallTicket();
            }

            if (!empty($printContent)) {
                return $this->successReponse(
                    $this->statusCode,
                    [
                        'content' => base64_encode($printContent)
                    ]
                );
            }
        } catch (Exception $e) {
            return $this->failedResponse('ERR131', $e->getMessage());
        }
    }

    private function _getPaymentReciept($transactionId)
    {
        if (!$transactionId) {
            throw new \components\exceptions\AppException('Invalid payment details');
        }

        $paymentDetails = \common\models\Transaction::findByTransactionId($transactionId, [
            'selectCols' => ['transaction.*', 'student_fee.module'],
            'joinStudentFee' => 'leftJoin',
        ]);
        if (empty($paymentDetails)) {
            throw new \components\exceptions\AppException('No paid data found !!');
        }
        $responseMode = json_decode($paymentDetails['response'], true);
        if (!empty($responseMode['mode'])) {
            $paymentDetails['payment_mode'] = \common\models\Transaction::getPaymentModeName($responseMode['mode']);
        } else {
            $paymentDetails['payment_mode'] = $paymentDetails['type'];
        }
        return $this->renderPartial('@common/views/receipt/payment-receipt', [
            'paymentDetails' => $paymentDetails,
            'studentModel' => $this->model,
            'scenario' => 'api'
        ]);
    }

    private function _getAdmissionFormPrint()
    {
        $model = $this->model;
        if ($this->model->pay_status !== Student::PAY_STATUS_PAID) {
            throw new \components\exceptions\AppException('Only paid students allowed to perform this action', 401);
        }

        $subjects = \common\models\StudentSubject::getStudentSubject($model->id, ['notToc' => true]);
        $studentStudyCentes = \common\models\StudentStudyCenter::getSelectedCenters($model->id);
        $studentExamCentes = \common\models\ExamOnDemand::getSelectedCenters($model->id);
        $studentDocuments = \yii\helpers\ArrayHelper::map(\common\models\StudentDocument::getDocuments($model->id), 'type', 'cdn_path');
        $studentFees = \common\models\StudentFee::getStudentFeesByStudentId($model->id);
        $studentPreviousSubjects = \common\models\StudentPreviousSubject::findByStudentId($model->id, [
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
            'isToc' => \common\models\StudentPreviousSubject::IS_TOC_YES
        ]);
        $studentTransaction = \common\models\Transaction::getAllSuccessfulTransaction($model->id, [
            'paidOnly' => true
        ]);

        $studentAddress = \common\models\StudentAddress::getStudentAddress($model->id);
        return $this->renderPartial('@common/views/receipt/_print-form', [
            'student' => $model,
            'subjects' => $subjects,
            'studentPreviousSubjects' => $studentPreviousSubjects,
            'studentStudyCentes' => $studentStudyCentes,
            'studentExamCentes' => $studentExamCentes,
            'studentDocuments' => $studentDocuments,
            'studentFees' => $studentFees,
            'studentTransaction' => $studentTransaction,
            'studentAddress' => $studentAddress,
            'skipRoleCheck' => true
        ]);
    }

    private function _getIdCardPrint()
    {

        $data = Student::idCard($this->model);

        $this->layout = false;
        return $this->renderPartial('@common/views/receipt/id-card', [
            'document' => $data['document'],
            'subjects' => $data['subjects'],
            'model' => $this->model,
            'qrAction' => '/search/qrcode'
        ]);
    }

    public function _getHallTicket()
    {
        $studentId = $this->_studentModel->id;

        $data = Student::hallTicket($this->_studentModel);
        $this->layout = false;
        return $this->renderPartial('@common/views/receipt/hall-ticket', [
            'examOnDemandModel' => $data['onDemand'],
            'photo' => $data['photo'],
            'studentModel' => $this->_studentModel,
            'qrAction' => '/search/qrcode',
            'excludeJS' => true
        ]);
    }

    public function _getPracticalHallTicket()
    {
        $data = Student::practicalHallTicket($this->model);
        $this->layout = false;
        return $this->renderPartial('@common/views/receipt/practical-hall-ticket', [
            'examOnDemandModel' => $data['onDemand'],
            'photo' => $data['photo'],
            'studentModel' => $this->model,
            'qrAction' => '/search/qrcode',
            'excludeJS' => true
        ]);
    }

    private function _getPcpHallTicket()
    {
        $data = \common\models\PcpCalendar::hallTicket($this->model);
        // echo '<pre>';
        // print_r($data);die;
        $this->layout = false;
        return $this->renderPartial('@common/views/receipt/pcp-hall-ticket', [
            'modal' => $this->model,
            'photo' => $data['photo'],
            'list' => $data['list'],
            'qrAction' => '/student/qrcode',
            'excludeJS' => true
        ]);
    }

    public function actionNotification()
    {
        $notificationModels = \common\models\Notification::getStudentAllOtherComments($this->model->id);

        $notifications = [];
        foreach ($notificationModels as $notificationModel) {
            $notifications[] = [
                'id' => $notificationModel['id'],
                'type' => $notificationModel['type'],
                'message' => $notificationModel['message'],
                'created_on' => date('D M Y h:i:s A', $notificationModel['created_on']),
            ];
        }

        if (count($notifications) > 0) {
            return $this->successReponse(
                $this->statusCode,
                [
                    'notifications' => $notifications,
                ]
            );
        }

        return $this->failedResponse('ERR090', 'No notification added');
    }

    public function actionPcpDetail()
    {
        //$model = \common\models\PcpBatchStudent::findByStudentId(565601, ['resultCount' => ModelCache::RETURN_ALL, 'resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
        $pcpModels = \common\models\PcpBatchStudent::findByStudentId($this->model->id, ['resultCount' => ModelCache::RETURN_ALL, 'resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
        $pcpDetails = [];
        foreach ($pcpModels as $pk => $pcpModel) {
            $pcpDetails[$pk] = [
                'pcp_batch_guid' => $pcpModel->pcpBatch->guid,
                'pcp_batch_name' => $pcpModel->pcpBatch->name,
                'course_code' => $pcpModel->pcpBatch->course_code,
                'course_code' => $pcpModel->pcpBatch->courseCode->name,
                'subject' => $pcpModel->pcpBatch->subjectCode->name,
                'pcp_updated' => date('D M Y h:i:s A', $pcpModel->pcpBatch->modified_on),
                'calendar_list' => []
            ];
            foreach ($pcpModel->pcpBatch->pcpCalendars as $pcpCalendar) {
                $pcpDetails[$pk]['calendar_list'][] = [
                    'date' => $pcpCalendar->date,
                    'start_time' => $pcpCalendar->start_time,
                    'end_time' => $pcpCalendar->end_time,
                    'tutor_name' => $pcpCalendar->tutor_name,
                    'date' => $pcpCalendar->date,
                    'updated' => date('D M Y h:i:s A', $pcpCalendar->modified_on)
                ];
            }
        }

        if (count($pcpDetails) > 0) {
            return $this->successReponse(
                $this->statusCode,
                [
                    'pcp_details' => $pcpDetails,
                ]
            );
        }

        return $this->failedResponse('ERR100', 'No pcp batch found');
    }

    public function actionTmaStatus()
    {
        //$model = \common\models\PcpBatchStudent::findByStudentId(565601, ['resultCount' => ModelCache::RETURN_ALL, 'resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
        $subjectModels = StudentSubject::findByStudentId($this->model->id, ['resultCount' => ModelCache::RETURN_ALL, 'resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);

        $tmaStatusDetails = [];
        foreach ($subjectModels as $sk => $subjectModel) {
            $tmaStatusDetails[$sk] = [
                'subject_code' => $subjectModel->subject_code,
                'subject' => $subjectModel->subjectCode->name,
                'tma_marks' => $subjectModel->tma_marks,
                'tma_status' => StudentSubject::getTmsStatus()[$subjectModel->tma_status],
                'tma_recieved_status' => StudentSubject::getTmaReceivedStatus()[$subjectModel->tma_received],
                'tma_allocation_status' => StudentSubject::getTmaAllocatedStatus()[$subjectModel->tma_allocation_status],
                'tma_evaluation_status' => StudentSubject::getTmaEvaluationStatus()[$subjectModel->tma_evaluation_status],
                'modified_on' => date('D M Y h:i:s A', $subjectModel->modified_on),
                'tma_comments' => $subjectModel->tma_comments
            ];
        }
        // print_r($tmaStatusDetails);
        // print_r($subjectModels);die;

        if (count($tmaStatusDetails) > 0) {
            return $this->successReponse(
                $this->statusCode,
                [
                    'tma_status_details' => $tmaStatusDetails,
                ]
            );
        }
        return $this->failedResponse('ERR110', 'No tma marks found');
    }

    public function actionNewsEvent()
    {
        $newsEventModels = \common\models\MstEvent::findCurrentNews(\common\models\MstEvent::STUDENT_NOTIFICATION);

        $newsDetails = [];
        foreach ($newsEventModels as $nk => $newsEventModel) {
            $newsDetails[$nk] = [
                'guid' => $newsEventModel['guid'],
                'name' => $newsEventModel['name'],
                'external_link' => $newsEventModel['external_link'],
                'cdn_path' => Yii::$app->amazons3->getPrivateMediaUrl($newsEventModel['cdn_path']),
                'modified_on' => date('D M Y h:i:s A', $newsEventModel['modified_on'])
            ];
        }
        // print_r($tmaStatusDetails);
        // print_r($subjectModels);die;

        if (count($newsDetails) > 0) {
            return $this->successReponse(
                $this->statusCode,
                [
                    'news_details' => $newsDetails,
                ]
            );
        }

        return $this->failedResponse('ERR120', 'No news & event found');
    }

    public function actionStudyMaterialDispatch()
    {
        $this->getStudentProfile();
        $data = [
            'dispatch_details' => [
                'is_books_sent' => $this->studentProfile->is_books_sent,
                'dispatch_date' => ($this->studentProfile->dispatch_date ? date('D M Y', strtotime($this->studentProfile->dispatch_date)) : null),
                'book_status' => $this->studentProfile->book_status,
                'post_office' => $this->studentProfile->post_office,
                'tracking_no' => $this->studentProfile->tracking_no
            ],
            'external_links' => [
                [
                    'title' => 'Download Study Material',
                    'link' => 'https://www.nios.ac.in/online-course-material.aspx'
                ],
                [
                    'title' => 'Sample Question Papers',
                    'link' => 'https://nios.ac.in/student-information-section/question-paper-of-previous-year-examination-academic.aspx'
                ],
                [
                    'title' => 'Book Price List',
                    'link' => 'http://frontend.sdmis.com/static/dist/images/pdf/price-listV2.pdf'
                ],
                [
                    'title' => 'Track Here',
                    'link' => 'https://www.indiapost.gov.in/_layouts/15/dop.portal.tracking/trackconsignment.aspx'
                ]
            ]
        ];

        return $this->successReponse(
            $this->statusCode,
            $data
        );
    }

    protected function getStudentProfile()
    {
         if(!empty($this->model)){
            $this->studentProfile = \common\models\StudentProfile::findByStudentId($this->model->id,[
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
        }
    }
}
