<?php

namespace api\modules\student\controllers;

use Yii;
use common\models\caching\ModelCache;
use common\models\Student;
use common\models\StudentSubject;

class DetailController extends BaseApiController
{
    public function beforeAction($action)
    {
        $this->postType = FALSE;
        $this->encryption = TRUE;
        $this->basicAuthorization = TRUE;
        
        return parent::beforeAction($action);
    }

    public function actionGetDetailByReference()
    {
        if (!Yii::$app->request->isPost) {
            return $this->failedResponse('ERR001', 'No Argument Passed');
        }

        $referenceNosJson = \Yii::$app->request->post('referenceNumbers');
        $referenceNos = json_decode($referenceNosJson);
        if (empty($referenceNos) && !is_array($referenceNos)) {
            return $this->failedResponse('ERR001', 'No Reference No found');;
            // add error msg here
        }
        $queryParams = [
            'selectCols' => [
                'id',
                'reference_no AS referenceNumber',
                'name',
                'is_books_sent AS isBookSent',
                'course_code AS courseCode',
                'medium_code AS MediumCode'
            ],
            'referenceNo' => $referenceNos,
            'resultCount' => ModelCache::RETURN_ALL

        ];

        $studentData = Student::findByKeys($queryParams);

        if (empty($studentData)) {
            return $this->failedResponse('ERR002', 'Invalid reference nos.');;
            // invalid reference nos
        }
        $j = 0;
        foreach ($studentData as $student) {
            $studentSubjects = StudentSubject::findByStudentId($student['id'], ['resultCount' => ModelCache::RETURN_ALL]);
            if (!empty($studentSubjects)) {
                $i = 1;
                foreach ($studentSubjects as $studentSubject) {
                    $studentData[$j]['subjects'][$i] = $studentSubject['subject_code'];
                    $i++;
                }
            }
            unset($studentData[$j]['id']);
            $j++;
        }

        return $this->successReponse(
            $this->statusCode,
            [
                'student' => $studentData,
            ]
        );
    }

    public function actionPaymentHistory()
    {
        // print_r($this->model);die;
        $paymentModels = \common\models\Transaction::getAllSuccessfulTransaction($this->model->id);
        $paymentDetails = [];
        foreach($paymentModels as $paymentModel) {
            $paymentDetails[] = [
                'transaction_id' => $paymentModel['transaction_id'],
                'module' => $paymentModel['module'],
                'amount' => $paymentModel['amount'],
                'status' => $paymentModel['status'],
                'created_on' => date('d-m-Y', $paymentModel['created_on'])
            ];
        }

        return $this->successReponse(
            $this->statusCode,
            [
                'paymentDetails' => $paymentDetails,
            ]
        );
    }
}
