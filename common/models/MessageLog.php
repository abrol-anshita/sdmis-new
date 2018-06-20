<?php

namespace common\models;

use Yii;
use common\models\base\MessageLog as BaseMessageLog;

class MessageLog extends BaseMessageLog
{

    const RECORD_IS_PROCESSED = 1;
    const RECORD_IS_NOT_PROCESS = 0;
    const RECORD_IS_READY_TO_PROCESS = 2;
    const RECORD_IS_PROCESSED_FAILED = -1;
    
    const STATUS_CREATED = 'created';

    public $error;

    public static function primaryKey()
    {
        return ['id', 'guid'];
    }

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_at', 'updated_at'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['updated_at'],
                ],
            ],
            \components\behaviors\GuidBehavior::className()
        ];
    }

    private static function findByParams($params = [])
    {
        $modelAQ = self::find();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        else {
            $modelAQ->select(self::tableName() . '.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere(self::tableName() . '.id =:id', [':id' => $params['id']]);
        }
        if (isset($params['code'])) {
            $modelAQ->andWhere(self::tableName() . '.code =:code', [':code' => $params['code']]);
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere(self::tableName() . '.guid =:guid', [':guid' => $params['guid']]);
        }

        return (new caching\ModelCache)->getOrSetByParams($modelAQ, $params);
    }

    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public function createImportJob()
    {
        try {
            $params = [
                'selectCols' => 'id',
                'isProcessed' => self::RECORD_IS_NOT_PROCESS,
                'limit' => 1000,
                'resultFormat' => 'array',
                'resultCount' => 'all'
            ];

            $messageModel = self::findByParams($params);
            if ($messageModel == NULL) {
                return FALSE;
            }

            $messageData = \yii\helpers\ArrayHelper::getColumn($messageModel, 'id');
            $beanstalkJobId = BeanstalkJob::createSendMessageJob(['messageData' => $messageData]);

            $messageIdsStr = implode(',', $messageData);
            MessageLog::updateAll([
                'is_processed' => self::RECORD_IS_READY_TO_PROCESS,
                'beanstalk_job_id' => $beanstalkJobId
                    ], 'id IN(' . $messageIdsStr . ')');
        }
        catch (\Exception $ex) {
            return FALSE;
        }
        return TRUE;
    }

    public static function saveBatchRecords($fields, $records)
    {
        return \Yii::$app->db->createCommand()->batchInsert('message_log', $fields, $records)->execute();
    }

    public function processFailed($ids, $message)
    {
        $condition = is_array($ids) ? 'IN (' . implode(',', $ids) . ')' : 'id =' . $ids;
        MessageLog::updateAll(['is_processed' => self::RECORD_IS_PROCESSED_FAILED, 'failed_msg' => $message], $condition);
    }

    public function sendMessageData($messageIds)
    {
        if (empty($messageIds)) {
            return FALSE;
        }

        // set sms component
        Yii::$app->set('sms', [
            'class' => 'components\Sms',
            'username' => '',
            'password' => '',
            'apiKey' => '',
            'senderId' => '',
            'apiUrl' => '',
            'type' => ''
        ]);

        //Get All Record From Message
        $params = [
            'selectCols' => [
                'message_log.*',
            ],
            'isProcessed' => self::RECORD_IS_READY_TO_PROCESS,
            'multipleIds' => $messageIds,
            'resultFormat' => 'array',
            'resultCount' => 'all'
        ];
        $messageModel = self::findByParams($params);

        if ($messageModel === NULL) {
            $this->error = "No message(s) record found.";
            $this->processFailed($messageIds, $this->error);
            return FALSE;
        }

        foreach ($messageModel as $messageData) {
            try {

                if (empty($messageData['message'])) {
                    throw new \components\exceptions\AppException("Message template doesn't exist.");
                }

                if (empty($messageData['mobile_no']) || strlen($messageData['mobile_no']) < 10) {
                    throw new \components\exceptions\AppException('Invalid mobile number.');
                }
                $template = $messageData['message'];
                // send message to students
                \Yii::$app->sms->send($messageData['mobile_no'], urlencode($template));

                $isMsgSent = -1;
                $isProcessed = self::RECORD_IS_PROCESSED_FAILED;
                if (\Yii::$app->sms->response['success']) {
                    $isMsgSent = 1;
                    $isProcessed = self::RECORD_IS_PROCESSED;
                }

                MessageLog::updateAll(['logs' => \Yii::$app->sms->response['response'], 'status' => self::STATUS_CREATED, 'is_message_sent' => $isMsgSent, 'msg_sent_date' => date('Y-m-d'), 'is_processed' => $isProcessed], 'id = :id', [':id' => $messageData['id']]);
            }
            catch (\Exception $ex) {
                $this->processFailed($messageData['id'], $ex->getMessage());
            }
        }
        return TRUE;
    }

    public function createMessageSendJob()
    {
        try {
            $params = [
                'selectCols' => 'id',
                'status' => self::STATUS_CREATED,
                'limit' => 1000,
                'resultFormat' => 'array',
                'resultCount' => 'all'
            ];

            $messageModel = self::findByParams($params);
            if ($messageModel == NULL) {
                return FALSE;
            }

            $messageData = \yii\helpers\ArrayHelper::getColumn($messageModel, 'id');
            $beanstalkJobId = BeanstalkJob::createSendMessageJob(['messageData' => $messageData]);
        }
        catch (\Exception $ex) {
            return FALSE;
        }
        return TRUE;
    }
    
    public function reteriveMessageLog()
    {

        if (empty($messageIds)) {
            return FALSE;
        }

        // set sms component
        Yii::$app->set('sms', [
            'class' => 'components\Sms',
            'username' => '',
            'password' => '',
            'apiKey' => '',
            'senderId' => '',
            'apiUrl' => '',
            'type' => ''
        ]);

        //Get All Record From Message
        $params = [
            'selectCols' => [
                'message_log.*',
            ],
            'isProcessed' => self::RECORD_IS_READY_TO_PROCESS,
            'multipleIds' => $messageIds,
            'resultFormat' => 'array',
            'resultCount' => 'all'
        ];
        $messageModel = self::findByParams($params);

        if ($messageModel === NULL) {
            $this->error = "No message(s) record found.";
            $this->processFailed($messageIds, $this->error);
            return FALSE;
        }

        foreach ($messageModel as $messageData) {
            try {

                if (empty($messageData['logs'])) {
                    throw new \components\exceptions\AppException("Unable to fetch message delivery report.");
                }
                $responseData = \yii\helpers\Json::decode($messageData['logs']);

                // check if  message to students or not.
                \Yii::$app->sms->reteriveSmsDetail($responseData['JobId']);

                $response = \yii\helpers\Json::decode(\Yii::$app->sms->response);
                $messageSent = FALSE;
                if ($response['ErrorCode'] == '0') {

                    $messageSent = TRUE;
                }
                MessageLog::updateAll(['logs' => \Yii::$app->sms->response['response'], 'status' => self::STATUS_CREATED, 'is_message_sent' => $isMsgSent, 'msg_sent_date' => date('Y-m-d'), 'is_processed' => $isProcessed], 'id = :id', [':id' => $messageData['id']]);
            }
            catch (\Exception $ex) {
                $this->processFailed($messageData['id'], $ex->getMessage());
            }
        }
        return TRUE;
    }

}
