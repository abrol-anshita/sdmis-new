<?php

namespace common\models;

use Yii;
use common\models\base\ExamCenterCalendar as BaseExamCenterCalendar;

/**
 * Description of ExamCenterCalendar
 *
 * @author Pawan Kumar
 */
class ExamCenterCalendar extends BaseExamCenterCalendar {

    public static function primaryKey() {
        return ['exam_center_code', 'date'];
    }

    /**
     * @inheritdoc
     */
    public function behaviors() {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_on'],
                ],
            ]
        ];
    }

    private static function findByParams($params = []) {
        $modelAQ = self::find();
        $tableName = self::tableName();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        } else {
            $modelAQ->select($tableName . '.*');
        }

        if (isset($params['examCenterCode'])) {
            $modelAQ->andWhere($tableName . '.exam_center_code =:examCenterCode', [':examCenterCode' => $params['examCenterCode']]);
        }

        if (isset($params['date'])) {
            $modelAQ->andWhere($tableName . '.date =:date', [':date' => $params['date']]);
        }
        
        if (isset($params['inMonthYearDates'])) {
            $modelAQ->andWhere(['IN', new \yii\db\Expression('DATE_FORMAT(`date`,"%m-%Y")'), $params['inMonthYearDates']]);
        }
        
       
        if (isset($params['monthlyDate'])) {
            $modelAQ->andWhere(new \yii\db\Expression('MONTH('.$tableName.'.date)').'='.new \yii\db\Expression('MONTH("'.$params['date'].'")'));
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findByExamCenterCode($examCenterCode, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['examCenterCode' => $examCenterCode], $params));
    }

    public static function findByExamDate($date, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['date' => $date], $params));
    }
    
    public static function groupByMonthlyExamCalendar($dates, $params =[])
    {
        $params = [
            'inMonthYearDates' => $dates,
            'groupBy' => 'date',
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
        ];
        return self::findByParams($params);
    }

    public static function getExamDates($code, $params = []) {
        $data = Yii::$app->db->createCommand('SELECT `exam_center_calendar`.*, COALESCE(c, 0) AS centerCount
                FROM `exam_center_calendar`
                LEFT JOIN (SELECT exam_on_demand.proposed_date, exam_on_demand.exam_center_code, COUNT(*) c 
                FROM `exam_on_demand`
                GROUP BY exam_on_demand.proposed_date) `exam_on_demand`
                ON `exam_center_calendar`.exam_center_code = `exam_on_demand`.exam_center_code AND 
                exam_center_calendar.`date` = exam_on_demand.`proposed_date` AND
                exam_center_calendar.`exam_center_code` = ' .$code. '
                ORDER BY exam_center_calendar.`date`')
                ->queryAll();
        $list = [];
        if (!empty($data)) {
            foreach ($data as $key => $value) {
                $list[ $value['date']] =  $value['seats_available'] - $value['seats_consume'];
            }
        }
        return $list;
    }

}
