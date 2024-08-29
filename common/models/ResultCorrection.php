<?php

namespace common\models;

use Yii;
use common\models\base\ResultCorrection as BaseResultCorrection;
/**
 * Description of ResultCorrection
 *
 * @author Gaurvi Jain
 */
class ResultCorrection  extends BaseResultCorrection
{
    
    const APPLICATION_FEE = 50;
    const INTERNATIONAL_APPLICATION_FEE = 20;
    const IS_FORWARD_YES = 1;
    const IS_FORWARD_NO = 0;
    
    const ASSESSMENT_TYPE_THEORY = 1;
    const ASSESSMENT_TYPE_PRACTICAL = 2;
    const ASSESSMENT_TYPE_TMA = 3;
    const ASSESSMENT_TYPE_TOC = 4; 
    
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
                'attributes' => ['title', 'description','is_forward','assessment_type']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'title' => 'cleanEncodeUTF8',
                        'description' => 'cleanEncodeUTF8',
                        'is_forward' => 'cleanEncodeUTF8',
                        'assessment_type' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'title' => 'cleanEncodeUTF8',
                        'description' => 'cleanEncodeUTF8',
                        'is_forward' => 'cleanEncodeUTF8',
                        'assessment_type' => 'cleanEncodeUTF8',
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
            $modelAQ->andWhere($tableName . '.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName . '.guid =:guid', [':guid' => $params['guid']]);
        }
        
        if (isset($params['isForward'])) {
            $modelAQ->andWhere($tableName . '.is_forward =:isForward', [':isForward' => $params['isForward']]);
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
    
     public static function calculateResultCorrectionFees( $params = []) 
    {
        $totalFees = 0; 
        $admissionType = Student::ADMISSION_TYPE_DOMESTIC;
        if(!empty($params) && !empty($params['studentModel'])){
            $admissionType = $params['studentModel']->admission_type;
        }
        
        $applicationFee = self::APPLICATION_FEE;
        
        if($admissionType == Student::ADMISSION_TYPE_FOREIGN){
            $applicationFee = self::INTERNATIONAL_APPLICATION_FEE;
        }
      
        $feeDetails[FeeDetail::APPLICATION_FORM_FEE]['totalFee'] = $applicationFee;
        $feeDetails[FeeDetail::APPLICATION_FORM_FEE]['unitRate'] = $applicationFee;
        $feeDetails[FeeDetail::APPLICATION_FORM_FEE]['noOfUnits'] = 1;
        $totalFees = $totalFees + $applicationFee;
        
        $feeDetails['totalFees'] = $totalFees;
        return $feeDetails;
    }

}
