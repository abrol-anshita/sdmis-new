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


    public static function getDynamicReportData($reportCat, $reportSubCat, $reportId)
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
        
        if (!empty($reportCat)) {
            $query->andWhere('dynamic_reports.repcat =:reportCat', [':reportCat' => $reportCat]);
        }
        if (!empty($reportSubCat)) {
            $query->andWhere('dynamic_reports.repsubcat =:reportSubCat', [':reportSubCat' => $reportSubCat]);
        }
        if (!empty($reportId)) {
            $query->andWhere('dynamic_reports.repid =:reportId', [':reportId' => $reportId]);
        }
        $data = $query->one();
        if(!empty($data['generatedQuery'])){
            $generatedData = Yii::$app->db->createCommand($data['generatedQuery'])->queryAll();
        }
        return $generatedData;
        
    }
    
}
