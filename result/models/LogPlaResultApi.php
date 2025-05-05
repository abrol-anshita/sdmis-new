<?php

namespace result\models;
use \common\models\base\LogPlaResultApi as BaseLogPlaResultApi;

class LogPlaResultApi extends BaseLogPlaResultApi
{
    const STATUS_PENDING = 0;
    const STATUS_VERIFIED = 1;
    const STATUS_REJECTED = 2;
    const REJECT_DISCREPENCY_TOTAL_MARKS = 1;
    const REJECT_DISCREPENCY_LEARNER_ID_MISMATCH = 2;
    const REJECT_DISCREPENCY_EXAM_DATE_NOT_MATCH = 3;
    const REJECT_DISCREPENCY_OTHER = 4;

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
        
        if (isset($params['nicResultId'])) {
            $modelAQ->andWhere($tableName.'.nic_result_id =:nicResultId', [':nicResultId' => $params['nicResultId']]);
        }

        if (isset($params['learnerId'])) {
            $modelAQ->andWhere($tableName.'.learner_id =:learnerId', [':learnerId' => $params['learnerId']]);
        }

        if (isset($params['mobileNo'])) {
            $modelAQ->andWhere($tableName.'.mobile =:mobileNo', [':mobileNo' => $params['mobileNo']]);
        }

        // echo $modelAQ->createCommand()->getRawSql();die;

        return (new \common\models\caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }
    
    public static function findByMasterName($masterName, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['masterName' => $masterName], $params));
    }

    public static function findByNicResultId($nicResultId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['nicResultId' => $nicResultId], $params));
    }

    public static function findByLearnerId($learnerId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['learnerId' => $learnerId], $params));
    }

    public static function findByMobileNo($mobileNo, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['mobileNo' => $mobileNo], $params));
    }

    public static function getLogResultPlaStatusArr() 
    {
        return [
            self::STATUS_PENDING => 'Pending',
            self::STATUS_VERIFIED => 'Verified',
            self::STATUS_REJECTED => 'Rejected'
        ];
    }
    
    public static function getLogResultPlaStatusTitle($status = false) 
    {
        $statusArr = self::getLogResultPlaStatusArr();
        if (isset($statusArr[$status])) {
            return $statusArr[$status];
        }
        return '';
    }

    public static function getLogResultPlaRejectReasonArr() 
    {
        return [
            self::REJECT_DISCREPENCY_TOTAL_MARKS => 'The total marks are incorrect.',
            self::REJECT_DISCREPENCY_LEARNER_ID_MISMATCH => 'The learner ID is mismatched.',
            self::REJECT_DISCREPENCY_EXAM_DATE_NOT_MATCH => 'Exam date does not match the record.',
            self::REJECT_DISCREPENCY_OTHER => 'Any other reason'
        ];
    }

    public static function getLogResultPlaRejectReason($reason = false) 
    {
        $reasonArr = self::getLogResultPlaRejectReasonArr();
        if (isset($reasonArr[$reason])) {
            return $reasonArr[$reason];
        }
        return '';
    }
}
