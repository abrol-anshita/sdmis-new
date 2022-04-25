<?php

namespace api\modules\student\controllers;

use Yii;

/**
 * Description of UploadFileController
 *
 * @author Anshita
 */
class TejasviniController extends BaseApiController
{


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
        return parent::beforeAction($action);
    }

    public function actionStudentDetails()
    {

        if (!Yii::$app->request->isPost) {
            return $this->failedResponse('ERR001');
        }

        $requestedParams = \Yii::$app->request->post();

        if (!isset($requestedParams['id']) && empty($requestedParams['id'])) {
            return $this->failedResponse('ERR008');
        }

        $logStudentProfile = \common\models\LogStudentProfile::findById($requestedParams['id']);

        if (!isset($logStudentProfile) || empty($logStudentProfile)) {
            return $this->failedResponse('ERR009', 'Invalid Student Id');
        }

        if (!isset($logStudentProfile['student_id']) || empty($logStudentProfile['student_id'])) {
            return $this->failedResponse('ERR010', $logStudentProfile['error']);
        }

        $studentModel = \common\models\Student::findById($logStudentProfile['student_id']);

        // print_r([
        //         'reference_no' => $studentModel['reference_no'],
        //         'enrollment_no' => $studentModel['enrollment_no'],
        //         'study_center' => \common\models\StudyCenter::getCode($studentModel['study_center_id']),
        //         'stream' => $studentModel['stream_code'],
        //         'block' => $studentModel['block_code'],
        //         'payment_status' => \common\models\Student::getPaymentStatus($studentModel['pay_status']),
        //     ]);die;

        return $this->successReponse(
            $this->statusCode,
            [
                'reference_no' => $studentModel['reference_no'],
                'enrollment_no' => $studentModel['enrollment_no'],
                'study_center' => \common\models\StudyCenter::getCode($studentModel['study_center_id']),
                'stream' => $studentModel['stream_code'],
                'block' => $studentModel['block_code'],
                'payment_status' => \common\models\Student::getPaymentStatus($studentModel['pay_status']),
            ],
            ' Student data duccessfully fetched'
        );
    }

    public function actionAllStudentDetails()
    {

        $logStudentProfiles = \common\models\LogStudentProfile::find()->where(['status' => \common\models\LogStudentProfile::STATUS_APPROVED])->all();
        // print_r($logStudentProfiles);die;

        if (!isset($logStudentProfiles) || empty($logStudentProfiles) || count($logStudentProfiles) == 0) {
            return $this->failedResponse('ERR009', 'No record found');
        }

        $students = [];
        foreach ($logStudentProfiles as $lsk => $logStudentProfile) {
            // print_r($logStudentProfile->student);
            // die;
            $students[$lsk] = [
                'reference_no' => $logStudentProfile->student->reference_no,
                'enrollment_no' => $logStudentProfile->student->enrollment_no,
                'study_center' => \common\models\StudyCenter::getCode($logStudentProfile->student->study_center_id),
                'stream' => $logStudentProfile->student->stream_code,
                'block' => $logStudentProfile->student->block_code,
                'payment_status' => \common\models\Student::getPaymentStatus($logStudentProfile->student->pay_status),
            ];
        }

        return $this->successReponse(
            $this->statusCode,
            $students,
            ' Student data duccessfully fetched'
        );
    }
}
