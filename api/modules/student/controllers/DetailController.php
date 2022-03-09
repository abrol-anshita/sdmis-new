<?php

namespace api\modules\student\controllers;

use Yii;
use common\models\caching\ModelCache;
use common\models\Student;
use common\models\StudentSubject;

class DetailController extends BaseApiController
{
    const DOC_TYPE_TRANSACTION = 'transaction';
    const DOC_TYPE_MARKSHEET = 'marksheet';
    const DOC_TYPE_ADMIT_CARD = 'admitcard';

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
            'authToken' => $this->model->auth_key,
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
            'study_center' => []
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
            'authToken' => $this->model->auth_key,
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
            $paymentDetails[] = [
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
            throw new \components\exceptions\AppException('You are not allowed to access this url.', 403);
        }

        $applicationStatus = $this->model->application_status;
        if ($applicationStatus == Student::APPLICATION_STATUS_REJECTED || $applicationStatus == Student::APPLICATION_PERMANENTLY_REJECTED) {
            throw new \components\exceptions\AppException('You are not allowed to access this url.', 403);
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
                'created_on' => date('d-m-Y h:i:s A', $notificationModel['created_on']),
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
}
