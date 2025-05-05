<?php

namespace common\models;

use Yii;
use common\models\base\DynamicReports as BaseDynamicReports;

/**
 * Description of DynamicReports
 *
 * @author Jaspreet
 */
class DynamicReports extends BaseDynamicReports
{
    
    /**
     * @inheritdoc
     */
    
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

        if (isset($params['reportCategory'])) {
            $modelAQ->andWhere($tableName.'.repcat =:reportCategory', [':reportCategory' => $params['reportCategory']]);
        }

        if (isset($params['reportSubCategory'])) {
            $modelAQ->andWhere($tableName.'.repsubcat =:reportSubCategory', [':reportSubCategory' => $params['reportSubCategory']]);
        }
        
        if (isset($params['reportId'])) {
            $modelAQ->andWhere($tableName.'.repid =:reportId', [':reportId' => $params['reportId']]);
        }

        if (isset($params['reportTitle'])) {
            $modelAQ->andWhere($tableName.'.title =:reportTitle', [':reportTitle' => $params['reportTitle']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }
    
    public static function findByReportCategory($reportCategory, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['reportCategory' => $reportCategory], $params));
    }

    public static function findByReportId($reportId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['reportId' => $reportId], $params));
    }

    public static function findByReportTitle($reportTitle, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['reportTitle' => $reportTitle], $params));
    }


    public static function getDynamicReportData($reportTitle)
    {

        $cols = [
            new \yii\db\Expression("CONCAT_WS(' ',
            selectclause,
            fromclause,
            whereclause,
            groupclause,
            havingclause,
            orderclause
            ) AS `generatedQuery`")
        ];
        $query = (new \yii\db\Query())->select($cols)->from('dynamic_reports');
        
        // if (!empty($reportCat)) {
        //     $query->andWhere('dynamic_reports.repcat =:reportCat', [':reportCat' => $reportCat]);
        // }
        // if (!empty($reportSubCat)) {
        //     $query->andWhere('dynamic_reports.repsubcat =:reportSubCat', [':reportSubCat' => $reportSubCat]);
        // }
        // if (!empty($reportId)) {
        //     $query->andWhere('dynamic_reports.repid =:reportId', [':reportId' => $reportId]);
        // }
        if (!empty($reportTitle)) {
            $query->andWhere('dynamic_reports.title =:reportTitle', [':reportTitle' => $reportTitle]);
        }
        $data = $query->one();
        if(!empty($data['generatedQuery'])){
            $generatedData = Yii::$app->db->createCommand($data['generatedQuery'])->queryAll();
        }
        return $generatedData;
        
    }

    public static function getCategoryDropdown($params = [])
    {
        
        $data = self::findByParams([
            'selectCols' => [new \yii\db\Expression('DISTINCT repcat')],
            'resultCount' => caching\ModelCache::RETURN_ALL,
        ]);
        
        $category = [];
        foreach($data as $list) {
            $category[$list['repcat']] = $list['repcat'];
        }
        
        return $category;
    }

    public static function getSubCategoryDropdown($params = [])
    {
        
        $data = self::findByParams([
            'selectCols' => [new \yii\db\Expression('DISTINCT repsubcat')],
            'resultCount' => caching\ModelCache::RETURN_ALL,
        ]);
        
        $subCategory = [];
        foreach($data as $list) {
            $subCategory[$list['repsubcat']] = $list['repsubcat'];
        }
        
        return $subCategory;
    }

    public static function getReportIdDropdown($params = [])
    {
        
        $data = self::findByParams([
            'selectCols' => [new \yii\db\Expression('DISTINCT repid')],
            'resultCount' => caching\ModelCache::RETURN_ALL,
        ]);
        
        $id = [];
        foreach($data as $list) {
            $id[$list['repid']] = $list['repid'];
        }
        
        return $id;
    }

    public static function getReportTitleDropdown($params = [])
    {
        
        $data = self::findByParams([
            'selectCols' => [new \yii\db\Expression('DISTINCT title')],
            'resultCount' => caching\ModelCache::RETURN_ALL,
        ]);
        
        $repTitle = [];
        foreach($data as $list) {
            $repTitle[$list['title']] = $list['title'];
        }
        
        return $repTitle;
    }
    
}
