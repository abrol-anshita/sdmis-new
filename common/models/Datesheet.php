<?php

namespace common\models;

use Yii;
use common\models\base\Datesheet as BaseDatesheet;

/**
 * Description of Datesheet
 *
 * @author Nitish Mallick
 */
class Datesheet extends BaseDatesheet
{
    public static function primaryKey()
    {
        return ['parent_cent_no', 'sub_cent_no', 'subject'];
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

        if (isset($params['parentCenterNo'])) {
            $modelAQ->andWhere($tableName.'.parent_cent_no =:parentCenterNo', [':parentCenterNo' => $params['parentCenterNo']]);
        }
        
        if (isset($params['subCenterNo'])) {
            $modelAQ->andWhere($tableName.'.sub_cent_no =:subCenterNo', [':subCenterNo' => $params['subCenterNo']]);
        }
        
        if (isset($params['subjectCode'])) {
            $modelAQ->andWhere($tableName.'.subject =:subjectCode', [':subjectCode' => $params['subjectCode']]);
        }
        
        if (isset($params['examDate'])) {
            $modelAQ->andWhere($tableName.'.date =:examDate', [':examDate' => $params['examDate']]);
        }
        
        if (isset($params['examDate'])) {
            $modelAQ->andWhere($tableName.'.date =:examDate', [':examDate' => $params['examDate']]);
        }
        
        if(isset($params['joinWithSubject']) && in_array($params['joinWithSubject'], ['innerJoin', 'leftJoin', 'rightJoin'])) {
            $modelAQ->{$params['joinWithSubject']}('subject', 'subject.code = datesheet.subject');
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }
    
    public static function findByParentCenterNo($parentCenterNo, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['parentCenterNo' => $parentCenterNo], $params));
    }
    
    public static function findBySubCenterNo($subCenterNo, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['subCenterNo' => $subCenterNo], $params));
    }
    
    public static function findBySubjectCode($subjectCode, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['subjectCode' => $subjectCode], $params));
    }
    
    public static function findByExamDate($examDate, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['examDate' => $examDate], $params));
    }
    
    public static function getExamCenterDatesheet($params)
    {
        $list = [];
        $queryParam = [
            'parentCenterNo' => $params['parentCenterNo'],
            'selectCols' => ['datesheet.*', 'subject.name as subjectName'],
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
            'joinWithSubject' => 'innerJoin',
            
        ];
        if(!empty($params['subCenterNo'])){
            $queryParam['subCenterNo'] = $params['subCenterNo'];
        }
        $data = self::findByParams($queryParam);
        
        if(empty($data)){
            return $list;
        }
        
        foreach ($data as $key => $value) {
            $list[ $value['date']] =  $value['subject'] ."-". $value['subjectName'];
        }
        return $list;
    }
}
