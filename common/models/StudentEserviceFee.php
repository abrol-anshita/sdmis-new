<?php

namespace common\models;

use Yii;
use common\models\base\StudentEserviceFee as BaseStudentEserviceFee;

class StudentEserviceFee extends BaseStudentEserviceFee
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

        if (isset($params['payStatus'])) {
            $modelAQ->andWhere($tableName . '.status =:payStatus', [':payStatus' => $params['payStatus']]);
        }

        //echo $modelAQ->createCommand()->rawSql; die;
        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }
    
    public static function calculateEserviceFees($eserviceId, $noOfUnits){
        $feeDetails = EserviceDetail::findByEserviceId($eserviceId);
        $totalFees = $noOfUnits * $feeDetails['fee'];
        $eserviceFeeDetails['totalFee'] = $totalFees;
        $eserviceFeeDetails['fee'] = $feeDetails['fee'];
        return $eserviceFeeDetails;
    }
    
    public static function saveEserviceFee($eserviceId, $noOfUnits, $additionalDetails){
        $eserviceFeeDetails = self::calculateEserviceFees($eserviceId, $noOfUnits);
        $model = new StudentEserviceFee();
        $model->student_id = Yii::$app->student->identity->id;
        $model->eservice_id = $eserviceId;
        $model->total_fee = $eserviceFeeDetails['totalFee'];
        $model->payment_status = 0;
        $model->approved_status = 0;
        $model->created_by  = Yii::$app->student->identity->id;
        $model->modified_by = Yii::$app->student->identity->id;
        if($model->save(false)){
            foreach ($additionalDetails as $key => $value) {
                $feeDetailsModel = new StudentEServiceFeeDetail();
                $feeDetailsModel->student_eservice_fee_id = $model->id;
                $feeDetailsModel->fee = $eserviceFeeDetails['fee'];
                $feeDetailsModel->approved_status = 0;
                $feeDetailsModel->additional_details = $value;
                $feeDetailsModel->save();
            }
        }
    }
    
}