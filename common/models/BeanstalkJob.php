<?php

namespace common\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;
use common\models\base\BeanstalkJob as BaseBeanstalkJob;

/**
 * Description of BeanstalkJob
 *
 * @author Pawan Kumar
 */
class BeanstalkJob extends BaseBeanstalkJob
{

    const JOB_WAITING_TO_START = 0;
    const JOB_COMPLETED = 1;
    const JOB_ERROR = -1;
    const JOB_IN_PROCESS = 2;
    const SERVICE_TYPE_AMAZONSQS = 'amazonsqs';
    const PAYMENT_SCHEDULER = 'payment-scheduler';
    const PAYMENT_PUSH = 'payment-push';
    const STUDENT_SCHEDULER = 'student-reference-scheduler';
    const RESULT_SCHEDULER = 'result-scheduler';
    const UPLOADED_RESULT_FILE_SCHEDULER = 'uploaded-result-file-scheduler';
    const RESULT_RETRY_SCHEDULER = 'result-retry-scheduler';
    const MEDIA_PROCESS_SCHEDULER = 'media-process-scheduler';
    const ODE_AWARD_SCHEDULER = 'ode-award-scheduler';
    const TRANSACTION_REFUND_SCHEDULER = 'transaction-refund-scheduler';
    const OTHER_TRANSACTION_REFUND_SCHEDULER = 'other-transaction-refund-scheduler';
    const BULK_PAYMENT_SCHEDULER = 'bulk-payment-scheduler';
    const BOOK_STATUS_SCHEDULER = 'book-status-scheduler';
    const STUDENT_DELETE = 'student-delete';
    const BULK_RESULT_PLA_UPDATE_SCHEDULER = 'bulk-result-pla-update-scheduler';
    
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::className(),
                'attributes' => [
                    ActiveRecord::EVENT_BEFORE_INSERT => ['created_at'],
                ],
            ],
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['queue_service', 'data', 'logs', 'job_id', 'tube']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'queue_service' => 'cleanEncodeUTF8',
                        'data' => 'cleanEncodeUTF8',
                        'logs' => 'cleanEncodeUTF8',
                        'job_id' => 'cleanEncodeUTF8',
                        'tube' => 'cleanEncodeUTF8',

                    ],
                ]
            ],
        ];
    }

    public static function getBeanstalkTubeNames()
    {
        return [
            self::PAYMENT_SCHEDULER,
            self::STUDENT_SCHEDULER,
            self::RESULT_SCHEDULER,
            self::UPLOADED_RESULT_FILE_SCHEDULER,
            self::RESULT_RETRY_SCHEDULER,
            self::MEDIA_PROCESS_SCHEDULER,
            self::STUDENT_DELETE
        ];
    }

    private static function _createJob($tube, $data, $ttr = 90)
    {
        if ($tube == '') {
            return false;
        }

        //lets create a job in the database for backup
        $modelData = [
            'BeanstalkJob' => [
                'tube' => $tube,
                'data' => base64_encode(serialize($data)),
                'queue_service' => self::SERVICE_TYPE_AMAZONSQS
            ]
        ];

        $beanstalkJobModel = new BeanstalkJob;
        $beanstalkJobModel->load($modelData);
        if ($beanstalkJobModel->save(FALSE)) {
            $data['beanstalkJobId'] = $beanstalkJobModel->id;
            $data['tubeName'] = $tube;
            $jobId = self::addToSqsQueue($data, $beanstalkJobModel->id);
            if (!empty($jobId)) {
                $beanstalkJobModel->job_id = $jobId;
                $beanstalkJobModel->save(FALSE);
            }

            return $beanstalkJobModel->id;
        }
        return FALSE;
    }

    private static function addToSqsQueue($data, $beanstalkJobId, $options = [])
    {
        $messageId = NULL;
        $delaySeconds = NULL;
        if (isset($options['delaySeconds']) && $options['delaySeconds'] > 0) {
            $delaySeconds = $options['delaySeconds'];
        }
        
        //max 3 tries 
        for ($i = 0; $i <= 2; $i++) {
            $results = \Yii::$app->amazonSqs->sendMessage($data, [], $delaySeconds);
            if (isset($results['MessageId']) && !empty($results['MessageId'])) {
                $messageId = $results['MessageId'];
                break;
            }
            else if (\Yii::$app->amazonSqs->error !== null) {
                BeanstalkJob::appendJobLog(NULL, $beanstalkJobId, \Yii::$app->amazonSqs->error);
            }
        }

        return $messageId;
    }
    
       
    public static function getJobByBeanstalkID($beanstalkId)
    {
        return BeanstalkJob::find()
                        ->where('id=:id', [':id' => $beanstalkId])
                        ->asArray()
                        ->one();
    }

    public static function setJobInProcess($jobId, $beanstalkJobId = NULL)
    {
        $id = (isset($beanstalkJobId) && !empty($beanstalkJobId)) ? $beanstalkJobId : $jobId;
        $cols = (isset($beanstalkJobId) && !empty($beanstalkJobId)) ? 'id = :jobId' : 'job_id = :jobId';

        BeanstalkJob::updateAll(['is_completed' => self::JOB_IN_PROCESS], $cols, [':jobId' => $id]);
    }

    public static function setJobAsCompleted($jobId, $beanstalkJobId = NULL)
    {
        $id = (isset($beanstalkJobId) && !empty($beanstalkJobId)) ? $beanstalkJobId : $jobId;
        $cols = (isset($beanstalkJobId) && !empty($beanstalkJobId)) ? 'id = :jobId' : 'job_id = :jobId';

        if (empty($id)) {
            return false;
        }

        //Now delete completed job from db
        BeanstalkJob::deleteAll($cols, [':jobId' => $id]);
    }

    public static function setJobAsError($jobId, $beanstalkJobId = NULL)
    {
        $id = (isset($beanstalkJobId) && !empty($beanstalkJobId)) ? $beanstalkJobId : $jobId;
        $cols = (isset($beanstalkJobId) && !empty($beanstalkJobId)) ? 'id = :jobId' : 'job_id = :jobId';

        BeanstalkJob::updateAll(['is_completed' => -1], $cols, [':jobId' => $id]);
    }

    public static function appendJobLog($jobId, $beanstalkJobId = NULL, $log = '')
    {
        if (empty($log)) {
            return;
        }
        $id = (isset($beanstalkJobId) && !empty($beanstalkJobId)) ? $beanstalkJobId : $jobId;
        $cols = (isset($beanstalkJobId) && !empty($beanstalkJobId)) ? 'id = :jobId' : 'job_id = :jobId';

        BeanstalkJob::updateAll(['logs' => new \yii\db\Expression("CONCAT_WS('\n', logs, " . \Yii::$app->db->quoteValue($log) . ")")], $cols, [':jobId' => $id]);
    }
    
    public static function createUploadResultJob($data)
    {
        return self::_createJob(self::UPLOADED_RESULT_FILE_SCHEDULER, $data);
    }

    public static function createSchedulerJob($data)
    {
        return self::_createJob(self::PAYMENT_SCHEDULER, $data);
    }
    
    public static function createResultJob($data)
    {
        return self::_createJob(self::RESULT_SCHEDULER, $data);
    }
    
    public static function createResultRetryJob($data)
    {
        return self::_createJob(self::RESULT_RETRY_SCHEDULER, $data);
    }
    
    public static function createStudentSchedulerJob($data)
    {
        return self::_createJob(self::STUDENT_SCHEDULER, $data);
    }
    public static function createMediaProcessSchedulerJob($data)
    {
        return self::_createJob(self::MEDIA_PROCESS_SCHEDULER, $data);
    }
    
    public static function createOdeAwardJob($data)
    {
        return self::_createJob(self::ODE_AWARD_SCHEDULER, $data);
    }
    
    public static function createTransactionRefundJob($data)
    {
        return self::_createJob(self::TRANSACTION_REFUND_SCHEDULER, $data);
    }

    public static function createOtherTransactionRefundJob($data)
    {
        return self::_createJob(self::OTHER_TRANSACTION_REFUND_SCHEDULER, $data);
    }
    
    public static function createBulkPaymentSchedulerJob($data)
    {
        return self::_createJob(self::BULK_PAYMENT_SCHEDULER, $data);
    }

    public static function createBookStatusSchedulerJob($data)
    {
        return self::_createJob(self::BOOK_STATUS_SCHEDULER, $data);
    }
    
    public static function createStudentDeleteSchedulerJob($data)
    {
        return self::_createJob(self::STUDENT_DELETE, $data);
    }

    public static function createBulkResultPlaSchedulerJob($data)
    {
        return self::_createJob(self::BULK_RESULT_PLA_UPDATE_SCHEDULER, $data);
    }
}
