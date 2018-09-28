<?php

namespace common\models;

use Yii;
use common\models\base\Eservice as BaseEservice;


/**
 * Description of Eservice
 *
 * @author Anshita
 */
class Eservice extends BaseEservice
{
    const ADMISSION = 1;
    const EXAMINATION = 2;
    const ADD_SUBJECT = 1;
    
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
            \components\behaviors\GuidBehavior::className()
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
            $modelAQ->select($tableName.'.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName.'.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName.'.guid =:guid', [':guid' => $params['guid']]);
        }
        if (isset($params['type'])) {
            $modelAQ->andWhere($tableName.'.type =:type', [':type' => $params['type']]);
        }
        
        if (isset($params['title'])) {
            $modelAQ->andWhere($tableName.'.title =:title', [':title' => $params['title']]);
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
    
    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public static function findByGuid($guid, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }
    
    public static function findByKeys($params = [])
    {
        return self::findByParams($params);
    }
    
    public static function getTypeList()
    {
        return [
            self::ADMISSION => 'Admission',
            self::EXAMINATION => 'Examination',
        ];
    }
    
    public static function getAllEservices($params = [])
    {
        $queryParams = [
            'selectCols' => [
                'title', 'eservice.id', 'eservice_detail.fee'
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
    
    public static function checkMaximumSubjectValidation($mainSubjectsCount, $tocSubjectsCount){
        $courseCode =  Yii::$app->student->identity->course_code;
        if(Yii::$app->student->identity->part_admission == ListType::PART_ADMISSION_NO){
           $courseMaxSubjects = Course::getCourseMaximumSubjects($courseCode);
        }else{
           $courseMaxSubjects = Course::getCoursePartAdmissionMaxSubjects($courseCode); 
        }
        if($mainSubjectsCount + $tocSubjectsCount > $courseMaxSubjects){
            return false;
        }
        return true;
    }
    
     public static function calculateEserviceFees($eserviceId, $noOfUnits){
        $feeDetails = EserviceDetail::findByEserviceId($eserviceId);
        $totalFees = $noOfUnits * $feeDetails['fee'];
        $eserviceFeeDetails['totalFee'] = $totalFees;
        $eserviceFeeDetails['unitRate'] = $feeDetails['fee'];
        $eserviceFeeDetails['noOfUnits'] = $noOfUnits;
        return $eserviceFeeDetails;
    }
    
}
