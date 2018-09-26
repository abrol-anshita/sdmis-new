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

        if (isset($params['status'])) {
            $modelAQ->andWhere($tableName . '.status =:status', [':status' => $params['status']]);
        }

        //echo $modelAQ->createCommand()->rawSql; die;
        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }
    
    public static function findById($id, $params = []) {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }
    
    public static function processAfterEServicePayment($params)
    {
       $studentFeeId = $params['studentFeeId'];
       $studentId = $params['studentId'];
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
                    $model->updated_details = $val->updated_details;
                    $model->student_fees_id = $studentFeeId;
                    $model->created_by = $studentId;
                    $model->modified_by = $studentId;
                    $model->status = $status;
                    $model->save(); 
               } catch (Exception $ex) {
                   return false;
               }
               
           }
            if($eserviceId == Eservice::ADD_SUBJECT){
                StudentEservice::addSubjects($subjectCodes, $studentId);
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
    
}