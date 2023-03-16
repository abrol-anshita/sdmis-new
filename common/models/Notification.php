<?php

namespace common\models;

use Yii;
use common\models\base\Notification as BaseNotification;

/**
 * Description of Notification
 *
 * @author Pawan
 */
class Notification extends BaseNotification
{
    
    const TYPE_CONFIRM_ADMISSION = 'CONFIRM';
    const TYPE_VERIFIED_ADMISSION = 'VERIFIED';
    const TYPE_REJECT_ADMISSION = 'REJECT';
    const TYPE_UNREJECT_ADMISSION = 'UN-REJECT';
    const TYPE_DOC_REQUIRED = 'DOC_REQUIRED';
    const TYPE_DOC_REJECTED = 'DOC_REJECTED';
    const TYPE_PROVISIONAL_CONFIRM_ADMISSION = 'PROVISIONAL_CONFIRM';
    const TYPE_VERIFICATION_CANCELLED = 'VERIFICATION_CANCELLED';
    const TYPE_CONFIRM_ESERVICE = 'ESERVICE_CONFIRMED';
    const TYPE_VERIFIED_ESERVICE = 'ESERVICE_VERIFIED';
    const TYPE_REVERIFIED_ESERVICE = 'ESERVICE_REVERIFIED';
    const TYPE_FINALVERIFIED_ESERVICE = 'ESERVICE_FINALVERIFIED';
    const TYPE_FORWARDED_ESERVICE = 'ESERVICE_FORWARDED';
    const TYPE_FORWARDED_EVAL_VERIFIER = 'ESERVICE_FORWARDED_EVAL_VERIFIER';
    const TYPE_FORWARDED_EVAL_APPROVER = 'ESERVICE_FORWARDED_EVAL_APPROVER';
    const TYPE_REJECT_ESERVICE = 'ESERVICE_REJECTED';
    const TYPE_PENDING_ESERVICE = 'ESERVICE_PENDING';
    const TYPE_MARKSHEET_RECEVIED = 'MARKSHEET_RECEVIED';
    const TYPE_TOC_UPDATE = 'TOC_UPDATE';
    const TYPE_VIDEO_REJECTED = 'VIDEO_REJECTED';
    const TYPE_VIDEO_APPROVED = 'VIDEO_APPROVED';
    const TYPE_CONFIRM_RESULT_CORRECTION = 'RESULT_CORRECTION_CONFIRMED';
    const TYPE_FORWARDED_TO_COMPUTER_UNIT_ESERVICE = 'ESERVICE_FORWARDED_TO_COMPUTER_UNIT';
      /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_on'],
                ],
            ],
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['type', 'message']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'type' => 'cleanEncodeUTF8',
                        'message' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'type' => 'cleanEncodeUTF8',
                        'message' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
        ];
    }

    public function afterSave($insert, $changedAttributes)
    {
        if ($insert) {
            if (\yii\helpers\ArrayHelper::isIn($this->type, [self::TYPE_DOC_REQUIRED, self::TYPE_DOC_REJECTED])) {
                Yii::$app->email->sendDocumentRejectEmail($this->student_id, $this->id);
            }

            if ($this->type === self::TYPE_PROVISIONAL_CONFIRM_ADMISSION) {
                Yii::$app->email->sendProvisonalApprovedEmail($this->student_id, $this->id);
            }

            if ($this->type === self::TYPE_CONFIRM_ADMISSION) {
                \Yii::$app->email->sendConfirmAdmissionEmail($this->student_id);
            }

            if ($this->type === self::TYPE_REJECT_ADMISSION) {
                \Yii::$app->email->sendRejectAdmissionEmail($this->student_id, $this->id);
            }
        }

        return parent::afterSave($insert, $changedAttributes);
    }

    private static function findByParams($params = [])
    {
        $modelAQ = self::find();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        else {
            $modelAQ->select('notification.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere('notification.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['studentId'])) {
            $modelAQ->andWhere('notification.student_id =:studentId', [':studentId' => $params['studentId']]);
        }
        
        if (isset($params['userId'])) {
            $modelAQ->andWhere('notification.user_id =:userId', [':userId' => $params['userId']]);
        }
        
        if (isset($params['studentDocumentId'])) {
            $modelAQ->andWhere('notification.student_document_id =:studentDocumentId', [':studentDocumentId' => $params['studentDocumentId']]);
        }
       
        if (isset($params['studentEserviceId'])){
            if( $params['studentEserviceId']  == 'null') {
                $modelAQ->andWhere('notification.student_eservice_id is null');
            }else{
                $modelAQ->andWhere('notification.student_eservice_id =:studentEserviceId', [':studentEserviceId' => $params['studentEserviceId']]);
            }
        }
        
        if (isset($params['userCreatedBy'])) {
            $modelAQ->andWhere('notification.user_created_by =:userCreatedBy', [':userCreatedBy' => $params['userCreatedBy']]);
        }
        
         if (isset($params['studentCreatedBy'])) {
            $modelAQ->andWhere('notification.student_created_by =:studentCreatedBy', [':studentCreatedBy' => $params['studentCreatedBy']]);
        }
        
        if (isset($params['type'])) {
            $modelAQ->andWhere('notification.type =:type', [':type' => $params['type']]);
        }
        
       // print_r($modelAQ->createCommand()->getRawSql());exit;
        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }
    
    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }
    
    public static function findByStudentId($studentId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId], $params));
    }
    
    public function saveNotification($data)
    {
        try {
            $model = new Notification;
            $model->setAttributes($data);
            if ($model->save()) {
                return $model->id;
            }
        }
        catch (Exception $ex) {
            throw $ex;
        }
        return FALSE;
    }
    
    public static function getStudentDocumentComments($studentId = NULL, $params = [])
    {
        $data = [];
        if(empty($studentId)){
            return $data;
        }
        
        $postParams = [
            'studentId' => $studentId,
            'orderBy' => ['id' => SORT_DESC]
        ];
        
        if(!empty($params['studentDocumentId'])){
            $postParams['studentDocumentId'] = $params['studentDocumentId'];
        }
        $modelData = self::findByParams($postParams);
        if(empty($modelData)){
            return $data;
        }
        $data[$modelData['student_document_id']] = $modelData['message'];
        
        return $data;
    }
    
    public static function getStudentOtherComments($studentId = NULL, $params = [])
    {
        $data = [];
        if(empty($studentId)){
            return $data;
        }
        
        $postParams = [
            'studentId' => $studentId,
            'orderBy' => ['id' => SORT_DESC],
            'studentEserviceId' => 'null',
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
        ];
        $modelData = self::findByParams($postParams);
        if(empty($modelData)){
            return $data;
        }
        return $modelData;
    }
    
    public static function getStudentEserviceComments($studentEserviceId)
    {
        $data = [];
        if(empty($studentEserviceId)){
            return $data;
        }
        
        $postParams = [
            'studentEserviceId' => $studentEserviceId,
            'orderBy' => ['id' => SORT_DESC],
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
        ];
        $modelData = self::findByParams($postParams);
        if(empty($modelData)){
            return $data;
        }
        return $modelData;
    }
    
    public static function getStudentAllOtherComments($studentId = NULL, $params = [])
    {
        $data = [];
        if(empty($studentId)){
            return $data;
        }
        
        $postParams = [
            'studentId' => $studentId,
            'orderBy' => ['id' => SORT_DESC],
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
        ];
        $modelData = self::findByParams($postParams);
        if(empty($modelData)){
            return $data;
        }
        return $modelData;
    }

}
