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
            ],
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['exam_center_code', 'date', 'seats_available', 'seats_consume']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'exam_center_code' => 'cleanEncodeUTF8',
                        'date' => 'cleanEncodeUTF8',
                        'seats_available' => 'cleanEncodeUTF8',
                        'seats_consume' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'exam_center_code' => 'cleanEncodeUTF8',
                        'date' => 'cleanEncodeUTF8',
                        'seats_available' => 'cleanEncodeUTF8',
                        'seats_consume' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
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
            $modelAQ->andWhere($tableName . '.date =:date', [':date' => date('Y-m-d',strtotime($params['date']) )]);
        }

        if (isset($params['notInDate'])) {
            $modelAQ->andWhere(['NOT IN', 'exam_center_calendar.date', $params['notInDate']]);
        }
        
        if (isset($params['inMonthYearDates'])) {
            $modelAQ->andWhere(['IN', new \yii\db\Expression('DATE_FORMAT(`date`,"%m-%Y")'), $params['inMonthYearDates']]);
        }
        
       
        if (isset($params['monthlyDate'])) {
            $modelAQ->andWhere(new \yii\db\Expression('MONTH('.$tableName.'.date)').'='.new \yii\db\Expression('MONTH("'.$params['date'].'")'));
        }

        if(isset($params['joinExamCenterCalendarDetail']) && in_array($params['joinExamCenterCalendarDetail'],['innerJoin','leftJoin','rightJoin'])){
            $modelAQ->{$params['joinExamCenterCalendarDetail']}('exam_center_calendar_detail', 'exam_center_calendar_detail.exam_center_calendar_id = exam_center_calendar.id');

            if (!empty($params['examCenterCalendarDetailSubjectCode'])) {
                if(is_array($params['examCenterCalendarDetailSubjectCode'])){
                    $modelAQ->andWhere(['IN', 'exam_center_calendar_detail.subject_code', $params['examCenterCalendarDetailSubjectCode']]);
                } else {
                    $modelAQ->andWhere('exam_center_calendar_detail.subject_code =:examCenterCalendarDetailSubjectCode', [':examCenterCalendarDetailSubjectCode' => $params['examCenterCalendarDetailSubjectCode']]);
                }
            }
            if (!empty($params['notInExamCenterCalendarDetailSubjectCode'])) {
                $modelAQ->andWhere(['NOT IN', 'exam_center_calendar_detail.subject_code', $params['notInExamCenterCalendarDetailSubjectCode']]);
            }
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

    public static function getExamDates($code, $params = []) 
    {
        $queryParams = [
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
        ];
        $queryParams = \yii\helpers\ArrayHelper::merge($queryParams,$params);
        $data = self::findByExamCenterCode($code, $queryParams);
        $list = [];
        if(empty($data)){
            return $list;
        }
        if (!empty($data)) {
            foreach ($data as $key => $value) {
                $list[ $value['date']] =  $value['seats_available'] - $value['seats_consume'];
            }
        }
        return $list;
    }

    public static function getAllMappedDates($centerId, $params = [])
    {
        $mappedToSubjectCheck = [
            'selectCols' => [
                'exam_center_calendar.date'
            ],
            'joinExamCenterCalendarDetail' => 'innerJoin',
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
        ];
        $mappedToSubjectCheck = \yii\helpers\ArrayHelper::merge($mappedToSubjectCheck,$params);
        $mappedDates = \common\models\ExamCenterCalendar::findByExamCenterCode($centerId, $mappedToSubjectCheck);
        return !empty($mappedDates) ? \yii\helpers\ArrayHelper::getColumn($mappedDates,'date', false) : [];
    }

    /**
     * returns an array of date & subject mapped in two arrays in keys 'byDate', 'bySubject' 
     * @return array ['byDate' => array ,'bySubject' => array ]
     */
    public static function getDateSubjectsMappedList($centerId)
    {
        $params = [
            'selectCols' => [
                'exam_center_calendar.date',
                new \yii\db\Expression('GROUP_CONCAT(exam_center_calendar_detail.subject_code) as subjectCodes'),
            ],
            'joinExamCenterCalendarDetail' => 'innerJoin',
            'groupBy' => ['exam_center_calendar.date'],
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
        ];
        
        $list = [
            'byDate' => [],
            'bySubject' => []
        ];
        $data = \common\models\ExamCenterCalendar::findByExamCenterCode($centerId, $params);
        if(!empty($data)){
            $data = \yii\helpers\ArrayHelper::map($data,'date', 'subjectCodes');
            foreach($data as $date => $subjects){
                $subjects = explode(',',$subjects);
                $list['byDate'][$date] = $subjects;
                foreach($subjects as $code){
                    $list['bySubject'][$code][] = $date;
                }
            }
        }
        return $list;
    }

}
