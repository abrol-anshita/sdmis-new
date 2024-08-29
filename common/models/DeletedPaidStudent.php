<?php

namespace common\models;

use Yii;
use common\models\base\DeletedPaidStudent as BaseDeletedPaidStudent;
use components\Helper;

class DeletedPaidStudent extends BaseDeletedPaidStudent
{

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['modified_on', 'created_on'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['modified_on'],
                ],
            ],
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['name', 'email', 'mobile_no','reference_no','stream_code','block_code','course_code']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'name' => 'cleanEncodeUTF8',
                        'email' => 'cleanEncodeUTF8',
                        'mobile_no' => 'cleanEncodeUTF8',
                        'reference_no' => 'cleanEncodeUTF8',
                        'stream_code' => 'cleanEncodeUTF8',
                        'block_code' => 'cleanEncodeUTF8',
                        'course_code' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'name' => 'cleanEncodeUTF8',
                        'email' => 'cleanEncodeUTF8',
                        'mobile_no' => 'cleanEncodeUTF8',
                        'reference_no' => 'cleanEncodeUTF8',
                        'stream_code' => 'cleanEncodeUTF8',
                        'block_code' => 'cleanEncodeUTF8',
                        'course_code' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
            \components\behaviors\GuidBehavior::className()
        ];
    }
    
    public function beforeSave($insert) 
    {
        $fromData = new \DateTime($this->from_date);
        $toData = new \DateTime($this->to_date);
        if($fromData > $toData){
            throw new \components\exceptions\AppException('from date can not be greater than to date');
        }
        
        return parent::beforeSave($insert);
    }
    
    private static function findByParams($params = [])
    {
        $modelAQ = self::find();
        $tableName = self::tableName();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        else {
            $modelAQ->select($tableName.'.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName.'.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName.'.guid =:guid', [':guid' => $params['guid']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }
    
    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public static function findByGuid($guid, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }

    public static function getDataForRestore($id)
    {
        $deletedPaidStudentData =  self::findById($id);
    	$getDecodedData = json_decode($deletedPaidStudentData['data'], true);
        return $getDecodedData;
    }
    
    public static function restoreRelatedData($deletedPaidStudentData = [])
    {
        if(empty($deletedPaidStudentData)){
            throw new \components\exceptions\AppException('Student Data can not be empty !!');
        }
        
        if(!empty($deletedPaidStudentData['student_media'])){
            foreach ($deletedPaidStudentData['student_media'] as $value) {
                $media = new \common\models\Media();
                $media->setAttributes($value);
                $media->id = $value['id'];
                if($media->validate()){
                    $media->save();
                }else{
                    throw new \components\exceptions\AppException(Helper::convertModelErrorsToString($media->getErrors()));
                }
            }
        }
        
        if(!empty($deletedPaidStudentData['student_document'])){
            foreach ($deletedPaidStudentData['student_document'] as $value) {
                $studentDocument = new \common\models\StudentDocument();
                $studentDocument->setAttributes($value);
                $studentDocument->id = $value['id'];
                if($studentDocument->validate()){
                    $studentDocument->save();
                }else{
                    throw new \components\exceptions\AppException(Helper::convertModelErrorsToString($studentDocument->getErrors()));
                }
            }
        }
//        print"<pre>";print_r($deletedPaidStudentData['student_notification']);die;
        if(!empty($deletedPaidStudentData['student_notification'])){
            foreach ($deletedPaidStudentData['student_notification'] as $value) {
                $studentNotification = new \common\models\Notification();
                $studentNotification->setAttributes($value);
                $studentNotification->id = $value['id'];
                if($studentNotification->validate()){
                    $studentNotification->save();
                }else{
                    throw new \components\exceptions\AppException(Helper::convertModelErrorsToString($studentNotification->getErrors()));
                }
            }
        }
        
        if(!empty($deletedPaidStudentData['student_previous_subjects'])){
            foreach ($deletedPaidStudentData['student_previous_subjects'] as $value) {
                $studentPrevSubject = new \common\models\StudentPreviousSubject();
                $studentPrevSubject->setAttributes($value);
                if($studentPrevSubject->validate()){
                    $studentPrevSubject->save();
                }else{
                    throw new \components\exceptions\AppException(Helper::convertModelErrorsToString($studentPrevSubject->getErrors()));
                }
            }
        }
        
        if(!empty($deletedPaidStudentData['student_subjects'])){
            foreach ($deletedPaidStudentData['student_subjects'] as $value) {
                $studentSubject = new \common\models\StudentSubject();
                $studentSubject->setAttributes($value);
                if(empty($studentSubject->result)){
                    $studentSubject->result = StudentSubject::IS_ELIGIBLE_FOR_CHANGE;
                }
                if($studentSubject->validate()){
                    $studentSubject->save();
                }else{
                    throw new \components\exceptions\AppException(Helper::convertModelErrorsToString($studentSubject->getErrors()));
                }
            }
        }
        
        if(!empty($deletedPaidStudentData['student_study_center'])){
            foreach ($deletedPaidStudentData['student_study_center'] as $value) {
                $studentStudyCenter = new \common\models\StudentStudyCenter();
                $studentStudyCenter->setAttributes($value);
                if($studentStudyCenter->validate()){
                    $studentStudyCenter->save();
                }else{
                    throw new \components\exceptions\AppException(Helper::convertModelErrorsToString($studentStudyCenter->getErrors()));
                }
            }
        }
        
        if(!empty($deletedPaidStudentData['student_fees'])){
            foreach ($deletedPaidStudentData['student_fees'] as $value) {
                $studentFee = new \common\models\StudentFee();
                $studentFee->setAttributes($value);
                $studentFee->id = $value['id'];
                if($studentFee->validate()){
                    $studentFee->save();
                }else{
                    throw new \components\exceptions\AppException(Helper::convertModelErrorsToString($studentFee->getErrors()));
                }
            }
        }
        
        if(!empty($deletedPaidStudentData['student_fee_details'])){
            foreach ($deletedPaidStudentData['student_fee_details'] as $value) {
                $studentFeeDetail = new \common\models\StudentFeeDetail();
                $studentFeeDetail->setAttributes($value);
                if($studentFeeDetail->validate()){
                    $studentFeeDetail->save();
                }else{
                    throw new \components\exceptions\AppException(Helper::convertModelErrorsToString($studentFeeDetail->getErrors()));
                }
            }
        }
        
        if(!empty($deletedPaidStudentData['student_transactions'])){
            foreach ($deletedPaidStudentData['student_transactions'] as $value) {
                $transaction = new \common\models\Transaction();
                $transaction->setAttributes($value);
                $transaction->beanstalk_job_id = NULL;
                $transaction->id = $value['id'];
                if($transaction->validate()){
                    $transaction->save();
                }else{
                    throw new \components\exceptions\AppException(Helper::convertModelErrorsToString($transaction->getErrors()));
                }
            }
        }
        
        if(!empty($deletedPaidStudentData['student_transaction_details'])){
            foreach ($deletedPaidStudentData['student_transaction_details'] as $value) {
                $studentTransactionDetail = new \common\models\TransactionDetail();
                $studentTransactionDetail->setAttributes($value);
                if($studentTransactionDetail->validate()){
                    $studentTransactionDetail->save();
                }else{
                    throw new \components\exceptions\AppException(Helper::convertModelErrorsToString($studentTransactionDetail->getErrors()));
                }
            }
        }
        
        if(!empty($deletedPaidStudentData['exam_on_demand'])){
            foreach ($deletedPaidStudentData['exam_on_demand'] as $value) {
                $examOnDemand = new \common\models\ExamOnDemand();
                $examOnDemand->setAttributes($value);
                $examOnDemand->id = $value['id'];
                if($examOnDemand->validate()){
                    $examOnDemand->save();
                }else{
                    throw new \components\exceptions\AppException(Helper::convertModelErrorsToString($examOnDemand->getErrors()));
                }
            }
        }
        
        if(!empty($deletedPaidStudentData['student_activity'])){
            foreach ($deletedPaidStudentData['student_activity'] as $value) {
                $studentActivity = new \common\models\StudentActivity();
                $studentActivity->setAttributes($value);
                if($studentActivity->validate()){
                    $studentActivity->save();
                }else{
                    throw new \components\exceptions\AppException(Helper::convertModelErrorsToString($studentActivity->getErrors()));
                }
            }
        }
        
        if(!empty($deletedPaidStudentData['student_address'])){
            foreach ($deletedPaidStudentData['student_address'] as $value) {
                $studentAddress = new \common\models\StudentAddress();
                $studentAddress->setAttributes($value);
                $studentAddress->id = $value['id'];
                if($studentAddress->validate()){
                    $studentAddress->save();
                }else{
                    throw new \components\exceptions\AppException(Helper::convertModelErrorsToString($studentAddress->getErrors()));
                }
            }
        }
        
        if(!empty($deletedPaidStudentData['student_exam_subject'])){
            foreach ($deletedPaidStudentData['student_exam_subject'] as $value) {
                $studentExamSubject = new \common\models\StudentExamSubject();
                $studentExamSubject->setAttributes($value);
                $studentExamSubject->id = $value['id'];
                if($studentExamSubject->validate()){
                    $studentExamSubject->save();
                }else{
                    throw new \components\exceptions\AppException(Helper::convertModelErrorsToString($studentExamSubject->getErrors()));
                }
            }
        }
        
        if(!empty($deletedPaidStudentData['student_recheck_subject'])){
            foreach ($deletedPaidStudentData['student_recheck_subject'] as $value) {
                $studentRecheckSubject = new \common\models\StudentRecheckSubject();
                $studentRecheckSubject->setAttributes($value);
                $studentRecheckSubject->id = $value['id'];
                if($studentRecheckSubject->validate()){
                    $studentRecheckSubject->save();
                }else{
                    throw new \components\exceptions\AppException(Helper::convertModelErrorsToString($studentRecheckSubject->getErrors()));
                }
            }
        }
        
        if(!empty($deletedPaidStudentData['student_eservice'])){
            foreach ($deletedPaidStudentData['student_eservice'] as $value) {
                $studentEservice = new \common\models\StudentEservice();
                $studentEservice->setAttributes($value);
                $studentEservice->id = $value['id'];
                if($studentEservice->validate()){
                    $studentEservice->save();
                }else{
                    throw new \components\exceptions\AppException(Helper::convertModelErrorsToString($studentEservice->getErrors()));
                }
            }
        }
        
        if(!empty($deletedPaidStudentData['student_connection'])){
            foreach ($deletedPaidStudentData['student_connection'] as $value) {
                $studentConnection = new \common\models\StudentConnection();
                $studentConnection->setAttributes($value);
                $studentConnection->id = $value['id'];
                if($studentConnection->validate()){
                    $studentConnection->save();
                }else{
                    throw new \components\exceptions\AppException(Helper::convertModelErrorsToString($studentConnection->getErrors()));
                }
            }
        }
        
        return true;
    }
    
}