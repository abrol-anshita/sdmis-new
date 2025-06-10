<?php

namespace console\controllers;

use Yii;
use common\models\BeanstalkJob;

/**
 * Description of AmazonSqsController
 *
 * @author Pawan Kumar
 */
class QueueWorkerController extends \yii\console\Controller
{
    const JOB_ERROR = 0;
    const JOB_SUCCESS = 1;
    const MAX_COUNT_GC = 100; //To avoid memory leaks, the process will exist after MAX_COUNT_GC executions

    public function actionIndex()
    {
        $gcCounter = 0;
        while (TRUE) {

            //Retrive a message/job from queue. there is a long polling of 15 seconds enabled at queue level.
            $result = Yii::$app->amazonSqs->receiveMessages();

            //lets close the db connection after getting the messags
            Yii::$app->db->close();

            //increasing the number of times a process has executed.
            $gcCounter++;

            if (isset($result['Messages']) && !empty($result['Messages'])) {
                $messages = $result['Messages'];
                foreach ($messages as $message) {
                    if (!isset($message['MessageId']) || empty($message['Body'])) {
                        continue;
                    }

                    $messageId = $message['MessageId'];
                    $receiptHandle = $message['ReceiptHandle']; // Required to delete a message
                    $body = \yii\helpers\Json::decode($message['Body']);

                    if (!isset($body['tubeName']) || empty($body['tubeName'])) {
                        continue;
                    }

                    $tube = $body['tubeName'];
                    $beanstalkJobId = $body['beanstalkJobId'];

                    try {

                        //Check job is in waiting condition
                        $checkBeanstalkCount = 0;
                        while ($checkBeanstalkCount < 3) {
                            $beanstalkJobArr = BeanstalkJob::getJobByBeanstalkID($beanstalkJobId);
                            if (empty($beanstalkJobArr) && $beanstalkJobId > 0) {
                                sleep(2);
                                $checkBeanstalkCount++;
                            } else {
                                break;
                            }
                        }

                        //Delete from amazon if db record absent, or job has error, or job is completed
                        if (empty($beanstalkJobArr) || $beanstalkJobArr['is_completed'] == BeanstalkJob::JOB_ERROR || $beanstalkJobArr['is_completed'] == BeanstalkJob::JOB_COMPLETED) {
                            if (isset($receiptHandle) && !empty($receiptHandle)) {
                                Yii::$app->amazonSqs->deleteMessage($receiptHandle);
                            }
                            continue;
                        }
                        //Job is in process && created less then 15 mins ago then skip
                        if ($beanstalkJobArr['is_completed'] == BeanstalkJob::JOB_IN_PROCESS &&  time() < ($beanstalkJobArr['created_at'] + 15 * 60)) {
                            continue;
                        }

                        //Update job to in process
                        BeanstalkJob::setJobInProcess($messageId, $beanstalkJobId);

                        //Execute specific worker based on tube
                        switch ($tube) {
                            case BeanstalkJob::PAYMENT_SCHEDULER:
                                self::processScheduler($body, $messageId);
                                break;
                            // case BeanstalkJob::PAYMENT_PUSH:
                            //     self::processPaymentPush($body, $messageId);
                            //     break;
                            case BeanstalkJob::STUDENT_SCHEDULER:
                                self::processStudentScheduler($body, $messageId);
                                break;
                            case BeanstalkJob::UPLOADED_RESULT_FILE_SCHEDULER:
                                self::processUploadedResultFile($body, $messageId);
                                break;
                            case BeanstalkJob::RESULT_SCHEDULER:
                                self::processResultBasketToLive($body, $messageId);
                                break;
                            case BeanstalkJob::MEDIA_PROCESS_SCHEDULER:
                                self::processMediaScheduler($body, $messageId);
                                break;
                            case BeanstalkJob::ODE_AWARD_SCHEDULER:
                                self::processUploadedOdeAwardFile($body, $messageId);
                                break;
                            case BeanstalkJob::TRANSACTION_REFUND_SCHEDULER:
                                self::processTransactionRefund($body, $messageId);
                                break;
                            case BeanstalkJob::OTHER_TRANSACTION_REFUND_SCHEDULER:
                                self::processOtherTransactionRefund($body, $messageId);
                                break;
                            case BeanstalkJob::BULK_PAYMENT_SCHEDULER:
                                self::processBulkPaymentScheduler($body, $messageId);
                                break;
                            case BeanstalkJob::BOOK_STATUS_SCHEDULER:
                                self::processBookStatusScheduler($body, $messageId);
                                break;
                            case BeanstalkJob::STUDENT_DELETE:
                                self::processStudentDeleteScheduler($body, $messageId);
                                break;
                            case BeanstalkJob::BULK_RESULT_PLA_UPDATE_SCHEDULER:
                                self::processBulkResultPlaUpdateScheduler($body, $messageId);
                                break;
                            default:
                                throw new \components\exceptions\LogException("Invalid SQS Queue Message Tube Name : " . $tube);
                        }
                    } catch (\Exception $ex) {
                        BeanstalkJob::appendJobLog($messageId, $beanstalkJobId, $ex->getMessage());
                        BeanstalkJob::setJobAsError($messageId, $beanstalkJobId);
                    }

                    //Delete a message, deletion is mandatory else message will be returned again & again
                    //NOTE: message will never be deleted by amazon                    
                    if (isset($receiptHandle) && !empty($receiptHandle)) {
                        Yii::$app->amazonSqs->deleteMessage($receiptHandle);
                    }

                    //lets close the db connection if any model opened any connection
                    Yii::$app->db->close();
                }
            } else if (Yii::$app->amazonSqs->error !== null) {
                throw new \components\exceptions\LogException("SQS Queue Error : " . Yii::$app->amazonSqs->error);
            }

            if ($gcCounter >= self::MAX_COUNT_GC) {
                break;
            }
        }
    }

    private static function processScheduler($data, $jobId)
    {
        if (empty($data) || empty($jobId)) {
            return self::JOB_ERROR;
        }

        if (!isset($data['transactionData']) || empty($data['transactionData'])) {
            return self::JOB_ERROR;
        }

        if (!isset($data['paymentApi']) || empty($data['paymentApi'])) {
            return self::JOB_ERROR;
        }

        $beanstalkJobId = isset($data['beanstalkJobId']) ? $data['beanstalkJobId'] : NULL;
        try {
            $transactionModel = new \common\models\Transaction;
            if (!$transactionModel->processScheduler($data['transactionData'], $data['paymentApi'])) {
                BeanstalkJob::setJobAsError($jobId, $beanstalkJobId);
                BeanstalkJob::appendJobLog($jobId, $beanstalkJobId, $transactionModel->schedulerJobError);
                return self::JOB_ERROR;
            }
            BeanstalkJob::setJobAsCompleted($jobId, $beanstalkJobId);
        } catch (\Exception $ex) {
            BeanstalkJob::appendJobLog($jobId, $beanstalkJobId, $ex->getMessage());
            BeanstalkJob::setJobAsError($jobId, $beanstalkJobId);
            return self::JOB_ERROR;
        }

        return self::JOB_SUCCESS;
    }

    private static function processPaymentPush($data, $jobId)
    {
        if (empty($data) || empty($jobId)) {
            return self::JOB_ERROR;
        }

        if (!isset($data['transactionData']) || empty($data['transactionData'])) {
            return self::JOB_ERROR;
        }

        if (!isset($data['paymentApi']) || empty($data['paymentApi'])) {
            return self::JOB_ERROR;
        }

        $beanstalkJobId = isset($data['beanstalkJobId']) ? $data['beanstalkJobId'] : NULL;
        try {
            $transactionModel = new \common\models\Transaction;
            if (!$transactionModel->processScheduler($data['transactionData'], $data['paymentApi'])) {
                BeanstalkJob::setJobAsError($jobId, $beanstalkJobId);
                BeanstalkJob::appendJobLog($jobId, $beanstalkJobId, $transactionModel->schedulerJobError);
                return self::JOB_ERROR;
            }
            BeanstalkJob::setJobAsCompleted($jobId, $beanstalkJobId);
        } catch (\Exception $ex) {
            BeanstalkJob::appendJobLog($jobId, $beanstalkJobId, $ex->getMessage());
            BeanstalkJob::setJobAsError($jobId, $beanstalkJobId);
            return self::JOB_ERROR;
        }

        return self::JOB_SUCCESS;
    }

    private static function processStudentScheduler($data, $jobId)
    {
        if (empty($data) || empty($jobId)) {
            return self::JOB_ERROR;
        }

        if (!isset($data['studentData']) || empty($data['studentData'])) {
            return self::JOB_ERROR;
        }

        $beanstalkJobId = isset($data['beanstalkJobId']) ? $data['beanstalkJobId'] : NULL;
        try {

            $studentModel = new \common\models\Student;
            if (!$studentModel->processStudentData($data['studentData'])) {
                BeanstalkJob::setJobAsError($jobId, $beanstalkJobId);
                BeanstalkJob::appendJobLog($jobId, $beanstalkJobId, $studentModel->jobError);
                return self::JOB_ERROR;
            }
            BeanstalkJob::setJobAsCompleted($jobId, $beanstalkJobId);
        } catch (\Exception $ex) {
            BeanstalkJob::appendJobLog($jobId, $beanstalkJobId, $ex->getMessage());
            BeanstalkJob::setJobAsError($jobId, $beanstalkJobId);
            return self::JOB_ERROR;
        }

        return self::JOB_SUCCESS;
    }

    private static function processUploadedResultFile($data, $jobId)
    {
        if (empty($data) || empty($jobId)) {
            return self::JOB_ERROR;
        }

        if (!isset($data['resultData']) || empty($data['resultData'])) {
            return self::JOB_ERROR;
        }

        $beanstalkJobId = isset($data['beanstalkJobId']) ? $data['beanstalkJobId'] : NULL;
        try {

            $resultModel = new \result\models\ResultBasket;
            if (!$resultModel->downloadAndProcessResultFile($data['resultData']['id'])) {
                BeanstalkJob::setJobAsError($jobId, $beanstalkJobId);
                BeanstalkJob::appendJobLog($jobId, $beanstalkJobId, $resultModel->schedulerJobError);
                return self::JOB_ERROR;
            }
            BeanstalkJob::setJobAsCompleted($jobId, $beanstalkJobId);
        } catch (\Exception $ex) {
            BeanstalkJob::appendJobLog($jobId, $beanstalkJobId, $ex->getMessage());
            BeanstalkJob::setJobAsError($jobId, $beanstalkJobId);
            return self::JOB_ERROR;
        }

        return self::JOB_SUCCESS;
    }

    private static function processUploadedOdeAwardFile($data, $jobId)
    {
        if (empty($data) || empty($jobId)) {
            return self::JOB_ERROR;
        }

        if (!isset($data['awardData']) || empty($data['awardData'])) {
            return self::JOB_ERROR;
        }

        $beanstalkJobId = isset($data['beanstalkJobId']) ? $data['beanstalkJobId'] : NULL;
        try {

            $ondemandAwardMedia = new \common\models\OndemandAwardMedia;
            if (!$ondemandAwardMedia->downloadAndProcessResultFile($data['awardData'])) {
                BeanstalkJob::setJobAsError($jobId, $beanstalkJobId);
                BeanstalkJob::appendJobLog($jobId, $beanstalkJobId, $ondemandAwardMedia->schedulerJobError);
                return self::JOB_ERROR;
            }
            BeanstalkJob::setJobAsCompleted($jobId, $beanstalkJobId);
        } catch (\Exception $ex) {
            BeanstalkJob::appendJobLog($jobId, $beanstalkJobId, $ex->getMessage());
            BeanstalkJob::setJobAsError($jobId, $beanstalkJobId);
            return self::JOB_ERROR;
        }

        return self::JOB_SUCCESS;
    }

    private static function processTransactionRefund($data, $jobId)
    {
        if (empty($data) || empty($jobId)) {
            return self::JOB_ERROR;
        }

        if (!isset($data['refundData']) || empty($data['refundData'])) {
            return self::JOB_ERROR;
        }

        $beanstalkJobId = isset($data['beanstalkJobId']) ? $data['beanstalkJobId'] : NULL;
        try {

            $transactionRefundModel = new \common\models\TransactionRefund;
            if (!$transactionRefundModel->processRefund($data['refundData'])) {
                BeanstalkJob::setJobAsError($jobId, $beanstalkJobId);
                BeanstalkJob::appendJobLog($jobId, $beanstalkJobId, $transactionRefundModel->schedulerJobError);
                return self::JOB_ERROR;
            }
            BeanstalkJob::setJobAsCompleted($jobId, $beanstalkJobId);
        } catch (\Exception $ex) {
            BeanstalkJob::appendJobLog($jobId, $beanstalkJobId, $ex->getMessage());
            BeanstalkJob::setJobAsError($jobId, $beanstalkJobId);
            return self::JOB_ERROR;
        }

        return self::JOB_SUCCESS;
    }

    private static function processOtherTransactionRefund($data, $jobId)
    {
        if (empty($data) || empty($jobId)) {
            return self::JOB_ERROR;
        }

        if (!isset($data['refundData']) || empty($data['refundData'])) {
            return self::JOB_ERROR;
        }

        $beanstalkJobId = isset($data['beanstalkJobId']) ? $data['beanstalkJobId'] : NULL;
        try {

            $transactionRefundModel = new \common\models\OtherTransactionRefund;
            if (!$transactionRefundModel->processRefund($data['refundData'])) {
                BeanstalkJob::setJobAsError($jobId, $beanstalkJobId);
                BeanstalkJob::appendJobLog($jobId, $beanstalkJobId, $transactionRefundModel->schedulerJobError);
                return self::JOB_ERROR;
            }
            BeanstalkJob::setJobAsCompleted($jobId, $beanstalkJobId);
        } catch (\Exception $ex) {
            BeanstalkJob::appendJobLog($jobId, $beanstalkJobId, $ex->getMessage());
            BeanstalkJob::setJobAsError($jobId, $beanstalkJobId);
            return self::JOB_ERROR;
        }

        return self::JOB_SUCCESS;
    }

    private static function processResultBasketToLive($data, $jobId)
    {
        if (empty($data) || empty($jobId)) {
            return self::JOB_ERROR;
        }

        if (!isset($data['resultData']) || empty($data['resultData'])) {
            return self::JOB_ERROR;
        }

        $beanstalkJobId = isset($data['beanstalkJobId']) ? $data['beanstalkJobId'] : NULL;
        try {

            $resultModel = new \result\models\ResultBasket;
            if (!$resultModel->processResultBasketToLive($data['resultData'])) {
                BeanstalkJob::setJobAsError($jobId, $beanstalkJobId);
                BeanstalkJob::appendJobLog($jobId, $beanstalkJobId, $resultModel->schedulerJobError);
                return self::JOB_ERROR;
            }
            BeanstalkJob::setJobAsCompleted($jobId, $beanstalkJobId);
        } catch (\Exception $ex) {
            BeanstalkJob::appendJobLog($jobId, $beanstalkJobId, $ex->getMessage());
            BeanstalkJob::setJobAsError($jobId, $beanstalkJobId);
            return self::JOB_ERROR;
        }

        return self::JOB_SUCCESS;
    }
    private static function processMediaScheduler($data, $jobId)
    {
        if (empty($data) || empty($jobId)) {
            return self::JOB_ERROR;
        }

        if (!isset($data['mediaResults']) || empty($data['mediaResults'])) {
            return self::JOB_ERROR;
        }

        $beanstalkJobId = isset($data['beanstalkJobId']) ? $data['beanstalkJobId'] : NULL;
        try {

            $mediaProcessModel = new \common\models\MediaProcess;
            if (!$mediaProcessModel->processImages($data['mediaResults'])) {
                BeanstalkJob::setJobAsError($jobId, $beanstalkJobId);
                BeanstalkJob::appendJobLog($jobId, $beanstalkJobId, $mediaProcessModel->schedulerJobError);
                return self::JOB_ERROR;
            }
            BeanstalkJob::setJobAsCompleted($jobId, $beanstalkJobId);
        } catch (\Exception $ex) {
            BeanstalkJob::appendJobLog($jobId, $beanstalkJobId, $ex->getMessage());
            BeanstalkJob::setJobAsError($jobId, $beanstalkJobId);
            return self::JOB_ERROR;
        }

        return self::JOB_SUCCESS;
    }

    private static function processBulkPaymentScheduler($data, $jobId)
    {
        if (empty($data) || empty($jobId)) {
            return self::JOB_ERROR;
        }

        if (!isset($data['transactionData']) || empty($data['transactionData'])) {
            return self::JOB_ERROR;
        }

        if (!isset($data['paymentApi']) || empty($data['paymentApi'])) {
            return self::JOB_ERROR;
        }

        $sqsJobId = isset($data['SqsJobId']) ? $data['SqsJobId'] : NULL;
        try {
            $transactionModel = new \common\models\BulkTransaction;
            if (!$transactionModel->processScheduler($data['transactionData'], $data['paymentApi'])) {
                BeanstalkJob::setJobAsError($jobId, $sqsJobId);
                BeanstalkJob::appendJobLog($jobId, $sqsJobId, $transactionModel->schedulerJobError);
                return self::JOB_ERROR;
            }
            BeanstalkJob::setJobAsCompleted($jobId, $sqsJobId);
        } catch (\Exception $ex) {
            BeanstalkJob::appendJobLog($jobId, $sqsJobId, $ex->getMessage());
            BeanstalkJob::setJobAsError($jobId, $sqsJobId);
            return self::JOB_ERROR;
        }

        return self::JOB_SUCCESS;
    }

    private static function processBookStatusScheduler($data, $jobId)
    {
        if (empty($data) || empty($jobId)) {
            return self::JOB_ERROR;
        }

        if (!isset($data['bookStatusData']) || empty($data['bookStatusData'])) {
            return self::JOB_ERROR;
        }

        if (!isset($data['bookStatusApi']) || empty($data['bookStatusApi'])) {
            return self::JOB_ERROR;
        }

        $sqsJobId = isset($data['SqsJobId']) ? $data['SqsJobId'] : NULL;
        try {
            $studentBooksModel = new \backend\models\StudentBooksForm;
            if (!$studentBooksModel->processBookStatusScheduler($data['bookStatusData'], $data['bookStatusApi'])) {
                BeanstalkJob::setJobAsError($jobId, $sqsJobId);
                BeanstalkJob::appendJobLog($jobId, $sqsJobId, $studentBooksModel->schedulerJobError);
                return self::JOB_ERROR;
            }
            BeanstalkJob::setJobAsCompleted($jobId, $sqsJobId);
        } catch (\Exception $ex) {
            BeanstalkJob::appendJobLog($jobId, $sqsJobId, $ex->getMessage());
            BeanstalkJob::setJobAsError($jobId, $sqsJobId);
            return self::JOB_ERROR;
        }

        return self::JOB_SUCCESS;
    }

    private static function processStudentDeleteScheduler($data, $jobId)
    {
        if (empty($data) || empty($jobId)) {
            return self::JOB_ERROR;
        }

        if (!isset($data['studentData']) || empty($data['studentData'])) {
            return self::JOB_ERROR;
        }

        $beanstalkJobId = isset($data['beanstalkJobId']) ? $data['beanstalkJobId'] : NULL;
        try {
            $studentModel = new \common\models\Student;
            if (!$studentModel->processStudentDelete($data['studentData'])) {
                BeanstalkJob::setJobAsError($jobId, $beanstalkJobId);
                BeanstalkJob::appendJobLog($jobId, $beanstalkJobId, $studentModel->jobError);
                return self::JOB_ERROR;
            }
            BeanstalkJob::setJobAsCompleted($jobId, $beanstalkJobId);
        } catch (\Exception $ex) {
            BeanstalkJob::appendJobLog($jobId, $beanstalkJobId, $ex->getMessage());
            BeanstalkJob::setJobAsError($jobId, $beanstalkJobId);
            return self::JOB_ERROR;
        }

        return self::JOB_SUCCESS;
    }

    /**
     * Processes a bulk PLA result update job via scheduler.
     *
     * This method validates the input data and job ID, then uses the LogPlaResultApi
     * class to process the provided PLA result data. It updates the job status
     * accordingly using the BeanstalkJob queue management system.
     *
     * @param array $data   The job payload data, expected to include 'resultData' and optionally 'beanstalkJobId'.
     * @param int   $jobId  The unique job identifier for the scheduler system.
     *
     * @return int Returns JOB_SUCCESS if processed successfully, or JOB_ERROR on failure.
     */
    private function processBulkResultPlaUpdateScheduler($data, $jobId)
    {
        // Validate input data and job ID
        if (empty($data) || empty($jobId)) {
            return self::JOB_ERROR;
        }

        // Check if 'resultData' is present and non-empty
        if (!isset($data['resultData']) || empty($data['resultData'])) {
            return self::JOB_ERROR;
        }

        // Retrieve optional Beanstalk job ID from data
        $beanstalkJobId = isset($data['beanstalkJobId']) ? $data['beanstalkJobId'] : NULL;

        try {
            // Create a new instance of the result API model
            $logPlaResultApi = new \result\models\LogPlaResultApi();

            // Attempt to process the PLA result data
            if (!$logPlaResultApi->processLogPlaResultApiScheduler($data['resultData'])) {
                // If processing fails, mark job as error and log the failure reason
                BeanstalkJob::setJobAsError($jobId, $beanstalkJobId);
                BeanstalkJob::appendJobLog($jobId, $beanstalkJobId, $logPlaResultApi->schedulerJobError);
                return self::JOB_ERROR;
            }

            // Mark job as successfully completed
            BeanstalkJob::setJobAsCompleted($jobId, $beanstalkJobId);
        } catch (\Exception $ex) {
            // On exception, log the error and mark job as failed
            BeanstalkJob::appendJobLog($jobId, $beanstalkJobId, $ex->getMessage());
            BeanstalkJob::setJobAsError($jobId, $beanstalkJobId);
            return self::JOB_ERROR;
        }

        // Job processed successfully
        return self::JOB_SUCCESS;
    }
}
