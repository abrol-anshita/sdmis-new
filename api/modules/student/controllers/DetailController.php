<?php

namespace api\modules\student\controllers;

use Yii;
use common\models\caching\ModelCache;
use common\models\Student;
use common\models\StudentSubject;

class DetailController extends BaseApiController
{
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
            'study_center' => [],
            'print_options' => [
                ["type" => self::DOC_TYPE_TRANSACTION, "title" => 'Payment Reciept'],
                ["type" => self::DOC_TYPE_ADMISSION_FORM, "title" => 'Admission Form'],
                ["type" => self::DOC_TYPE_ID_CARD, "title" => 'ID Card'],
                ["type" => self::DOC_TYPE_PCP_HALL_TICKET, "title" => 'PCP Hall Ticket'],
                ["type" => self::DOC_TYPE_THEORY_HALL_TICKET, "title" => 'Theory Hall Ticket'],
                ["type" => self::DOC_TYPE_PRACTICAL_HALL_TICKET, "title" => 'Practical Hall Ticket'],
            ],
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
        $paymentDetails = [];
        foreach ($paymentModels as $paymentModel) {
            $paymentDetails[$paymentModel['module']][] = [
                'transaction_id' => $paymentModel['transaction_id'],
                'module' => $paymentModel['module'],
                'amount' => $paymentModel['amount'],
                'status' => $paymentModel['status'],
                'created_on' => date('d-m-Y h:i:s A', $paymentModel['created_on'])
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
            return $this->failedResponse('ERR080', 'You are not allowed to access eservices');
        }

        $applicationStatus = $this->model->application_status;
        if ($applicationStatus == Student::APPLICATION_STATUS_REJECTED || $applicationStatus == Student::APPLICATION_PERMANENTLY_REJECTED) {
            return $this->failedResponse('ERR081', 'You are not allowed to access eservices');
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
        $doc_type = 'transaction';

        $printContent = '';
        if ($doc_type == self::DOC_TYPE_TRANSACTION) {
            $printContent = $this->_getPaymentReciept();
        }

        if (!empty($printContent)) {
            return $this->successReponse(
                $this->statusCode,
                [
                    'content' => base64_encode($printContent)
                ]
            );
        }
    }

    private function _getPaymentReciept()
    {

        $transactionId = '16a832305f96f46ec2071bcf49544b3308bb30fa41295d3890ca8168edfaa9b84024442';

        $transactionId = Yii::$app->security->validateData($transactionId, Yii::$app->params['hashKey']);

        if (!$transactionId) {
            throw new \components\exceptions\AppException('Invalid payment details');
        }

        $paymentDetails = \common\models\Transaction::findById($transactionId, [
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

    public function actionNotification()
    {
        $notificationModels = \common\models\Notification::getStudentAllOtherComments($this->model->id);

        $notifications = [];
        foreach ($notificationModels as $notificationModel) {
            $notifications[] = [
                'id' => $notificationModel['id'],
                'type' => $notificationModel['type'],
                'message' => $notificationModel['message'],
                'created_on' => date('D M Y h:i A', $notificationModel['created_on']),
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
        foreach($pcpModels as $pk=>$pcpModel) {
            $pcpDetails[$pk] = [
                'pcp_batch_guid' => $pcpModel->pcpBatch->guid,
                'pcp_batch_name' => $pcpModel->pcpBatch->name,
                'course_code' => $pcpModel->pcpBatch->course_code,
                'course_code' => $pcpModel->pcpBatch->courseCode->name,
                'pcp_updated' => date('d-m-Y h:i', $pcpModel->pcpBatch->modified_on),
                'calendar_list' => []
            ];
            foreach($pcpModel->pcpBatch->pcpCalendars as $pcpCalendar) {
                $pcpDetails[$pk]['calendar_list'][] = [
                    'date' => $pcpCalendar->date,
                    'start_time' => $pcpCalendar->start_time,
                    'end_time' => $pcpCalendar->end_time,
                    'tutor_name' => $pcpCalendar->tutor_name,
                    'date' => $pcpCalendar->date,
                    'updated' => date('d-m-Y h:i', $pcpCalendar->modified_on)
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
    }

    public function actionTMAStatus()
    {
        //$model = \common\models\PcpBatchStudent::findByStudentId(565601, ['resultCount' => ModelCache::RETURN_ALL, 'resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
        $subjectModels = \common\models\StudentSubject::findByStudentId($this->model->id, ['resultCount' => ModelCache::RETURN_ALL, 'resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
        $pcpDetails = [];
        foreach($subjectModels as $sk=>$subjectModel) {
            $pcpDetails[$pk] = [
                'pcp_batch_guid' => $pcpModel->pcpBatch->guid,
                'pcp_batch_name' => $pcpModel->pcpBatch->name,
                'course_code' => $pcpModel->pcpBatch->course_code,
                'course_code' => $pcpModel->pcpBatch->courseCode->name,
                'pcp_updated' => date('d-m-Y h:i', $pcpModel->pcpBatch->modified_on),
                'calendar_list' => []
            ];
            foreach($pcpModel->pcpBatch->pcpCalendars as $pcpCalendar) {
                $pcpDetails[$pk]['calendar_list'][] = [
                    'date' => $pcpCalendar->date,
                    'start_time' => $pcpCalendar->start_time,
                    'end_time' => $pcpCalendar->end_time,
                    'tutor_name' => $pcpCalendar->tutor_name,
                    'date' => $pcpCalendar->date,
                    'updated' => date('d-m-Y h:i', $pcpCalendar->modified_on)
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
    }

}
