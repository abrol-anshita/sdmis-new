<?php

namespace common\models;

use Yii;
use common\models\base\StudentResultCorrectionDocument as BaseStudentResultCorrectionDocument;

/**
 * Description of StudentResultCorrectionDocument
 *
 * @author Gaurvi Jain
 */
class StudentResultCorrectionDocument extends BaseStudentResultCorrectionDocument
{
    const IS_APPROVED_NO = 0;
    const IS_APPROVED_YES = 1;
    const IS_REJECTED_YES = 2;
    const IS_RE_UPLOADED = 3;
    const SUPPORTING_DOCUMENT = 1;
    const SUPPORTING_DOCUMENT2 = 2;
    const SUPPORTING_DOCUMENT3 = 3;
    const SUPPORTING_DOCUMENT4 = 4;
    
     const CATEGORY_VERIFY = 1;
    const CATEGORY_FINAL_COMMENTS = 2;

    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['modified_date'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['modified_date'],
                ],
            ],
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['student_result_correction_id','media_id','is_approved','type','category']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'student_result_correction_id' => 'cleanEncodeUTF8',
                        'media_id' => 'cleanEncodeUTF8',
                        'is_approved' => 'cleanEncodeUTF8',
                        'type' => 'cleanEncodeUTF8',
                        'category' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'student_result_correction_id' => 'cleanEncodeUTF8',
                        'media_id' => 'cleanEncodeUTF8',
                        'is_approved' => 'cleanEncodeUTF8',
                        'type' => 'cleanEncodeUTF8',
                        'category' => 'cleanEncodeUTF8',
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

        if (isset($params['studentResultCorrectionId'])) {
            $modelAQ->andWhere($tableName . '.student_result_correction_id =:studentResultCorrectionId', [':studentResultCorrectionId' => $params['studentResultCorrectionId']]);
        }
        
        if (isset($params['mediaId'])) {
            $modelAQ->andWhere($tableName . '.media_id =:mediaId', [':mediaId' => $params['mediaId']]);
        }
        
        if (isset($params['category'])) {
            $modelAQ->andWhere($tableName . '.category =:category', [':category' => $params['category']]);
        }
        
        if (isset($params['isPendingOrRejected'])) {
            $modelAQ->andWhere(['IN', $tableName.'.is_approved', [self::IS_APPROVED_NO, self::IS_REJECTED_YES]]);
        }
        
        if (isset($params['rejectedOnly'])) {
            $modelAQ->andWhere($tableName . '.is_approved =:rejectedOnly', [':rejectedOnly' => self::IS_REJECTED_YES]);
        }
        
        if (isset($params['pendingOnly'])) {
            $modelAQ->andWhere($tableName.'.is_approved = :pendingOnly', [':pendingOnly' => self::IS_APPROVED_NO]);
        }
        
        if (isset($params['pending'])) {
            $modelAQ->andWhere(['IN', $tableName.'.is_approved', [self::IS_APPROVED_NO, ]]);
            $modelAQ->andWhere($tableName.'.is_approved != :noRejected ', ['noRejected' => self::IS_REJECTED_YES]);
        }
        
        if (isset($params['joinMedia'])) {
            $modelAQ->innerJoin('media', 'media.id = student_result_correction_document.media_id');
        }
        else if(isset($params['leftJoinMedia'])) {
            $modelAQ->leftJoin('media', 'media.id = student_result_correction_document.media_id');
        }

        if (isset($params['modifiedBy'])) {
            $modelAQ->andWhere($tableName . '.modified_by =:modifiedBy', [':modifiedBy' => $params['modifiedBy']]);
        }
        
        if (isset($params['modifiedDate'])) {
            $modelAQ->andWhere($tableName . '.modified_date =:modifiedDate', [':modifiedDate' => $params['modifiedDate']]);
        }
        
        $rawSql = $modelAQ->createCommand()->getRawSql();
        if($rawSql == 'SELECT `student_result_correction_document`.* FROM `student_result_correction_document`'){
            throw new \components\exceptions\AppException('Student Document Model parameter empty case.');
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findByStudentResultCorrectionId($studentresultcorrectionId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentResultCorrectionId' => $studentresultcorrectionId], $params));
    }
    
    public static function saveDocument($studentResultCorrectionId, $mediaId, $type)
    {
        $model = self::findByStudentresultcorrectionId($studentResultCorrectionId, [
            'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
        ]);
        if(empty($model)){
            $model = new \common\models\StudentResultCorrectionDocument();
            $model->student_result_correction_id = $studentResultCorrectionId;
            $model->is_approved = self::IS_APPROVED_YES;
            $model->media_id = $mediaId;
            $model->type = $type;
        if($model->save()){
            return true;
        }
        return false;
    }
    }
    
    public static function getDocuments($studentResultCorrectionId, $params = [])
    {
        $queryParams = [
            'selectCols' => 'student_result_correction_document.*, media.cdn_path, media.id AS mediaId, media.created_on,  media.modified_on',
            'leftJoinMedia' => TRUE,
            'studentResultCorrectionId' => $studentResultCorrectionId,
            'resultCount' => caching\ModelCache::RETURN_ALL
        ];  

        return self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
    }
 
    public static function getDocumentCount($studentresultcorrectionId)
    {
        $count = self::findByStudentResultCorrectionId($studentresultcorrectionId, [
            'countOnly' => 1
        ]);
        if(!empty($count) && $count > 0){
            return $count;
        }
        return 0;
    }
    
    public static function getDocumentStatus($studentResultCorrectionId)
    {
        //Yii::$app->cache->executeCommand('FLUSHALL');
        $data = \common\models\StudentResultCorrectionDocument::getDocuments($studentResultCorrectionId);
        $dataStatus = \yii\helpers\ArrayHelper::map($data, 'type', 'is_approved');
        
        return $dataStatus;   
    }
    
    public static function getDocumentComment($studentResultCorrectionId = NULL)
    {
        $data = [];
        if(empty($studentResultCorrectionId)){
           return $data;
        }

        $studentResultCorrectionModel = self::findByStudentResultCorrectionId($studentResultCorrectionId, [
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
            'rejectedOnly' => true
        ]);
        
        if(empty($studentResultCorrectionModel)){
           return $data;
        }

        foreach($studentResultCorrectionModel as $value){
            $comments = \common\models\LogStudentResultCorrection::getDocumentComments($studentResultCorrectionId, [
                'studentResultCorrectionDocumentId' => $value['id']
            ]);
            if(array_key_exists($value['id'], $comments)){
                $data[$value['type']] = $comments[$value['id']];
            }else{
                $data[$value['type']] = '';
            }
        }
        
        return $data;
    }
}
