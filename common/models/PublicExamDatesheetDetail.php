<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace common\models;

use Yii;
use common\models\base\PublicExamDatesheetDetail as BasePublicExamDatesheetDetail;

/**
 * Description of PublicExamDatesheetDetail
 *
 * @author Pawan Kumar
 */
class PublicExamDatesheetDetail extends BasePublicExamDatesheetDetail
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

        if (isset($params['publicExamCenterCode'])) {
            $modelAQ->andWhere($tableName . '.public_exam_center_code =:publicExamCenterCode', [':publicExamCenterCode' => $params['publicExamCenterCode']]);
        }
        
        if (isset($params['publicSubExamCenterCode'])) {
            $modelAQ->andWhere($tableName . '.public_sub_exam_center_code =:publicSubExamCenterCode', [':publicSubExamCenterCode' => $params['publicSubExamCenterCode']]);
        }
        
        if (isset($params['publicExamDatesheetId'])) {
            $modelAQ->andWhere($tableName . '.public_exam_datesheet_id =:publicExamDatesheetId', [':publicExamDatesheetId' => $params['publicExamDatesheetId']]);
        }
        
        if (isset($params['joinPublicExamDatesheet'])) {
            $modelAQ->{$params['joinPublicExamDatesheet']}('public_exam_datesheet', 'public_exam_datesheet.id = ' . $tableName . '.public_exam_datesheet_id');

            if (isset($params['date'])) {
                $modelAQ->andWhere('public_exam_datesheet.date1 =:date', [':date' => $params['date']]);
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

    public static function findByPublicExamCenterCode($publicExamCenterCode, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['publicExamCenterCode' => $publicExamCenterCode], $params));
    }
    
    public static function findByPublicSubExamCenterCode($publicSubExamCenterCode, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['publicSubExamCenterCode' => $publicSubExamCenterCode], $params));
    }
    
    public static function checkTodayExam($publicExamCenterCode, $params = [])
    {
        $today = date('Y-m-d');
        $queryParams = [
            'joinPublicExamDatesheet' => 'innerJoin',
            'date' => $today
        ];
        
        return self::findByPublicExamCenterCode($publicExamCenterCode, \yii\helpers\ArrayHelper::merge($params, $queryParams));
    }
    
    public static function checkFreezedAttendance($publicExamCenterCode, $params = [])
    {
        $today = date('Y-m-d');
        $queryParams = [
            'joinPublicExamDatesheet' => 'innerJoin',
            'date' => $today,
            'resultCount' => caching\ModelCache::RETURN_ALL
        ];
        $data = self::findByPublicExamCenterCode($publicExamCenterCode, \yii\helpers\ArrayHelper::merge($params, $queryParams));
        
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
            'publicExamCenterCode' => $params['publicExamCenterCode'],
            'selectCols' => ['public_exam_datesheet_detail.*', 'public_exam_datesheet.date1 as date'],
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
            'joinPublicExamDatesheet' => 'innerJoin'
        ];
        if(!empty($params['publicSubExamCenterCode'])){
            $queryParam['publicSubExamCenterCode'] = $params['publicSubExamCenterCode'];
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
