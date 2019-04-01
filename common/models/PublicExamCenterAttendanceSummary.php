<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace common\models;

use Yii;
use common\models\base\PublicExamCenterAttendanceSummary as BasePublicExamCenterAttendanceSummary;

/**
 * Description of PublicExamCenterAttendanceSummary
 *
 * @author Pawan Kumar
 */
class PublicExamCenterAttendanceSummary extends BasePublicExamCenterAttendanceSummary
{
    const ATTENDANCE_STATUS_FREEZED_YES = 1;
    const ATTENDANCE_STATUS_FREEZED_NO = 0;

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_on'],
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
            $modelAQ->select($tableName . '.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName . '.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName . '.guid =:guid', [':guid' => $params['guid']]);
        }

        if (isset($params['publicExamCenterId'])) {
            $modelAQ->andWhere($tableName . '.public_exam_center_id =:publicExamCenterId', [':publicExamCenterId' => $params['publicExamCenterId']]);
        }
        
        if (isset($params['publicSubExamCenterId'])) {
            $modelAQ->andWhere($tableName . '.public_sub_exam_center_id =:publicSubExamCenterId', [':publicSubExamCenterId' => $params['publicSubExamCenterId']]);
        }
        
        if (isset($params['publicExamDatesheetId'])) {
            $modelAQ->andWhere($tableName . '.public_exam_datesheet_id =:publicExamDatesheetId', [':publicExamDatesheetId' => $params['publicExamDatesheetId']]);
        }
        
        if (isset($params['joinPublicExamDatesheet'])) {
            $modelAQ->{$params['joinPublicExamDatesheet']}('public_exam_datesheet', 'public_exam_datesheet.id = ' . $tableName . '.public_exam_datesheet_id');

            if (isset($params['date'])) {
                $modelAQ->andWhere('public_exam_datesheet.theory_exam_date =:date', [':date' => $params['date']]);
            }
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

    public static function findByPublicExamCenterId($publicExamCenterId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['publicExamCenterId' => $publicExamCenterId], $params));
    }
    
    public static function findByPublicSubExamCenterId($publicSubExamCenterId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['publicSubExamCenterId' => $publicSubExamCenterId], $params));
    }
    
    public static function checkTodayExam($publicExamCenterId, $params = [])
    {
        $today = date('Y-m-d');
        $queryParams = [
            'joinPublicExamDatesheet' => 'innerJoin',
            'date' => $today
        ];
        
        return self::findByPublicExamCenterId($publicExamCenterId, \yii\helpers\ArrayHelper::merge($params, $queryParams));
    }
    
    public static function checkFreezedAttendance($publicExamCenterId, $params = [])
    {
        $today = date('Y-m-d');
        $queryParams = [
            'joinPublicExamDatesheet' => 'innerJoin',
            'date' => $today,
            'resultCount' => caching\ModelCache::RETURN_ALL
        ];
        $data = self::findByPublicExamCenterId($publicExamCenterId, \yii\helpers\ArrayHelper::merge($params, $queryParams));
        
        if(empty($data)){
            return false;
        }
        
        $flag = true;
        
        foreach ($data as $key => $value) {
            if($value['attendance_flag'] == self::ATTENDANCE_STATUS_FREEZED_NO){
                $flag = false;
            }
        }
        
        return $flag;
    }
    
    public static function getExamCenterDatesheet($params)
    {
        $list = [];
        $queryParam = [
            'publicExamCenterId' => $params['publicExamCenterId'],
            'selectCols' => ['public_exam_center_attendance_summary.*', 'public_exam_datesheet.theory_exam_date as date'],
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
            'joinPublicExamDatesheet' => 'innerJoin'
        ];
        if(!empty($params['publicSubExamCenterId'])){
            $queryParam['publicSubExamCenterId'] = $params['publicSubExamCenterId'];
        }
        
        $data = self::findByParams($queryParam);
        
        if(empty($data)){
            return $list;
        }
        
        foreach ($data as $key => $value) {
            $list[ $value['date']] =  1;
        }
        return $list;
    }

}
