<?php

namespace common\models;

use Yii;
use common\models\base\Eservice as BaseEservice;

/**
 * Description of Eservice
 *
 * @author Anshita
 */
class Eservice extends BaseEservice {

    const ADMISSION = 1;
    const EXAMINATION = 2;
    const ADD_SUBJECT = 1;
    const PASS_CERTIFICATE = 2;
    const PROVISIONAL_CERTIFICATE = 3;
    const MIGRATION_CERTIFICATE = 4;
    const MARK_SHEET = 5;
    const IDENTITY_CARD = 6;
    const DELIVERY_BY_HAND = 1;
    const DELIVERY_BY_POST = 2;
    const POSTAL_FEE = 50;
    const APPLICATION_FEE = 50;
    const NAME_CORRECTION = 7;
    const NAME_CHANGE = 8;
    const FATHER_NAME_CORRECTION = 9;
    const FATHER_NAME_CHANGE = 10;
    const MOTHER_NAME_CORRECTION = 11;
    const MOTHER_NAME_CHANGE = 12;
    const RELIGION_CHANGE = 13;
    const PREV_QUALIFICATION_CHANGE = 14;
    const GUARDIAN_NAME_CHANGE = 15;
    const GUARDIAN_NAME_CORRECTION = 16;
    const STUDY_MEDIUM_CHANGE = 17;
    const PHOTOGRAPH_CHANGE = 18;
    const DOB_CORRECTION = 19;
    const DOB_CHANGE = 20;
    const SOCIAL_CATEGORY_CHANGE = 21;
    const DISABILITY_CHANGE = 22;
    const GENDER_CHANGE = 23;
    const STUDY_CENTER_CHANGE = 24;
    const CHANGE_SUBJECT = 25;
    const ADD_TOC = 26;
    const CHANGE_PERMANENT_ADDRESS = 27;
    const CHANGE_CORRESPONDENCE_ADDRESS = 28;

    /**
     * @inheritdoc
     */
    public function behaviors() {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['modified_on', 'created_on'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['modified_on'],
                ],
            ],
            \components\behaviors\GuidBehavior::className()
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

        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName . '.guid =:guid', [':guid' => $params['guid']]);
        }
        if (isset($params['type'])) {
            $modelAQ->andWhere($tableName . '.type =:type', [':type' => $params['type']]);
        }

        if (isset($params['title'])) {
            $modelAQ->andWhere($tableName . '.title =:title', [':title' => $params['title']]);
        }

        if (isset($params['joinEserviceDetail'])) {
            $modelAQ->innerJoin('eservice_detail', 'eservice_detail.eservice_id = eservice.id');
            $modelAQ->andWhere('eservice_detail.with_effect_date <=:withEffectDate', [':withEffectDate' => date('Y-m-d')]);
            $modelAQ->andWhere('eservice_detail.is_active =:isActive', [':isActive' => caching\ModelCache::IS_ACTIVE_YES]);
            $modelAQ->andWhere('eservice_detail.is_deleted =:isDeleted', [':isDeleted' => caching\ModelCache::IS_DELETED_NO]);
        }

        //echo $modelAQ->createCommand()->rawSql; die;
        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findById($id, $params = []) {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public static function findByGuid($guid, $params = []) {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }

    public static function findByKeys($params = []) {
        return self::findByParams($params);
    }

    public static function getTypeList() {
        return [
            self::ADMISSION => 'Admission',
            self::EXAMINATION => 'Examination',
        ];
    }

    public static function getAllEservices($params = []) {
        $queryParams = [
            'selectCols' => [
                'title', 'eservice.id', 'eservice_detail.fee', 'eservice.guid'
            ],
            'status' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
            'isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO,
            'resultCount' => 'all',
            'joinEserviceDetail' => TRUE,
            'orderBy' => ['eservice_detail.id' => SORT_DESC]
        ];
        $eservices = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        return $eservices;
    }

    public static function calculateEserviceFees($eserviceId, $noOfUnits, $deliveryType = null) {
        $feeDetails = EserviceDetail::findByEserviceId($eserviceId);
        $totalFees = $noOfUnits * $feeDetails['fee'];
        $eserviceFeeDetails['eservice_fee']['totalFee'] = $totalFees;
        $eserviceFeeDetails['eservice_fee']['unitRate'] = $feeDetails['fee'];
        $eserviceFeeDetails['eservice_fee']['noOfUnits'] = $noOfUnits;
        
        //Postal Fee
        if($deliveryType == Eservice::DELIVERY_BY_POST){
            $eserviceFeeDetails[FeeDetail::POSTAL_FEE]['totalFee'] = Eservice::POSTAL_FEE;
            $eserviceFeeDetails[FeeDetail::POSTAL_FEE]['unitRate'] = Eservice::POSTAL_FEE;
            $eserviceFeeDetails[FeeDetail::POSTAL_FEE]['noOfUnits'] = 1;
            $totalFees = $totalFees + Eservice::POSTAL_FEE;
        }
        
        $eserviceFeeDetails[FeeDetail::APPLICATION_FORM_FEE]['totalFee'] = Eservice::APPLICATION_FEE;
        $eserviceFeeDetails[FeeDetail::APPLICATION_FORM_FEE]['unitRate'] = Eservice::APPLICATION_FEE;
        $eserviceFeeDetails[FeeDetail::APPLICATION_FORM_FEE]['noOfUnits'] = 1;
        $totalFees = $totalFees + Eservice::APPLICATION_FEE;
        
        $eserviceFeeDetails['totalFees'] = $totalFees;
        return $eserviceFeeDetails;
    }

    public static function getDuplicateDocuments() {
        return [
            self::PASS_CERTIFICATE => 'Duplicate copy of the Pass Certificate',
            self::PROVISIONAL_CERTIFICATE => 'Duplicate Provisional Certificate',
            self::MIGRATION_CERTIFICATE => 'Duplicate Migration Certificate',
            self::MARK_SHEET => 'Duplicate Mark Sheet',
            self::IDENTITY_CARD => 'Duplicate Identity Card'
        ];
    }

    public static function getDocumentList($guid){
        $results = self::findByGuid($guid);
        $list = [];
        $list[$results['id']] = $results['title'];
        return $list;
    }
    
    public static function getDeliveryType() {
        return [
            self::DELIVERY_BY_HAND => 'By Hand',
            self::DELIVERY_BY_POST => 'By Post',
        ];
    }
    
    public static function getList($params = []){
        $results = self::findByParams([
            'isDeleted' => caching\ModelCache::IS_DELETED_NO,
            'status' => caching\ModelCache::IS_ACTIVE_YES,
            'resultCount' => caching\ModelCache::RETURN_ALL
        ]);
        
        $list = [];
        foreach($results as $result) {
            $list[$result['id']] = $result['title'];
        }
        
        return $list;
    }
    
     public static function getCorrectionType($guid){
        $results = self::findByGuid($guid);
        $list = [];
        $list[$results['id']] = $results['title'];
        return $list;
    }
    
    public function uploadFile($model) 
    {
        $studentId = Yii::$app->student->identity->id;
        $response = [];
        if (\Yii::$app->request->isPost) {
            $uploadDir = \Yii::$app->params['upload.dir'] . "/" . \Yii::$app->params['upload.dir.tempFolderName'];
            if (!empty($model->supporting_document)) {
                $extension = $model->supporting_document->extension;
                $fileName = time() . '_' . $model->supporting_document->baseName;
                $filePath = $uploadDir . '/' . $fileName . '.' . $extension;
                //saving the file to temporary folder
                if ($model->supporting_document->saveAs($filePath)) {
                    $result = \common\models\Media::saveOnS3($fileName . '.' . $extension, $extension);
                    if (!empty($result['media'])) {
                        $mediaId = $result['media']['orig'];
                        return $mediaId;
                    }
                } 
            }
        }
        return 0;
    }

}
