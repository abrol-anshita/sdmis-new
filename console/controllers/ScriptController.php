<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace console\controllers;

use Yii;
use common\models\Student;
use common\models\Transaction;

/**
 * Description of ScriptController
 *
 * @author Nitish Mallick
 */
class ScriptController extends \yii\console\Controller
{
    public function actionIndex()
    {
//        (new \common\models\OndemandAwardMedia)->createSchedulerJob();
        (new \common\models\OndemandAwardMedia)->downloadAndProcessResultFile(2);
    }

    public function actionGenerateReferenceNo()
    {
        $students = Student::find()
                        ->select('id')
                        ->where(['pay_status' => 1, 'existing_learner' => 0])
                        ->andWhere('reference_no IS NULL')
                        ->andWhere('regional_code is NOT NULL')
                        ->andWhere('regional_code = 105')
//                ->andWhere(['>', 'id', 436482])
//                ->orderBy(['stream_code' => SORT_ASC])
                        ->asArray()->all();
//        var_dump($students->createCommand()->getRawSql());die;
//        var_dump(count($students));die;
        foreach ($students as $value) {
            Student::generateReferenceNumberCopy($value['id']);
        }
    }

    public function actionGenerateSingleReferenceNo($id)
    {
        Student::generateReferenceNumber($id);
    }

    public function actionCopyCountryName()
    {
        $district = \common\models\location\District::find()->all();
//        var_dump(count($district));
        foreach ($district as $key => $value) {
//            var_dump($value, $value->country_code);die;
            if (empty($value->country_code)) {
                $countryCode = substr($value->state_code, 0, 2);
                if ($countryCode == '91') {
                    $value->country_code = (int) $countryCode;
//                    if($value->validate()){
//                        var_dump($value);die;
//                    }else{
//                        var_dump($value->getErrors());die;
//                    }
                    $value->save();
                }
//                var_dump($countryCode);die;
            }//die('here');
        }
    }

    public function actionAddPublicExamCenterUser()
    {
        $successCount = 0;
        $publicExamCenters = \common\models\PublicExamCenter::find()
                        ->select('code')
                        ->where(['exam_year' => 2019])
                        ->andWhere(['like', 'code', '121A'])
                        ->asArray()->all();
//        print"<pre>";var_dump(count($publicExamCenters));die;
        foreach ($publicExamCenters as $key => $examCenter) {
            $userConnectionExist = \common\models\UserConnection::find()
                    ->where(['public_exam_center_code' => $examCenter['code']])
                    ->asArray()
                    ->one();
            if (!empty($userConnectionExist)) {
                continue;
            }

            $model = new \frontend\modules\admin\models\UserForm;
            $model->username = $examCenter['code'];
            $model->firstname = 'Public Exam Center';
            $model->lastname = 'N/A';
            $model->email = "public_exam{$examCenter['code']}@nios.ac.in";
            $model->status = \common\models\caching\ModelCache::IS_ACTIVE_YES;

            $examOriginal = (new \yii\db\Query())
                    ->select(['cent_login', 'password'])
                    ->from('cent_a19')
                    ->where(['cent_login' => $examCenter['code']])
                    ->one();
//            print"<pre>";var_dump($examOriginal);die;
            if (!empty($examOriginal)) {
                $model->password = $examOriginal['password'];
            }
            else {
                $model->password = $examCenterCode . '@2019';
            }

            $model->verifypassword = $model->password;
            $model->role_id = \common\models\Role::ROLE_PUBLIC_EXAM_CENTER;
            $model->public_exam_center_code = $examCenter['code'];
//            if($model->validate()){
//                print"<pre>";var_dump($model);die;
//            }else{
//                print"<pre>";var_dump($model->getErrors());die;
//            }

            if ($model->validate() && $model->save()) {
                $successCount++;
            }
        }
        echo "{$successCount} public exam center users added";
        exit();
    }

    public function actionRepairEnrollment()
    {
        $rows = (new \yii\db\Query())
                ->select(['*'])
                ->from('enrollmentno_correction')
                ->orderBy(['study_center_id' => SORT_ASC, 'course_code' => SORT_DESC])
                ->all();
        $i = 0;
//        $transaction = Yii::$app->db->beginTransaction();
        try {
            foreach ($rows as $key => $value) {
                $studentData = Student::find()->where([
                            'stream_code' => 1,
                            'block_code' => 1,
                            'course_code' => $value['course_code'],
                            'pay_status' => 1,
                            'existing_learner' => 0,
                            'study_center_id' => $value['study_center_id']
                        ])
                        ->andWhere(['in', 'application_status', [1, 5]])
                        ->andWhere('enrollment_no IS NOT NULL')
                        ->asArray()
                        ->all()
                ;
                if (empty($studentData)) {
                    continue;
                }
                $enrollments = \yii\helpers\ArrayHelper::getColumn($studentData, 'enrollment_no');
                $break = $this->getBreakPoint($enrollments);

                if ($break) {
                    if (strlen($break) == 1) {
                        $break = '00' . $break;
                    }
                    elseif (strlen($break) == 2) {
                        $break = '0' . $break;
                    }

                    $newEnrollmentNo = substr($value['ex_enrollment_no'], 0, 9) . $break;
                    $studentCheck = Student::find()->where(['enrollment_no' => $newEnrollmentNo])->asArray()->one();
                    if (empty($studentCheck)) {
                        $query = "UPDATE student set enrollment_no = '{$newEnrollmentNo}' where id={$value['student_id']}";
                        Yii::$app->db->createCommand($query)->execute();
//                        $transaction->commit();
                        echo ++$i . '  student_id: ' . $value['student_id'] . ' study_center_id: ' . $value['study_center_id'] . ' ' . $value['ex_enrollment_no'] . ' ----> ' . $newEnrollmentNo . "\n";
                    }
                }
            }
        }
        catch (\Exception $ex) {
//            $transaction->rollBack();
        }
    }

    private function getBreakPoint($enrollments)
    {
        if (empty($enrollments)) {
            return false;
        }
        $data = [];
        foreach ($enrollments as $key => $value) {
            $data[] = substr($value, -3);
        }

        if (empty($data)) {
            return false;
        }

        for ($i = 1; $i <= 500; $i++) {
            if (!in_array($i, $data)) {
                return $i;
            }
        }

        return false;
    }

    public function actionRepairExamSubject()
    {

//        $studentIds = [97758,168949,175815,200134,320970,387565,389850,428958,465158,515358,577110,597644,604078,605497,608667,
//            616482,638987,693227,693259,708174];
//        
//        $studentFees = \common\models\StudentFee::find()
//                ->where(['module' => 'EXAM_FEE', 'status' => 1])
//                ->andWhere(['IN', 'student_id', $studentIds])
//                ->andWhere('other_details IS NULL')
//                ->asArray()
//                ->all();
//        print"<pre>";var_dump($studentFees);die;
//        foreach ($studentFees as $key => $studentFee) {
//            echo $studentFee['student_id']."," ;
//            
//            if(!empty($studentFee['other_details'])){
//                $otherDetails = \yii\helpers\Json::decode($studentFee['other_details']);
//                if(!empty($otherDetails)){
//                   \common\models\StudentExamSubject::saveData($otherDetails);
//                    $studentModel = Student::findById($studentFee['student_id'], [
//                                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
//                    ]);
//                    if ($studentModel->is_result == Student::IS_RESULT_PASS) {
//                        $studentModel->is_result = Student::IS_RESULT_PASS_ATTEMPTED;
//                    }
//                    else if ($studentModel->is_result == Student::IS_RESULT_FAIL) {
//                        $studentModel->is_result = Student::IS_RESULT_FAIL_ATTEMPTED;
//                    }
//                    else {
//                        $studentModel->is_result = Student::IS_RESULT_ATTEMPTED;
//                    }
//                    $studentModel->save(true, ['is_result']); 
//                }
//            }
//        }


        try {
            $transaction = Yii::$app->db->beginTransaction();

            $query = \common\models\TestExamSubjectFee::find()
                    ->where('unpaid_subjects > exam_subjects')
                    ->asArray();
            $data = $query->all();
            foreach ($data as $value) {
                $studentFees = \common\models\StudentFee::findByStudentId($value['student_id'], [
                            'module' => \common\models\StudentFee::MODULE_EXAM_FEE,
                            'payStatus' => \common\models\StudentFee::STATUS_PAID,
                            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
                ]);
                if (!empty($studentFees)) {
                    $this->__updateFee($studentFees);
                }
            }
            $transaction->commit();
        }
        catch (\Exception $ex) {
            $transaction->rollBack();
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    private function __updateFee($studentFees)
    {
        foreach ($studentFees as $key => $studentFee) {
            if ($studentFee['status'] != \common\models\StudentFee::STATUS_PAID || empty($studentFee['other_details'])) {
                continue;
            }
            \common\models\StudentExamSubject::saveData(\yii\helpers\Json::decode($studentFee['other_details']));
        }
    }

    public function actionUpdateTransaction()
    {
        $transactions = Transaction::find()
                ->innerJoin('student_fee', 'student_fee.id = transaction.student_fees_id')
                ->where(['student_fee.module' => 'EXAM_FEE'])
                ->andWhere(['transaction.status' => 'FAILED'])
                ->andWhere(['>=', 'transaction.created_on', 1558440000])
                ->andWhere(['like', 'transaction.response', '"status":"success"'])
                ->all();
        foreach ($transactions as $key => $transaction) {
            $transaction->status = \common\models\Transaction::TYPE_STATUS_PAID;
            $transaction->is_consumed = \common\models\Transaction::IS_CONSUMED_YES;
            if ($transaction->save(true, ['status', 'is_consumed'])) {
                \common\models\Transaction::processAfterTransaction($transaction->student_id, $transaction->id);
            }
            echo "Student Id: {$transaction->student_id}" . '<br>';
        }
    }

    public function actionCheckScheduler()
    {
        $transactionObj = new Transaction;
        $transactionObj->processPayuScheduler(2217863, 'HDFC');
    }

    public function actionUpdateOde()
    {
        $transactions = Transaction::find()
                ->select(['transaction.id', 'transaction.student_id', 'transaction.requested_data'])
                ->innerJoin('student_fee', 'student_fee.id = transaction.student_fees_id')
                ->where(['student_fee.status' => 1])
                ->andWhere('student_fee.module = "ONDEMAND_BOOK" OR student_fee.module = "RE_APPEAR"')
                ->andWhere(['student_fee.academic_year_code' => 2019])
                ->asArray()
                ->all();

        foreach ($transactions as $transaction) {
            $odeData = [];
            if (!empty($transaction['requested_data'])) {
                $requestedData = \yii\helpers\Json::decode($transaction['requested_data']);
                $odeData = !empty($requestedData['onDemandData']) ? $requestedData['onDemandData'] : [];
                if (empty($odeData)) {
                    echo "No Ode Data Found: " . $transaction['student_id'] . "\n";
                    continue;
                }
            }
            else {
                $transactionDetails = \common\models\TransactionDetail::findByTransactionId($transaction['id']);
                if (empty($transactionDetails)) {
                    echo "No Transaction detail Data Found: " . $transaction['student_id'] . "\n";
                }
                $requestedData = \yii\helpers\Json::decode($transactionDetails['request_data']);
                $odeData = !empty($requestedData['onDemandData']) ? $requestedData['onDemandData'] : [];
                $odeData = $requestedData['onDemandData'];
                if (empty($odeData)) {
                    echo "No Ode Data Found: " . $transaction['student_id'] . "\n";
                    continue;
                }
            }
            if ($odeData['proposeDate'] < date('Y-m-d')) {
                continue;
            }
            $examOnDemandExists = \common\models\ExamOnDemand::find()
                    ->where([
                        'exam_center_code' => $odeData['examCenterCode'],
                        'student_id' => $odeData['studentId'],
                        'proposed_date' => $odeData['proposeDate'],
                        'subject_code' => $odeData['subjectCode']
                    ])
                    ->exists();
            if ($examOnDemandExists) {
                continue;
            }
            \common\models\ExamOnDemand::addReappearRecord($transaction['student_id'], $odeData);
            echo "Ode Exam Updated for: " . $transaction['student_id'] . ", " . $odeData['subjectCode'] . ", " . $odeData['proposeDate'] . "\n";
        }
    }

    public function actionUpdateUnprocessedTransactions()
    {
        $transactionModels = Transaction::findByIsProcessed(Transaction::IS_PROCESSED_RECHECK, [
                    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
                    'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
        ]);
        if (empty($transactionModels)) {
            echo 'No Unprocessed Transactions found';
            return;
        }
        $count = 0;
        try {
            $transaction = Yii::$app->db->beginTransaction();
            foreach ($transactionModels as $key => $transactionModel) {
                $transactionModel->is_processed = Transaction::IS_PROCESSED;
                if ($transactionModel->save(true, ['is_processed'])) {
                    Transaction::processAfterTransaction($transactionModel->student_id, $transactionModel->id);
                }
                $count += 1;
            }
            $transaction->commit();
        }
        catch (\Exception $ex) {
            $transaction->rollBack();
            throw new \components\exceptions\AppException($ex->getMessage());
        }
        echo $count . ' Transactions Processed';
    }
    
    public function actionTest()
    {
//        try{
//            $transaction = Yii::$app->db->beginTransaction();
//                \common\models\StudentEservice::processAfterEServicePayment([
//                    'studentFeeId' => 1628862,
//                    'studentId' => 498176
//                ]);
//            \common\models\Student::processAfterRegistrationPayment([
//                    'studentId' => 1543403, 
//                    'studentFeeId' => 3329415
//            ]);
//            $transaction->commit();
//        } catch (\Exception $ex) {
//            $transaction->rollBack();
//            throw new \components\exceptions\AppException($ex->getMessage());
//        }
//        die;
//        $verifier = \common\models\User::getVerifier(1);
//        pr($verifier);
//        try {
//            $transaction = Yii::$app->db->beginTransaction();
//            Transaction::processAfterTransaction(62103, 2525343);
//        }catch (\Exception $ex) {
//            $transaction->rollBack();
//            throw new \components\exceptions\AppException($ex->getMessage());
//        }
//        \common\models\StudentEservice::processAfterEServicePayment([
//                            'studentFeeId' => 1628862,
//                            'studentId' => 498176
//                        ]);
//        die('single case ended');
        
        $data = \common\models\StudentFee::find()
                ->select(['student_fee.id', 'student_fee.student_id', 'student_fee.other_details'])
                ->leftJoin('student_eservice', 'student_fee.student_id = student_eservice.student_id AND student_fee.id = student_eservice.student_fees_id')
                ->where(['student_fee.`module`' => 'E_SERVICES', 'student_fee.`status`' => 1])
                ->andWhere('student_eservice.student_id IS NULL')
                ->andWhere('student_eservice.student_fees_id IS NULL')
                ->andWhere(['like', 'student_fee.`other_details`', '"eservice_id":26'])
                ->asArray()
                ->all();
        $i = 0;
//        pr(count($data));
        try {
            $transaction = Yii::$app->db->beginTransaction();
            if(!empty($data)){
                foreach ($data as $key => $value) {
                    if(!empty($value['other_details'])){
                        echo $value['id'].' ---'.$value['student_id']."\n";
                        \common\models\StudentEservice::processAfterEServicePayment([
                            'studentFeeId' => $value['id'],
                            'studentId' => $value['student_id']
                        ]);
                        $i++;
                    }
                }
                $transaction->commit();
            }
        }
        catch (\Exception $ex) {
            $transaction->rollBack();
            throw new \components\exceptions\AppException($ex->getMessage());
        }
        
        echo $i.' Records updated !!';
        
//        $academicYears = \common\models\AcademicYear::getAcademicYearDropdown([
//            'disallowStatus' => true,
//            'forceCache' => true,
//            'cacheTime' => \common\models\caching\ModelCache::CACHE_FOR_1HR
//        ]);
//        
//        print"<pre>";var_dump($academicYears);die;
//
//        $cscObj =  new \components\cscwallet\CscWallet(['paymentMethod' => \common\models\StudentFee::PAYMENT_MODE_CSC_WALLET]);
//        $result = $cscObj->get_status('5672e6bc9d60f2f9ead3', '9287153321722112');
//        pr($result);

    }
    
    public function actionTestImage()
    {
        $mediaProcessModel = new \common\models\MediaProcess;
        $mediaProcessModel->processImages([2037144]);
    }
    
    public function actionUpdatePcpCentre($eligibleCentres, $blockCode)
    {
       $academicYear = \common\models\AcademicYear::getActiveAcademicYearCode(\common\models\Stream::STREAM_1CODE);
       foreach($eligibleCentres as $studyCentreId){
              Yii::$app->db->createCommand()
                  ->update('student', ['pcp_centre_id' => $studyCentreId], 
                          ['study_center_id' => $studyCentreId, 
                           'course_code' => \common\models\Course::SENIOR_SECONDARY,
                            'academic_year_code' => $academicYear,
                            'block_code' => $blockCode,
                            'stream_code' => \common\models\Stream::STREAM_1CODE,
                             'pcp_centre_id' => null])
                  ->execute();
              
              Yii::$app->db->createCommand()
                  ->update('student', ['pcp_centre_id' => $studyCentreId], 
                          ['study_center_id' => $studyCentreId, 
                           'course_code' => \common\models\Course::SECONDARY,
                            'academic_year_code' => $academicYear,
                            'block_code' => $blockCode,
                            'stream_code' => \common\models\Stream::STREAM_1CODE,
                             'pcp_centre_id' => null])
                  ->execute();
       }
    }

}
