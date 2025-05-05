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
    const TRANSCRIPT_POSTAL_FEE = 1250;
    const APPLICATION_FEE = 70;
    const INTERNATIONAL_APPLICATION_FEE = 20;
    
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
    const X_PASSING_YEAR_CHANGE = 29;
    const DIVYANG = 30;
    const CHANGE_BLOCK = 32;
    const CHANGE_STREAM = 33;
    const CHANGE_BOARD = 34;
    const ORIGINAL_MARKSHEET_PART_ADMISSION = 35;
    const APPLY_TRANSCRIPT = 36;
    const CHANGE_MOBILE_NUMBER = 37;
    const TOC_LATE_FEE = 38;
    const TMA_Fee = 44;
    const CHANGE_EXAM_CENTER = 46;
    const REVISED_MARK_SHEET = 47;
    const REVISED_PASSING_CERTIFICATE = 48;
    const REVISED_MIGRATION_CERTIFICATE = 49;
    const CHANGE_STUDENT_SIGNATURE = 50;
    const CHANGE_PART_ADMISSION = 52;
    const RE_UPLOAD_TMA = 53;
    const REMOVE_TOC = 55;
    const CHANGE_COURSE = 54;
    const ORIGINAL_IMPROVEMENT_MARKSHEET = 58;
    const REMOVE_SUBJECT = 57;
    const VALIDATION_TYPE_DURATION = 1;
    const VALIDATION_TYPE_CHANGE = 2;
    const VALIDATION_TYPE_CORRECTION = 3;
    const MOBILE_TYPE_PRIMARY = 1;
    const MOBILE_TYPE_OTHER = 2;
   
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
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['title','type','valid_upto','validation_type','description']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'title' => 'cleanEncodeUTF8',
                        'type' => 'cleanEncodeUTF8',
                        'valid_upto' => 'cleanEncodeUTF8',
                        'validation_type' => 'cleanEncodeUTF8',
                        'description' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'title' => 'cleanEncodeUTF8',
                        'type' => 'cleanEncodeUTF8',
                        'valid_upto' => 'cleanEncodeUTF8',
                        'validation_type' => 'cleanEncodeUTF8',
                        'description' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
            \components\behaviors\GuidBehavior::className()
        ];
    }
    
    public function afterSave($insert, $changedAttributes)
    {
        (new caching\ModelCache(self::className(), ['forceCache' => true]))->removeModelCache();
        return parent::afterSave($insert, $changedAttributes);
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
            $modelAQ->orderBy('eservice_detail.with_effect_date desc');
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
    
    public static function getName($eserviceId, $params = [])
    {
        $model = self::findById($eserviceId);
        if(empty($model)){
            return '';
        }
        return $model['title'];
    }

    public static function getAllEservices($params = []) {
        $queryParams = [
            'selectCols' => [
                'title', 'eservice.id', 'eservice_detail.fee', 'eservice_detail.international_fee', 'eservice.guid', 'eservice.is_active',  'eservice.is_deleted'
            ],
           // 'status' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
           // 'isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO,
            'resultCount' => 'all',
            'joinEserviceDetail' => TRUE,
            'orderBy' => ['eservice_detail.created_on' => SORT_DESC],
            'forceCache' => true
        ];
        $results = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        $eservices = array();
        foreach($results as $key => $val){
            $eservices[$val['id']] = $val;
        }
        return $eservices;
    }
    
    public static function getEserviceDropdown($params =[])
    {
        $queryParams = [
            
            'isDeleted' => caching\ModelCache::IS_DELETED_NO,
            'status' => caching\ModelCache::IS_ACTIVE_YES,
            'resultCount' => caching\ModelCache::RETURN_ALL,
            'forceCache' => true
        ];
        $eservices = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        $data = [];
        foreach ($eservices as $list) {
            $data[$list['id']] = $list['title'];
        }
        return $data;
    }

    public static function calculateEserviceFees($eserviceId, $noOfUnits, $deliveryType = null, $params = []) 
    {
        $admissionType = Student::ADMISSION_TYPE_DOMESTIC;
        if(!empty($params) && !empty($params['studentModel'])){
            $admissionType = $params['studentModel']->admission_type;
        }
        
        $feeDetails = EserviceDetail::findByEserviceId($eserviceId, ['joinEServiceDetail' => true]);
        $fee = $feeDetails['fee'];
        $applicationFee = Eservice::APPLICATION_FEE;
        
        if($admissionType == Student::ADMISSION_TYPE_FOREIGN){
            $fee = $feeDetails['international_fee'];
            $applicationFee = Eservice::INTERNATIONAL_APPLICATION_FEE;
        }
        if(empty($fee)){
            throw new \components\exceptions\AppException('No fee details found');
        }
        
        $totalFees = $noOfUnits * $fee;
        $eserviceFeeDetails['eservice_fee']['totalFee'] = $totalFees;
        $eserviceFeeDetails['eservice_fee']['unitRate'] = $fee;
        $eserviceFeeDetails['eservice_fee']['noOfUnits'] = $noOfUnits;
        
        //Postal Fee
        if($deliveryType == Eservice::DELIVERY_BY_POST){          
            $eserviceFeeDetails[FeeDetail::POSTAL_FEE]['totalFee'] = Eservice::POSTAL_FEE;
            $eserviceFeeDetails[FeeDetail::POSTAL_FEE]['unitRate'] = Eservice::POSTAL_FEE;
            $eserviceFeeDetails[FeeDetail::POSTAL_FEE]['noOfUnits'] = 1;
            $totalFees = $totalFees + Eservice::POSTAL_FEE;
        }
        
        // Transcript Postal Fee
        if($deliveryType == Eservice::DELIVERY_BY_POST && $eserviceId == Eservice::APPLY_TRANSCRIPT){
             
            $eserviceFeeDetails[FeeDetail::POSTAL_FEE]['totalFee'] = Eservice::TRANSCRIPT_POSTAL_FEE;
            $eserviceFeeDetails[FeeDetail::POSTAL_FEE]['unitRate'] = Eservice::TRANSCRIPT_POSTAL_FEE;
            $eserviceFeeDetails[FeeDetail::POSTAL_FEE]['noOfUnits'] = 1;
            $totalFees = $totalFees + Eservice::TRANSCRIPT_POSTAL_FEE;
        }
        
        //Application Fee for all eservices except Divyang
        if($eserviceId != Eservice::DIVYANG){
            $eserviceFeeDetails[FeeDetail::APPLICATION_FORM_FEE]['totalFee'] = $applicationFee;
            $eserviceFeeDetails[FeeDetail::APPLICATION_FORM_FEE]['unitRate'] = $applicationFee;
            $eserviceFeeDetails[FeeDetail::APPLICATION_FORM_FEE]['noOfUnits'] = 1;
            $totalFees = $totalFees + $applicationFee;
        }
        $eserviceFeeDetails['totalFees'] = $totalFees;
        return $eserviceFeeDetails;
    }

    public static function getDuplicateDocuments() {
        return [
            self::PASS_CERTIFICATE => 'Duplicate copy of the Pass Certificate',
            self::PROVISIONAL_CERTIFICATE => 'Duplicate Provisional Certificate',
            self::MIGRATION_CERTIFICATE => 'Duplicate Migration Certificate',
            self::MARK_SHEET => 'Duplicate Mark Sheet',
            self::IDENTITY_CARD => 'Duplicate Identity Card',
            self::ORIGINAL_MARKSHEET_PART_ADMISSION => 'Original Marksheet for Part Admission',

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
           // self::DELIVERY_BY_HAND => 'By Hand',
            self::DELIVERY_BY_POST => 'By Post',
        ];
    }

    public static function getDeliveryByHand() {
        return [
            self::DELIVERY_BY_HAND => 'By Hand',
            
        ];
    }

    public static function getDeliveryByPost() {
        return [
            self::DELIVERY_BY_POST => 'By Post',
        ];
    }
    
    public static function getList($params = []){
        $results = self::findByParams([
            'isDeleted' => caching\ModelCache::IS_DELETED_NO,
            'resultCount' => caching\ModelCache::RETURN_ALL
        ]);
        
        $list = [];
        foreach($results as $result) {
            $list[$result['id']] = $result['title'];
        }
        
        return $list;
    }
    
    public static function getChangeList(){
        return [ 
            self::NAME_CHANGE => 'Name Change',
            self::FATHER_NAME_CHANGE => 'Father Name Change' , 
            self::MOTHER_NAME_CHANGE => 'Mother Name Change' , 
            self::PHOTOGRAPH_CHANGE => 'Photograph Change' ,
            self::DOB_CHANGE => 'Date of Birth Change',
            self::CHANGE_STUDENT_SIGNATURE => 'Change Student Signature'
        ];
    }

    public static function getMMList(){
        return [ 
            self::NAME_CHANGE => 'Name Change',
            self::FATHER_NAME_CHANGE => 'Father Name Change' , 
            self::MOTHER_NAME_CHANGE => 'Mother Name Change' , 
            self::PHOTOGRAPH_CHANGE => 'Photograph Change' ,
            self::DOB_CHANGE => 'Date of Birth Change',
            self::DOB_CORRECTION => 'Date of Birth Correction',
            self::ADD_TOC => 'Add IOC',
            self::NAME_CORRECTION => 'Name Correction',
            self::FATHER_NAME_CORRECTION => 'Father Name Correction' , 
            self::MOTHER_NAME_CORRECTION => 'Mother Name Correction' , 
            self::PASS_CERTIFICATE => 'Duplicate Copy of the Pass Certificate',
            self::MIGRATION_CERTIFICATE => 'Duplicate Migration Certificate' , 
            self::MARK_SHEET => 'Duplicate Marksheet' , 
            self::REVISED_MARK_SHEET =>   'Revised Marksheet',
            self::REVISED_PASSING_CERTIFICATE => 'Revised Pass Certicate',
            self::REVISED_MIGRATION_CERTIFICATE => 'Revised Migration Certificate',
            self::APPLY_TRANSCRIPT => 'Apply Transcript',
            self::ORIGINAL_MARKSHEET_PART_ADMISSION => 'Original Marksheet for Part Admission',
            self::ORIGINAL_IMPROVEMENT_MARKSHEET => 'Original Improvement Marksheet'
        ];
    }
    
 
    public static function getCorrectionType($guid){
        $results = self::findByGuid($guid);
        $list = [];
        $list[$results['id']] = $results['title'];
        return $list;
    }
    
    public static function uploadFile($model) 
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
    
    public static function getBasicDetailChange()
    {
        return [ 
            self::NAME_CHANGE,
            self::FATHER_NAME_CHANGE , 
            self::MOTHER_NAME_CHANGE , 
            self::GUARDIAN_NAME_CHANGE,
            self::DOB_CHANGE
        ];
    }
    
    public static function getBasicDetailCorrection()
    {
        return [ 
            self::NAME_CORRECTION,
            self::FATHER_NAME_CORRECTION , 
            self::MOTHER_NAME_CORRECTION , 
            self::GUARDIAN_NAME_CORRECTION,
            self::DOB_CORRECTION
        ];
    }
    
    public static function getOtherDetailsChange()
    {
        return [ 
            self::RELIGION_CHANGE,
            self::PREV_QUALIFICATION_CHANGE , 
            self::SOCIAL_CATEGORY_CHANGE,
            self::DISABILITY_CHANGE,
            self::X_PASSING_YEAR_CHANGE
        ];
    }
    
    public static function getOtherDetailsChange2()
    {
        return [ 
            self::CHANGE_CORRESPONDENCE_ADDRESS,
            self::CHANGE_PERMANENT_ADDRESS , 
            self::GENDER_CHANGE , 
            self::STUDY_MEDIUM_CHANGE,
            self::DIVYANG,
            self::CHANGE_BOARD,
            self:: APPLY_TRANSCRIPT,
            self::CHANGE_MOBILE_NUMBER
        ];
    }
    
    public static function getSubjectChange()
    {
        return [ 
            self::CHANGE_COURSE,
            self::REMOVE_TOC,
            self::CHANGE_PART_ADMISSION,
            self::CHANGE_SUBJECT,    
            self::ADD_SUBJECT , 
            self::ADD_TOC , 
            self::STUDY_CENTER_CHANGE,
            self::TOC_LATE_FEE,
            self::REMOVE_SUBJECT
        ];
    }
    
    public static function getDocumentChange()
    {
        return [ 
            self::PHOTOGRAPH_CHANGE,
            self::PASS_CERTIFICATE , 
            self::MIGRATION_CERTIFICATE , 
            self::IDENTITY_CARD,
            self::MARK_SHEET,
            self::PROVISIONAL_CERTIFICATE,
            self::ORIGINAL_MARKSHEET_PART_ADMISSION,
            self::REVISED_MARK_SHEET,
            self::REVISED_PASSING_CERTIFICATE,
            self::REVISED_MIGRATION_CERTIFICATE,
            self::CHANGE_STUDENT_SIGNATURE,
            self::ORIGINAL_IMPROVEMENT_MARKSHEET
        ];
    }

    public static function byPostAddressRequiredServicesList()
    {
        return [ 
            self::PASS_CERTIFICATE,
            self::MIGRATION_CERTIFICATE,
            self::MARK_SHEET,
            self::PROVISIONAL_CERTIFICATE,
            self::ORIGINAL_MARKSHEET_PART_ADMISSION,
            self::REVISED_MARK_SHEET,
            self::REVISED_PASSING_CERTIFICATE,
            self::REVISED_MIGRATION_CERTIFICATE,
            self::ORIGINAL_IMPROVEMENT_MARKSHEET 
        ];
    }

    public static function getTmaChange()
    {
        return [ 
            self::RE_UPLOAD_TMA,
        ];
    }
    
    public static function getURL()
    {
        return [ 
            self::CHANGE_PART_ADMISSION => "/eservice/change-part-admission?guid=",
            self::ADD_SUBJECT => "/eservice/add-subject?guid=",
            self::PASS_CERTIFICATE => "/eservice/duplicate-document?guid=", 
            self::MIGRATION_CERTIFICATE => "/eservice/duplicate-document?guid=" , 
            self::IDENTITY_CARD => "/eservice/duplicate-id-card?guid=",
            self::MARK_SHEET => "/eservice/duplicate-document?guid=",
            self::PROVISIONAL_CERTIFICATE => "/eservice/duplicate-document?guid=" ,
            self::NAME_CHANGE => "/eservice/update-details?guid=",
            self::NAME_CORRECTION => "/eservice/update-details?guid=",
            self:: FATHER_NAME_CHANGE => "/eservice/update-details?guid=",
            self::FATHER_NAME_CORRECTION=>"/eservice/update-details?guid=",
            self::MOTHER_NAME_CHANGE => "/eservice/update-details?guid=",
            self::MOTHER_NAME_CORRECTION => "/eservice/update-details?guid=",
            self::GUARDIAN_NAME_CHANGE => "/eservice/update-details?guid=",
            self::GUARDIAN_NAME_CORRECTION => "/eservice/update-details?guid=",
            self::RELIGION_CHANGE => "/eservice/other-details?guid=",
            self::PREV_QUALIFICATION_CHANGE => "/eservice/other-details-change?guid=",
            self::SOCIAL_CATEGORY_CHANGE => "/eservice/other-details-change?guid=",
            self::DISABILITY_CHANGE => "/eservice/other-details-change?guid=",
            self::CHANGE_CORRESPONDENCE_ADDRESS => "/eservice/change-address?guid=",
            self::CHANGE_PERMANENT_ADDRESS => "/eservice/change-address?guid=",
            self:: GENDER_CHANGE => "/eservice/other-details-change?guid=",
            self:: STUDY_CENTER_CHANGE => "/eservice/change-study-center?guid=",
            self::STUDY_MEDIUM_CHANGE=> "/eservice/other-details?guid=",
            self:: CHANGE_SUBJECT => "/eservice/change-subject?guid=",
            self:: ADD_TOC => "/eservice/add-toc?guid=",
            self::PHOTOGRAPH_CHANGE => "/eservice/photograph-change?guid=",
            self::DOB_CORRECTION => "/eservice/update-dob?guid=",
            self::DOB_CHANGE => "/eservice/update-dob?guid=",
            self::X_PASSING_YEAR_CHANGE => "/eservice/other-details-change?guid=",
            self::DIVYANG => "/eservice/divyang-form?guid=",
            self::ORIGINAL_MARKSHEET_PART_ADMISSION => "/eservice/duplicate-document?guid=" ,
            self::CHANGE_BOARD => "/eservice/board-change?guid=",
            self::APPLY_TRANSCRIPT => "/eservice/apply-transcript?guid=",
            self::CHANGE_MOBILE_NUMBER => "/eservice/change-mobile-number?guid=",
            self::TOC_LATE_FEE => "/eservice/toc-late-fee?guid=",
            self::REVISED_MARK_SHEET => "/eservice/duplicate-document?guid=",
            self::REVISED_PASSING_CERTIFICATE => "/eservice/duplicate-document?guid=",
            self::REVISED_MIGRATION_CERTIFICATE => "/eservice/duplicate-document?guid=",
            self::CHANGE_STUDENT_SIGNATURE => "/eservice/change-student-signature?guid=",
            self::RE_UPLOAD_TMA => "/eservice/re-upload-tma?guid=",
            self::REMOVE_TOC => "/eservice/remove-toc?guid=",
            self::CHANGE_COURSE => "/eservice/change-course?guid=",
            self::ORIGINAL_IMPROVEMENT_MARKSHEET => "/eservice/duplicate-document?guid=",
            self::REMOVE_SUBJECT => "/eservice/remove-subject?guid="
        ];
    }
    
    public static function checkDurationValidity($params){
        if(empty($params)){
            throw new \components\exceptions\AppException('Invalid Request!!', 403);
        }
        if(empty($params['academicCode']) || empty($params['validUpto']) || empty($params['streamCode']) || empty($params['blockCode'])){
             throw new \components\exceptions\AppException('Invalid Request!!', 403);
        }
        $streamCode = $params['streamCode'];
        $academicCode = $params['academicCode'];
        $validUpto = $params['validUpto'];
        $blockCode = $params['blockCode'];
        $queryParams['blockCode'] = $blockCode;
        $queryParams['streamCode'] = $streamCode;
        $block = BlockDate::findByAcademicYearCode($academicCode, $queryParams);
      
        if(empty($block)){
            $currentAcademicYear = AcademicYear::getActiveAcademicYearCode($streamCode);
            $validAcademcYear = $academicCode + $validUpto;
            if($validAcademcYear < $currentAcademicYear){
                return false;
            }
        }
        else{
            $endDate = $block['end_date'];
            if(empty($endDate)){
                return false;
            }
            $validDate =  date('Y-m-d', strtotime($endDate .'+'.$validUpto.' years'));
            $currentDate = date('Y-m-d');
            if(strtotime($currentDate) > strtotime($validDate)){
                return false;
            }
        }
        
        return true;
    }
    
    public static function checkChangeValidity($params, $studentId){
        $isValid = false;
        if(empty($params)){
            throw new \components\exceptions\AppException('Invalid Request!!', 403);
        }
        if(empty($params['academicCode']) || empty($params['streamCode']) || empty($params['blockCode'])){
             throw new \components\exceptions\AppException('Invalid Request!!', 403);
        }
        //$eserviceId = $params['eserviceId'];
        $result = $params['result'];
       // $streamCode = $params['streamCode'];
        
        if($result == Student::IS_RESULT_BLOCKED_NO || empty($result)){
            $isValid = true;
        }
        
//        if(($result == Student::IS_RESULT_PASS ||  $result == Student::IS_RESULT_FAIL) && 
//                in_array($params['eserviceId'], array(Eservice::CHANGE_SUBJECT))){
//           $isValid = true;
//        }
        
        if(($result == Student::IS_RESULT_PASS ||  $result == Student::IS_RESULT_FAIL)){
           $isValid = true;
        }
                
       /* if(($result == Student::IS_RESULT_ATTEMPTED)
                && ($streamCode == Stream::STREAM_1CODE || $streamCode == Stream::STREAM_2CODE)){
            $isValid = BlockDate::checkExamDate();
        }
        
        if(($result == Student::IS_RESULT_ATTEMPTED || $result == Student::IS_RESULT_PASS_ATTEMPTED || $result == Student::IS_RESULT_FAIL_ATTEMPTED)
                && ($streamCode == Stream::STREAM_1CODE || $streamCode == Stream::STREAM_2CODE)){
            $isValid = BlockDate::checkExamDataDownloadDate();
        }
        
        if($result == Student::IS_RESULT_ATTEMPTED && ($streamCode == Stream::STREAM_3CODE || $streamCode == Stream::STREAM_4CODE)){
            $isValid = ExamOnDemand::checkEserviceChangeValidity($studentId);
        }*/
        return $isValid;
    }

    public static function checkCorrectionValidity($params, $studentId){
        if(empty($params)){
            throw new \components\exceptions\AppException('Invalid Request!!', 403);
        }
        
        if(empty($params['academicCode']) || empty($params['streamCode']) || empty($params['blockCode'])){
             throw new \components\exceptions\AppException('Invalid Request!!', 403);
        }
        
        $result = $params['result'];
        $streamCode = $params['streamCode'];
        
        $isValid = false;
        if(($result == Student::IS_RESULT_ATTEMPTED || $result == Student::IS_RESULT_PASS_ATTEMPTED || $result == Student::IS_RESULT_FAIL_ATTEMPTED )
            && ($streamCode == Stream::STREAM_1CODE || $streamCode == Stream::STREAM_2CODE)){
            $isValid = BlockDate::checkExamDate();
        }
        
        if(($result == Student::IS_RESULT_ATTEMPTED || $result == Student::IS_RESULT_PASS_ATTEMPTED || $result == Student::IS_RESULT_FAIL_ATTEMPTED)
                && ($streamCode == Stream::STREAM_1CODE || $streamCode == Stream::STREAM_2CODE)){
            $isValid = BlockDate::checkExamDataDownloadDate();
        }
        
        if(($result == Student::IS_RESULT_ATTEMPTED || $result == Student::IS_RESULT_PASS_ATTEMPTED || $result == Student::IS_RESULT_FAIL_ATTEMPTED )
            && ($streamCode == Stream::STREAM_3CODE || $streamCode == Stream::STREAM_4CODE)){
            $isValid = ExamOnDemand::checkEserviceCorrectionValidity($studentId, $params);
        }
        
        if($result == Student::IS_RESULT_FAIL || $result == Student::IS_RESULT_PASS){
            $isValid =  true;
        }
        
        if($result == Student::IS_RESULT_BLOCKED_NO || empty($result)){
             $isValid =  true;
        }
        return $isValid;
    }
    
    public static function getValidationType()
    {
        return [
            self::VALIDATION_TYPE_DURATION => 'Duration Only',
            self::VALIDATION_TYPE_CHANGE => 'Change',
            self::VALIDATION_TYPE_CORRECTION => 'Correction',
        ];
    }
    
    public static function checkValidation($params, $studentId, $checkChange = TRUE, $checkDuration = TRUE){
        if(empty($params)){
           throw new \components\exceptions\AppException('Invalid Request!! ', 403);
        }
        
        $validUpto = $params['validUpto'];
        $academicCode = $params['academicCode'];
        $blockCode = $params['blockCode'];
        $streamCode = $params['streamCode'];
        $result = $params['result'];
        if(!empty($validUpto) && $checkDuration){
            $isDurationValid = Eservice::checkDurationValidity($params);
            if(!$isDurationValid){
               throw new \components\exceptions\AppException('Not Allowed, Duration Expired ', 403);
            }
        }
        
        $validationType = $params['validationType'];
       
        
        if(!empty($validationType) && $validationType == Eservice::VALIDATION_TYPE_CHANGE && $checkChange){
            $isChangeValid = Eservice::checkChangeValidity($params, $studentId);
            //print_r($isChangeValid);exit;
            if(!$isChangeValid){
                throw new \components\exceptions\AppException('Not Allowed, Change is restricted ', 403);
            }
        }
        
        if(!empty($validationType) && $validationType == Eservice::VALIDATION_TYPE_CORRECTION && $checkChange){
            $isCorrectionValid = Eservice::checkCorrectionValidity($params, $studentId);
            if(!$isCorrectionValid){
                throw new \components\exceptions\AppException('Not Allowed, Correction is restricted', 403);
            }
        }
        
        return true;
    }
    
    public static function checkDivyangValidation($studentId){
        $params['selectCols'] = array('id', 'stream_code', 'block_code', 'disability_id');
        $studentModel = Student::findById($studentId, $params);
        
        if(!in_array($studentModel['disability_id'], Eservice::validDisabilities())){
            throw new \components\exceptions\AppException('Divyang Eservice not allowed', 403);
        }
        
        if(!in_array($studentModel['is_result'], array(Student::IS_RESULT_PASS_ATTEMPTED, Student::IS_RESULT_FAIL_ATTEMPTED, Student::IS_RESULT_PASS_ATTEMPTED) )){
            throw new \components\exceptions\AppException('Divyang Eservice not allowed', 403);
        }
    }
    
    public static function checkPrevQualificationValidation($newPrevQualificationId, $studentId, $courseCode, $partAdmission){
       if ((in_array($newPrevQualificationId , array(\common\models\ListType::PREV_QUAL_X,\common\models\ListType::PREV_QUAL_XII,\common\models\ListType::PREV_QUAL_MORE_XII  )) && $courseCode == \common\models\Course::SECONDARY)
            || (in_array($newPrevQualificationId, array(\common\models\ListType::PREV_QUAL_XII,\common\models\ListType::PREV_QUAL_MORE_XII))&& $courseCode == \common\models\Course::SENIOR_SECONDARY)
            || $partAdmission == \common\models\ListType::PART_ADMISSION_YES) {
           
            $courseMaxSubjects = \common\models\Course::getCoursePartAdmissionMaxSubjects($courseCode);
            
            $pendingAddSubjects = StudentEservice::checkPendingRequests($studentId, Eservice::ADD_SUBJECT);
            $pendingTOCSubjects = StudentEservice::checkPendingRequests($studentId, Eservice::ADD_TOC);
            $pendingRequestsCount = $pendingAddSubjects + $pendingTOCSubjects;

            $alreadyRegisteredSubjects = \common\models\StudentSubject::getStudentSubject($studentId);
            $existingSubjectsCount = count($alreadyRegisteredSubjects);

            $previousSubjects = \common\models\StudentPreviousSubject::findStudentPreviousSubjects($studentId);
            $tocSubjectsCount = count($previousSubjects);
            if (!empty($courseMaxSubjects) && $existingSubjectsCount + $tocSubjectsCount + $pendingRequestsCount >= $courseMaxSubjects) {
                throw new \components\exceptions\AppException("Have applied for more than " . $courseMaxSubjects." subjects including TOC subjects ");
            }
        }
    }
    
    public static function validDisabilities(){
        return [
            ListType::DISABIITY_CEREBRAL_PALSY,
            ListType::DISABILITY_AUTISM,
            ListType::DISABILITY_MENTALLY_RETARDATION,
            ListType::DISABILITY_MULTIPLE_DISABILITIES,
            ListType::DISABILITY_VISUAL_IMPAIRMENT
        ];
    }
    
    public static function autoApprovedEservices(){
        return[
            Eservice::CHANGE_BLOCK,
            Eservice::CHANGE_STREAM,
            Eservice::GENDER_CHANGE,
            Eservice::ADD_SUBJECT,
            Eservice::RELIGION_CHANGE,
            Eservice::MARK_SHEET,
            Eservice::CHANGE_MOBILE_NUMBER
        ];
    }

    public static function eservicePaymentMethods()
    {
        $paymentOptions = [
            \common\models\StudentFee::PAYMENT_MODE_UBI,
            \common\models\StudentFee::PAYMENT_MODE_BOI,
            \common\models\StudentFee::PAYMENT_MODE_HDFC,
            // \common\models\StudentFee::PAYMENT_MODE_ICICI,
            \common\models\StudentFee::PAYMENT_MODE_CCAVENUE
        ];
        shuffle($paymentOptions);
        return $paymentOptions;
    }
    
}
