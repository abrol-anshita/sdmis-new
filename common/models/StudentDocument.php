<?php

namespace common\models;

use Yii;
use common\models\base\StudentDocument as BaseStudentDocument;

/**
 * Description of StudentDocument
 *
 * @author Pawan Kumar
 */
class StudentDocument extends BaseStudentDocument
{
    
    const CATEGORY_CERTIFICATE = 1;
    const DISABILITY_CERTIFICATE = 2;
    const EX_SERVICEMAN_CERTIFICATE = 3;
    const PHOTO = 4;
    const IDENTITY_DOCUMENT = 5;
    const SIGNATURE = 6;
    const BIRTH_CERTIFICATE = 7;
    const PREVIOUS_QUAL_CERTIFICATE = 8;
    const CORRESPONDENCE_CERTIFICATE = 9;
    const OTHER_CERTIFICATE = 10;
    const X_CERTIFICATE = 11;
    const PREV_CERTIFICATE = 12;
    const APPROVAL_LETTER_FROM_FORCE = 13;
    const APP_VIDEO = 20;
    const IS_APPROVED_NO = 0;
    const IS_APPROVED_YES = 1;
    const IS_REJECTED_YES = 2;
    const IS_RE_UPLOADED = 3;

    public function behaviors()
    {
        return [
            
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['student_id', 'media_id','type','name','url','is_approved']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'student_id' => 'cleanEncodeUTF8',
                        'media_id' => 'cleanEncodeUTF8',
                        'type' => 'cleanEncodeUTF8',
                        'name' => 'cleanEncodeUTF8',
                        'url' => 'cleanEncodeUTF8',
                        'is_approved' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'student_id' => 'cleanEncodeUTF8',
                        'media_id' => 'cleanEncodeUTF8',
                        'type' => 'cleanEncodeUTF8',
                        'name' => 'cleanEncodeUTF8',
                        'url' => 'cleanEncodeUTF8',
                        'is_approved' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
            \components\behaviors\GuidBehavior::className()
        ];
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
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['modified_on', 'created_on'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['modified_on'],
                ],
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
            if(is_array($params['id'])){
                $modelAQ->andWhere(['IN', $tableName . '.id', $params['id']]);
            } else {
                $modelAQ->andWhere($tableName . '.id =:id', [':id' => $params['id']]);
            }
        }

        if (isset($params['studentId'])) {
            $modelAQ->andWhere($tableName . '.student_id =:studentId', [':studentId' => $params['studentId']]);
        }
        
        if (isset($params['type'])) {
            if(is_array($params['type'])){
                $modelAQ->andWhere(['IN', $tableName . '.type', $params['type']]);
            } else {
                $modelAQ->andWhere($tableName . '.type =:type', [':type' => $params['type']]);
            }
        }
        
        if (isset($params['mediaId'])) {
            $modelAQ->andWhere($tableName . '.media_id =:mediaId', [':mediaId' => $params['mediaId']]);
        }
        
        if (isset($params['isPendingOrRejectedOrReUploadedDoc'])) {
            $modelAQ->andWhere(['IN', $tableName.'.is_approved', [self::IS_APPROVED_NO, self::IS_REJECTED_YES, self::IS_RE_UPLOADED]]);
        }
        
        if (isset($params['rejectedOnly'])) {
            $modelAQ->andWhere($tableName . '.is_approved =:rejectedOnly', [':rejectedOnly' => self::IS_REJECTED_YES]);
        }
        
        if (isset($params['pendingOnly'])) {
            $modelAQ->andWhere($tableName.'.is_approved = :pendingOnly', [':pendingOnly' => self::IS_APPROVED_NO]);
        }
        
        if (isset($params['reUploadedOnly'])) {
            $modelAQ->andWhere($tableName.'.is_approved = :reUploadedOnly', [':reUploadedOnly' => self::IS_RE_UPLOADED]);
        }
        
        if (isset($params['pending'])) {
            $modelAQ->andWhere(['IN', $tableName.'.is_approved', [self::IS_APPROVED_NO, ]]);
            $modelAQ->andWhere($tableName.'.is_approved != :noRejected ', ['noRejected' => self::IS_REJECTED_YES]);
        }
        
        if (isset($params['joinMedia'])) {
            $modelAQ->innerJoin('media', 'media.id = student_document.media_id');
        } else if(isset($params['leftJoinMedia'])) {
            $modelAQ->leftJoin('media', 'media.id = student_document.media_id');
        }

        if (isset($params['modifiedBy'])) {
            $modelAQ->andWhere($tableName . '.modified_by =:modifiedBy', [':modifiedBy' => $params['modifiedBy']]);
        }
        
        if (isset($params['modifiedDate'])) {
            $modelAQ->andWhere($tableName . '.modified_date =:modifiedDate', [':modifiedDate' => $params['modifiedDate']]);
        }
        
        $rawSql = $modelAQ->createCommand()->getRawSql();
        if($rawSql == 'SELECT `student_document`.* FROM `student_document`'){
            throw new \components\exceptions\AppException('Student Document Model parameter empty case.');
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findByStudentId($studentId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId], $params));
    }
    
    public static function SaveDocument($studentId, $type, $mediaId)
    {
        $studentModel = Student::findById($studentId);
        
        $model = self::findByStudentId($studentId, [
            'type' => $type,
            'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
        ]);
        if(empty($model)){
            $model = new \common\models\StudentDocument();
            $model->student_id = $studentId;
            $model->type = $type;
            if($studentModel['application_status'] == Student::APPLICATION_STATUS_DOC_REQUIRED){
                $model->is_approved = self::IS_RE_UPLOADED;
            }else{
                $model->is_approved = self::IS_APPROVED_NO;
            }
        }else{
            if($model->is_approved == self::IS_REJECTED_YES || $model->is_approved == self::IS_RE_UPLOADED || $model->is_approved == self::IS_APPROVED_NO){
                $model->is_approved = self::IS_RE_UPLOADED;
            }
        }
        $model->media_id = $mediaId;
        if($model->save()){
            return true;
        }
        return false;
    }
    
     public static function saveVideo($studentId, $mediaId)
    {
        $studentModel = Student::findById($studentId);
        $model = new \common\models\StudentDocument();
        $model->student_id = $studentId;
        $model->type = StudentDocument::APP_VIDEO;
        $model->is_approved = self::IS_APPROVED_NO;
        $model->media_id = $mediaId;
        if($model->save()){
            return true;
        }
        return false;
    }
    
    public static function isRejectedDocument($studentId, $params = [])
    {
        $params['rejectedOnly'] = TRUE;
        $params['existOnly'] = TRUE;
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId], $params));   
    }
    
    public static function isReUploadedDocument($studentId, $params = [])
    {
        $params['reUploadedOnly'] = TRUE;
        $params['existOnly'] = TRUE;
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId], $params));   
    }
    
    public static function isAllDocumentPending($studentId)
    {
        $total = self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId], ['countOnly' => TRUE]));
        $pending = self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId], ['pendingOnly' => TRUE, 'countOnly' => TRUE]));
        return ($total == $pending) ? TRUE : FALSE;
    }

    public static function checkPendingOrRejectedDoc($studentId, $params =[])
    {
        $params['isPendingOrRejectedOrReUploadedDoc'] =  TRUE;
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId], $params));
    }
    
    public static function getDocuments($studentId, $params = [])
    {
        $queryParams = [
            'selectCols' => 'student_document.*, media.cdn_path, media.id AS mediaId, media.created_on',
            'leftJoinMedia' => TRUE,
            'studentId' => $studentId,
            'resultCount' => caching\ModelCache::RETURN_ALL,
            'orderBy' => [
                'student_document.type' => SORT_ASC
            ]
        ];

        return self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
    }

    public static function getDocumentsByType($type, $params = [])
    {
        $queryParams = [
            'selectCols' => 'student_document.*, media.cdn_path, media.id AS mediaId, media.created_on',
            'leftJoinMedia' => TRUE,
            'type' => $type,
            'resultCount' => caching\ModelCache::RETURN_ALL,
            
        ];

        return self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
    }

    public static function getType()
    {
        return [
            self::CATEGORY_CERTIFICATE => 'Category Certificate',
            self::DISABILITY_CERTIFICATE => 'Disability Certificate',
            self::EX_SERVICEMAN_CERTIFICATE => 'Ex-Serviceman Certificate',
            self::PHOTO => 'Photo',
            self::IDENTITY_DOCUMENT => 'Identity Document',
            self::SIGNATURE => 'Signature',
            self::BIRTH_CERTIFICATE => 'Birth Certificate',
            self::PREVIOUS_QUAL_CERTIFICATE => 'Previous Qualification Certificate',
            self::CORRESPONDENCE_CERTIFICATE => 'Correspondence Certificate',
            self::OTHER_CERTIFICATE => 'Other Certificate',
            self::X_CERTIFICATE => 'Xth Certificate',
            self::PREV_CERTIFICATE => 'Previous Marksheet',
            self::APPROVAL_LETTER_FROM_FORCE => 'Appproval letter from force'
        ];
    }
    
    public static function getTypeName($id)
    {
        $data = self::getType();
        if(array_key_exists($id, $data)){
            return $data[$id];
        }
        return 'Invalid Value';
    }
    
    public static function getDocumentCount($studentId)
    {
        $count = self::findByStudentId($studentId, [
            'countOnly' => 1
        ]);
        if(!empty($count) && $count > 0){
            return $count;
        }
        return 0;
    }
    
    public static function getStudentDocumentComment($studentId = NULL)
    {
        $data = [];
        if(empty($studentId)){
           return $data;
        }

        $studentModel = self::findByStudentId($studentId, [
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
            'rejectedOnly' => true
        ]);
        
        if(empty($studentModel)){
           return $data;
        }

        foreach($studentModel as $value){
            $comments = \common\models\Notification::getStudentDocumentComments($studentId, [
                'studentDocumentId' => $value['id']
            ]);
            if(array_key_exists($value['id'], $comments)){
                $data[$value['type']] = $comments[$value['id']];
            }else{
                $data[$value['type']] = '';
            }
        }
        
        return $data;
    }

    public static function getStudentPhotoForAttendance($studentId = NULL, $options = [], $getDefaultPhoto = true)
    {
        $data = [];
        if(empty($studentId)){
           return \Yii::$app->params['student.default.photo'];
        }
        
        $params['resultCount'] = \common\models\caching\ModelCache::RETURN_ONE;
        $params['resultFormat'] = \common\models\caching\ModelCache::RETURN_TYPE_OBJECT;
        $studentModel = Student::findById($studentId, $params);

        $options['resultCount'] = \common\models\caching\ModelCache::RETURN_ONE;
        $options['resultFormat'] = \common\models\caching\ModelCache::RETURN_TYPE_OBJECT;
        $studentDocumentModel = self::findByStudentId($studentId, $options);
        
        if(!empty($studentDocumentModel)){
            return !empty($options['returnPrivateUrl']) ? $studentDocumentModel->media->cdn_path : Yii::$app->amazons3->getPrivateMediaUrl($studentDocumentModel->media->cdn_path);
        }
        
        if($options['type'] == self::PHOTO) {
        
            //if(!empty($studentModel->existing_learner)) {
                $dir = ($studentModel->course_code == Course::SECONDARY) ? \Yii::$app->params['existing_learner.s3.sec_photo'].'/' : \Yii::$app->params['existing_learner.s3.sr_sec_photo'].'/';
                $privatePhotoUrl =  \Yii::$app->params['existing_learner.s3.uri'] . $dir.trim(strtolower($studentModel->enrollment_no)).'.jpg';

                $photoUrl = Yii::$app->amazons3->getPrivateMediaUrl($privatePhotoUrl, true);

                $header_response = get_headers($photoUrl, 1); 
                if ( $getDefaultPhoto && strpos( $header_response[0], "200" ) != true ){
                    return false;
                }
                
                return !empty($options['returnPrivateUrl']) ? $privatePhotoUrl : $photoUrl;
            //}
        }
        
        if($options['type'] == self::SIGNATURE) {            
            return false;
        }
        
        return false;
    }

    /**
     * @param array $studentsModelArray
     * @return boolean|array ['id' => url]
     */
    public static function getStudentsPhotosForAttendance($studentsModelArray = [], $options = [], $getDefaultPhoto = true)
    {
        if(empty($studentsModelArray) || (!empty($studentsModelArray) && !is_array($studentsModelArray))){
            return [];
        }

        $studentIds = \yii\helpers\ArrayHelper::getColumn(\yii\helpers\ArrayHelper::toArray($studentsModelArray), 'id', false);
        $studentIds = implode(',',$studentIds);

        $options['selectCols'] = [
            'student_document.type',
            'student_document.student_id',
            'media.cdn_path'
        ];
        $options['leftJoinMedia'] = true;
        $options['resultCount'] = \common\models\caching\ModelCache::RETURN_ALL;
        $studentDocumentModels = self::findByStudentId($studentIds, $options);
        
        $returnStudentDocumentModels = [];
        if(!empty($studentDocumentModels)){
            foreach($studentDocumentModels as $i => $docs){
                $returnStudentDocumentModels[$docs['student_id']][$docs['type']] = empty($options['returnPrivateUrl']) ? Yii::$app->amazons3->getPrivateMediaUrl($docs['cdn_path']) : $docs['cdn_path'];
            }
        }

        foreach($studentsModelArray as $studentModel){
            if(empty($returnStudentDocumentModels[$studentModel->id][self::PHOTO]) && in_array(self::PHOTO,$options['type'])) {
                $dir = ($studentModel->course_code == Course::SECONDARY) ? \Yii::$app->params['existing_learner.s3.sec_photo'].'/' : \Yii::$app->params['existing_learner.s3.sr_sec_photo'].'/';
                $privatePhotoUrl = \Yii::$app->params['existing_learner.s3.uri'] . $dir.trim(strtolower($studentModel->enrollment_no)).'.jpg';
                $photoUrl = Yii::$app->amazons3->getPrivateMediaUrl($privatePhotoUrl, true);
    
                $header_response = get_headers($photoUrl, 1); 
                if ( $getDefaultPhoto && strpos( $header_response[0], "200" ) != true ){
                    $returnStudentDocumentModels[$studentModel->id][self::PHOTO] = null;
                }

                $returnStudentDocumentModels[$studentModel->id][self::PHOTO] = !empty($options['returnPrivateUrl']) ? $privatePhotoUrl : $photoUrl;
            }
            
            if(empty($returnStudentDocumentModels[$studentModel->id][self::SIGNATURE]) && in_array(self::SIGNATURE,$options['type'])) {            
                $returnStudentDocumentModels[$studentModel->id][self::SIGNATURE] = null;
            }
        }
        
        return $returnStudentDocumentModels;
    }
    
    public static function getDocumentStatus($studentId)
    {
        //Yii::$app->cache->executeCommand('FLUSHALL');
        $data = \common\models\StudentDocument::getDocuments($studentId);
        $dataStatus = \yii\helpers\ArrayHelper::map($data, 'type', 'is_approved');
        $list = [];
        $types = self::getType();
        
        foreach ($types as $key => $value) {
            if(array_key_exists($key, $dataStatus)){
                $list[$key] = $dataStatus[$key];
            }else{
                $list[$key] = '0';
            }
        }
        return $list;
        
    }
    
    /**
     * 
     * @param type $studentId
     * @param type $options
     * @return string
     */
    public static function getStudentPhotoForPublicExamAttendance($options = [])
    {
        $enrollmentNo = (isset($options['enrollmentNo'])) ? $options['enrollmentNo'] : '';
        if(empty($enrollmentNo)){
           return \Yii::$app->params['student.default.photo'];
        }
        
        $studentPhoto = '';
        $studentModel = \common\models\Student::findByEnrollment($enrollmentNo);
        
        if ($studentModel !== NULL) {
            $params = [
                'selectCols' => ['media.cdn_path'],
                'type' => \common\models\StudentDocument::PHOTO,
                'joinMedia' => 'innerJoin',
            ];
            $documentModel = \common\models\StudentDocument::findByStudentId($studentModel['id'], $params);
            if($documentModel !== NULL) {
                $studentPhoto =  $documentModel['cdn_path'];
            }
        }
        
        if(!$studentPhoto) {
            if($options['courseCode'] == Course::SECONDARY) {
               $studentPhoto = Yii::$app->params['existing_learner.s3.uri']. Yii::$app->params['existing_learner.s3.sec_photo'].'/'.strtolower($enrollmentNo).'.jpg'; 
            }
            else {
               $studentPhoto = Yii::$app->params['existing_learner.s3.uri']. Yii::$app->params['existing_learner.s3.sr_sec_photo'].'/'.strtolower($enrollmentNo).'.jpg'; 
            }
        }
        
        $header_response = get_headers($studentPhoto, 1); 

        if ( strpos( $header_response[0], "200" ) != true ){
            $studentPhoto = Yii::$app->params['staticHttpPath'].'/dist/images/avatar.png';
        }
       
        return $studentPhoto;
    }
    
    public static function getExistingStudentPhoto($enrollmentNo, $params = [], $getDefaultPhoto = true)
    {
        $existingStudentModel = \common\models\ExistingStudent::findByEnrollmentNo($enrollmentNo);
        $dir = ($existingStudentModel['COURSE'] == \common\models\ExistingStudent::SECONDARY) ? \Yii::$app->params['existing_learner.s3.sec_photo'].'/' : \Yii::$app->params['existing_learner.s3.sr_sec_photo'].'/';
        $photoUrl =  \Yii::$app->params['existing_learner.s3.uri'] . $dir.trim(strtolower($enrollmentNo)).'.jpg';
        
        Yii::$app->amazons3->bucket = Yii::$app->params['existing_learner.bucket'];
        $photoUrl = Yii::$app->amazons3->getPrivateMediaUrl($photoUrl, true);
        
        $header_response = get_headers($photoUrl, 1);
        
        if ( $getDefaultPhoto && strpos( $header_response[0], "200" ) != true ){
            return \Yii::$app->params['student.default.photo'];
        }

        return $photoUrl;
    }
}
