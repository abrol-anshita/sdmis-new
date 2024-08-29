<?php

namespace common\models;

use Yii;
use common\models\base\OtherFee as BaseOtherFee;
use common\models\Student;

use common\models\caching\ModelCache;
use common\models\FeeDetail;
use components\Helper;

class OtherFee extends BaseOtherFee
{
    const MODULE_RENEWAL = 'RENEWAL_FEES';
    const MODULE_REGISTRATION = 'REGISTRATION';
    const MODULE_SHORT_FEE = 'SHORT_FEE';

    const STATUS_PAID = 1;
    const STATUS_UNPAID = 0;
    const PAYMENT_MODE_UBI = 'UBI';
    const PAYMENT_MODE_IDBI = 'IDBI';
    const PAYMENT_MODE_ICICI = 'ICICI';
    const PAYMENT_MODE_HDFC = 'HDFC';
    const PAYMENT_MODE_CSC_WALLET = 'CSC';

    const STUDY_CENTER_RENEWAL_FEES = 1;
    const ACCREDITATION_REGISTRATION_FEES = 2;
    const SHORT_FEES = 3;
    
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
                'attributes' => ['module','reference_type','reference_id']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'module' => 'cleanEncodeUTF8',
                        'reference_type' => 'cleanEncodeUTF8',
                        'reference_id' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'module' => 'cleanEncodeUTF8',
                        'reference_type' => 'cleanEncodeUTF8',
                        'reference_id' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
        ];
    }

    private static function findByParams($params = [])
    {
        $modelAQ = self::find();
        $tableName = self::tableName();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        else {
            $modelAQ->select($tableName . '.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName . '.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['referenceType'])) {
            $modelAQ->andWhere($tableName . '.reference_type =:referenceType', [':referenceType' => $params['referenceType']]);
        }
        
        if (isset($params['referenceId'])) {
            $modelAQ->andWhere($tableName . '.reference_id =:referenceId', [':referenceId' => $params['referenceId']]);
        }

        if (isset($params['module'])) {
            $modelAQ->andWhere($tableName . '.module =:module', [':module' => $params['module']]);
        }
        if (isset($params['inModule'])) {
            $modelAQ->andWhere(['IN', $tableName . '.module', $params['inModule']]);
        }

        if (isset($params['payStatus'])) {
            $modelAQ->andWhere($tableName . '.status =:payStatus', [':payStatus' => $params['payStatus']]);
        }

        //echo $modelAQ->createCommand()->rawSql; die;
        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public static function findByReferenceId($referenceId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['referenceId' => $referenceId], $params));
    }

    public static function checkOtherFeeStatus($params)
    {
        $otherFeeModel = self::findByReferenceId($params['referenceId'], [
                    'module' => $params['module'],
                    'referenceType' => $params['referenceType'],
                    'payStatus' => self::STATUS_PAID
        ]);

        if (empty($otherFeeModel)) {
            return false;
        }
        if ($otherFeeModel['status'] == self::STATUS_PAID) {
            return true;
        }
        return false;
    }
   

    public static function addRenewalFees($feesData = [], $studyCenterId)
    {
        if (empty($feesData)) {
            throw new \components\exceptions\AppException('No fee data found !!');
        }
        $model = self::find()->where(['reference_id' => $studyCenterId,
                    'module' => self::MODULE_RENEWAL,
                    'reference_type' => self::STUDY_CENTER_RENEWAL_FEES
                ])->one();
        if (!empty($model) && $model->status == self::STATUS_PAID) {
            throw new \components\exceptions\AppException('You have already paid renewal fees !!');
        }
        if (empty($model)) {
            $model = new OtherFee();
            $model->reference_id = $studyCenterId;
            $model->module = self::MODULE_RENEWAL;
            $model->reference_type = self::STUDY_CENTER_RENEWAL_FEES;
        }
        $model->total_fee = $feesData['totalFees'];
        
        if ($model->save()) {
            $feeDetails = OtherFeeDetail::findByOtherFeesId($model->id, [
                        'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
                        'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
            ]);
            if (!empty($feeDetails)) {
                foreach ($feeDetails as $key => $value) {
                    $value->delete();
                }
            }
            foreach ($feesData as $key => $value) {
                if (array_key_exists($key, OtherFeeDetail::getOtherFeeType())) {
                    $feeDetailsModel = new OtherFeeDetail();
                    $feeDetailsModel->other_fees_id = $model->id;
                    $feeDetailsModel->component_type = (string) $key;
                    $feeDetailsModel->component_amount = $value['totalFee'];
                    $feeDetailsModel->unit_rate = $value['unitRate'];
                    $feeDetailsModel->no_of_unit = $value['noOfUnits'];
                    $feeDetailsModel->save();
                }
            }
            return $model->id;
        }
    }
    
    public static function getRenewalFeesByReferenceId($referenceId)
    {
        $list = [];
        $data = self::findByReferenceId($referenceId, [
                    'module' => self::MODULE_RENEWAL,
        ]);
        if (empty($data)) {
            return $list;
        }
        $feeDetails = OtherFeeDetail::findByOtherFeesId($data['id'], [
                    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
        ]);
        $list['totalFees'] = $data['total_fee'];
        $total = 0;
        foreach ($feeDetails as $key => $value) {
            if ($value['component_type'] == OtherFeeDetail::RENEWAL_FEE) {
                $list['applicationFees'] = $value['component_amount'];
            }
            else {
                $total += $value['component_amount'];
            }
        }
        $list['registrationFees'] = $total;
        $list['id'] = $data['id'];
        return $list;
    }
    
    public static function getOtherFees($referenceId, $params = [])
    {
        $list = [];
        $data = self::findByStudentId($referenceId, $params);
        if (empty($data)) {
            return $list;
        }
        $feeDetails = StudentFeeDetail::findByStudentFeesId($data['id'], [
                    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
        ]);
        $list['totalFees'] = $data['total_fee'];
        $total = 0;
        foreach ($feeDetails as $key => $value) {
            if ($value['component_type'] == OtherFeeDetail::APPLICATION_FORM_FEE) {
                $list['applicationFees'] = $value['component_amount'];
            }
            else {
                $total += $value['component_amount'];
            }
        }
        $list['registrationFees'] = $total;
        $list['id'] = $data['id'];
        return $list;
    }

    public static function getOtherFeesByReferenceId($referenceId, $params = [])
    {
        $list = [];
        $data = self::findByReferenceId($referenceId, $params);
        if (empty($data)) {
            return $list;
        }
        $feeDetails = OtherFeeDetail::findByOtherFeesId($data['id'], [
                    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
        ]);
        $list['totalFees'] = $data['total_fee'];
        $total = 0;
        foreach ($feeDetails as $key => $value) {
            if ($value['component_type'] == OtherFeeDetail::APPLICATION_FORM_FEE) {
                $list['applicationFees'] = $value['component_amount'];
            }
            else {
                $total += $value['component_amount'];
            }
        }
        $list['registrationFees'] = $total;
        $list['id'] = $data['id'];
        return $list;
    }

    public static function otherFeeComponentName($module)
    {
        $modulesList = [
            self::MODULE_SHORT_FEE => 'Short Fee',
            self::MODULE_E_SERVICES => 'E Service',
            self::MODULE_RE_APPEAR => 'Re Appear'
        ];
        return (isset($modulesList[$module])) ? $modulesList[$module] : '';
    }

    public static function addEserviceFees($feesData = [])
    {
        if (empty($feesData)) {
            throw new \components\exceptions\AppException('No fee data found !!');
        }
        $model = new OtherFee();
        $model->reference_id = Yii::$app->student->identity->id;
        $model->module = self::MODULE_RENEWAL;
        $model->total_fee = $feesData['totalFees'];
        
        if ($model->save()) {
            $feeDetails = OtherFeeDetail::findByStudentFeesId($model->id, [
                        'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
                        'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
            ]);
            if (!empty($feeDetails)) {
                foreach ($feeDetails as $key => $value) {
                    $value->delete();
                }
            }
            foreach ($feesData as $key => $value) {
                if (array_key_exists($key, \common\models\FeeDetail::getEServiceFeeType())) {
                    $feeDetailsModel = new StudentFeeDetail();
                    $feeDetailsModel->student_fees_id = $model->id;
                    $feeDetailsModel->component_type = $key;
                    $feeDetailsModel->component_amount = $value['totalFee'];
                    $feeDetailsModel->unit_rate = $value['unitRate'];
                    $feeDetailsModel->no_of_unit = $value['noOfUnits'];
                    $feeDetailsModel->save(false);
                }
            }
            return $model->id;
        }
    }

    public static function processAfterPayment($otherFeeId)
    {
        $otherFeesModel = OtherFee::findById($otherFeeId, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if (!empty($otherFeesModel)) {
            $otherFeesModel->status = OtherFee::STATUS_PAID;
            $otherFeesModel->save(TRUE, ['status']);
        }

        return TRUE;
    }

    public static function getPaymentModules()
    {
        return [
            self::MODULE_RENEWAL => 'Renewal',
        ];
    }
    
     /**
     * Set pay_status and status to 1
     * @param type $params
     * @return boolean
     */
    public static function processAfterSuccessfullPayment($params = [])
    {
        $otherFeesModel = OtherFee::findById($params['otherFeeId'], [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);
        if (!empty($otherFeesModel)) {
            $otherFeesModel->status = OtherFee::STATUS_PAID;
            $otherFeesModel->save(TRUE, ['status']);
        }
        
        $studyCenterModel = StudyCenter::findById($params['studyCenterId'], [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);
        
        if (!empty($studyCenterModel) && $otherFeesModel->module != OtherFee::MODULE_SHORT_FEE) {
            $studyCenterModel->renewal_required = 0;
            $studyCenterModel->accreditation_date = date('Y-m-d');$studyCenterModel->accreditation_year = date('Y');
            $studyCenterModel->accreditation_expiry_date = date('Y-m-d', strtotime('+5 years'));
            $studyCenterModel->save(TRUE, ['renewal_required', 'accreditation_date', 'accreditation_year', 'accreditation_expiry_date']);
        }
        
        return TRUE;
    }
    
    public static function calculateRenewalFees($studyCenterModel, $isForeignAI = false) 
    {
        $renewalFee = OtherFeeDetail::STUDY_CENTER_RENEWAL_FEES;
        $onlineFee = OtherFeeDetail::ONLINE_FEES;
        if($isForeignAI){
            $renewalFee = OtherFeeDetail::FOREIGN_STUDY_CENTER_RENEWAL_FEES;
            $onlineFee = OtherFeeDetail::FOREIGN_ONLINE_FEES;
        }
        
        $otherFeeDetails[OtherFeeDetail::RENEWAL_FEE]['totalFee'] = $renewalFee;
        $otherFeeDetails[OtherFeeDetail::RENEWAL_FEE]['unitRate'] = $renewalFee;
        $otherFeeDetails[OtherFeeDetail::RENEWAL_FEE]['noOfUnits'] = 1;
        
        $otherFeeDetails[OtherFeeDetail::APPLICATION_FORM_FEE]['totalFee'] = $onlineFee;
        $otherFeeDetails[OtherFeeDetail::APPLICATION_FORM_FEE]['unitRate'] = $onlineFee;
        $otherFeeDetails[OtherFeeDetail::APPLICATION_FORM_FEE]['noOfUnits'] = 1;

        $lateFee = 0;
        if (!empty($studyCenterModel->accreditation_expiry_date) && date('Y-m-d') > $studyCenterModel->accreditation_expiry_date) {
            $daysDifference = Helper::getDaysBetweenTwoDates($studyCenterModel->accreditation_expiry_date, date('Y-m-d'));
            $lateFee = ($isForeignAI) ? OtherFeeDetail::FOREIGN_STUDY_CENTER_RENEWAL_LATE_FEES_30_DAYS : OtherFeeDetail::STUDY_CENTER_RENEWAL_LATE_FEES_30_DAYS; 
            if ($daysDifference > 90) {
                $lateFee = ($isForeignAI) ? OtherFeeDetail::FOREIGN_STUDY_CENTER_RENEWAL_LATE_FEES_180_DAYS :OtherFeeDetail::STUDY_CENTER_RENEWAL_LATE_FEES_180_DAYS; 
            } elseif ($daysDifference > 60) {
                $lateFee = ($isForeignAI) ? OtherFeeDetail::FOREIGN_STUDY_CENTER_RENEWAL_LATE_FEES_90_DAYS :OtherFeeDetail::STUDY_CENTER_RENEWAL_LATE_FEES_90_DAYS;  
            } elseif ($daysDifference > 30) {
                $lateFee = ($isForeignAI) ? OtherFeeDetail::FOREIGN_STUDY_CENTER_RENEWAL_LATE_FEES_60_DAYS :OtherFeeDetail::STUDY_CENTER_RENEWAL_LATE_FEES_60_DAYS; 
            }
            $otherFeeDetails[OtherFeeDetail::RENEWAL_LATE_FEE]['totalFee'] = $lateFee;
            $otherFeeDetails[OtherFeeDetail::RENEWAL_LATE_FEE]['unitRate'] = $lateFee;
            $otherFeeDetails[OtherFeeDetail::RENEWAL_LATE_FEE]['noOfUnits'] = 1;   
        }
                
        $otherFeeDetails['totalFees'] = $renewalFee + $onlineFee + $lateFee;
        return $otherFeeDetails;
    }
    
    public static function getReferenceTypeDropdown()
    {
        return [
            self::STUDY_CENTER_RENEWAL_FEES => 'Renewal Fees',
            self::ACCREDITATION_REGISTRATION_FEES => "Registration Fees"
        ];
    }
    
    /**
     * calculateAccreditationRegistrationFees
     * @return type
     */
    public static function calculateAccreditationRegistrationFees() {
        $otherFeeDetails[OtherFeeDetail::RENEWAL_FEE]['totalFee'] = OtherFeeDetail::ACCREDITATION_REGISTRATION_FEES;
        $otherFeeDetails[OtherFeeDetail::RENEWAL_FEE]['unitRate'] = OtherFeeDetail::ACCREDITATION_REGISTRATION_FEES;
        $otherFeeDetails[OtherFeeDetail::RENEWAL_FEE]['noOfUnits'] = 1;
        
        $otherFeeDetails[OtherFeeDetail::APPLICATION_FORM_FEE]['totalFee'] = OtherFeeDetail::ONLINE_FEES;
        $otherFeeDetails[OtherFeeDetail::APPLICATION_FORM_FEE]['unitRate'] = OtherFeeDetail::ONLINE_FEES;
        $otherFeeDetails[OtherFeeDetail::APPLICATION_FORM_FEE]['noOfUnits'] = 2;
                
        $otherFeeDetails['totalFees'] = OtherFeeDetail::ACCREDITATION_REGISTRATION_FEES + OtherFeeDetail::ONLINE_FEES;
        return $otherFeeDetails;
    }
    
    /**
     * addAccreditationRegistrationFees
     * @param type $feesData
     * @param type $studyCenterId
     * @return type
     * @throws \components\exceptions\AppException
     */
    public static function addAccreditationRegistrationFees($feesData = [], $centerRegistrationId)
    {
        if (empty($feesData)) {
            throw new \components\exceptions\AppException('No fee data found !!');
        }
        $model = self::find()->where(['reference_id' => $centerRegistrationId,
                    'module' => self::MODULE_REGISTRATION,
                    'reference_type' => self::ACCREDITATION_REGISTRATION_FEES
                ])->one();
        if (!empty($model) && $model->status == self::STATUS_PAID) {
            throw new \components\exceptions\AppException('You have already paid renewal fees !!');
        }
        if (empty($model)) {
            $model = new OtherFee();
            $model->reference_id = $centerRegistrationId;
            $model->module = self::MODULE_REGISTRATION;
            $model->reference_type = self::ACCREDITATION_REGISTRATION_FEES;
        }
        $model->total_fee = $feesData['totalFees'];
        
        if ($model->save()) {
            $feeDetails = OtherFeeDetail::findByOtherFeesId($model->id, [
                        'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
                        'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
            ]);
            if (!empty($feeDetails)) {
                foreach ($feeDetails as $key => $value) {
                    $value->delete();
                }
            }
            foreach ($feesData as $key => $value) {
                if (array_key_exists($key, OtherFeeDetail::getOtherFeeType())) {
                    $feeDetailsModel = new OtherFeeDetail();
                    $feeDetailsModel->other_fees_id = $model->id;
                    $feeDetailsModel->component_type = (string) $key;
                    $feeDetailsModel->component_amount = $value['totalFee'];
                    $feeDetailsModel->unit_rate = $value['unitRate'];
                    $feeDetailsModel->no_of_unit = $value['noOfUnits'];
                    $feeDetailsModel->save();
                }
            }
            return $model->id;
        }
    }
}
