<?php

namespace common\models;

use Yii;
use common\models\base\StudentEservice as BaseStudentEservice;

class StudentEservice extends BaseStudentEservice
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
        ];
    }
    
    
     private static function findByParams($params = []) {
        $modelAQ = self::find();
        $tableName = self::tableName();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        } else {
            $modelAQ->select($tableName . '.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName . '.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['studentId'])) {
            $modelAQ->andWhere($tableName . '.student_id =:studentId', [':studentId' => $params['studentId']]);
        }

        if (isset($params['eserviceId'])) {
            $modelAQ->andWhere($tableName . '.eservice_id =:eserviceId', [':eserviceId' => $params['eserviceId']]);
        }

        if (isset($params['studentFeeId'])) {
            $modelAQ->andWhere($tableName . '.student_fees_id =:studentFeeId', [':studentFeeId' => $params['studentFeeId']]);
        }
        
        if (isset($params['status'])) {
            $modelAQ->andWhere($tableName . '.status =:status', [':status' => $params['status']]);
        }

        //echo $modelAQ->createCommand()->rawSql; die;
        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }
    
    public static function findById($id, $params = []) {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }
    
    public static function findByStudentFeeId($studentFeeId, $params = []) {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentFeeId' => $studentFeeId], $params));
    }
    
    public static function processAfterEServicePayment($params)
    {
       $studentFeeId = $params['studentFeeId'];
       $studentId = $params['studentId'];
       //$studentFeeId = 266741;
       //$studentId = 387565;
       $status = 0;
       $result = StudentFee::processAfterPayment($studentFeeId);
       if($result){
           $studentFeeModel = StudentFee::findById($studentFeeId);
           $otherDetails = $studentFeeModel['other_details'];
           $otherDetails = json_decode($otherDetails);
           foreach($otherDetails as $key => $val){
               try{
                    $eserviceId = $val->eservice_id;
                    if($eserviceId == Eservice::ADD_SUBJECT){
                        $subjectCodes[] =  $val->updated_details;
                         $status = 1;
                    }
                    $model = new StudentEservice();
                    $model->eservice_id = $val->eservice_id;
                    $model->student_id = $val->student_id;
                    $model->updated_details = isset($val->updated_details) ? $val->updated_details : '' ;
                    $model->previous_details = isset($val->previous_details) ? $val->previous_details : '' ;
                    $model->delivery_mode = isset($val->delivery_mode)? $val->delivery_mode: '';
                    $model->student_fees_id = $studentFeeId;
                    $model->document = isset($val->document) ? $val->document :'';
                    $model->created_by = $studentId;
                    $model->modified_by = $studentId;
                    $model->status = $status;
                    $model->save(); 
                    $studentEserviceId = $model->id;
               } catch (Exception $ex) {
                   return false;
               }
               
           }
            if($eserviceId == Eservice::ADD_SUBJECT){
                StudentEservice::addSubjects($subjectCodes, $studentId);
            }
            
            if(in_array($eserviceId, array(Eservice::PASS_CERTIFICATE, Eservice::PROVISIONAL_CERTIFICATE, Eservice::MARK_SHEET, Eservice::MIGRATION_CERTIFICATE, Eservice::IDENTITY_CARD))){
                StudentEservice::sendReceiptEmail($studentEserviceId);
            }
            
       }
    }
    
    public static function addSubjects($subjectCodes, $studentId){
        foreach($subjectCodes as $subjectCode){
            $data = array();
            $data['studentId'] = $studentId;
            $data['subjectCode'] = $subjectCode;
            StudentSubject::saveRecord($data);
        }
    }
    
    public static function sendReceiptEmail($studentEserviceId){
        Yii::$app->email->sendDuplicateDocumentSuccessEmail($studentEserviceId);
    }
    
}