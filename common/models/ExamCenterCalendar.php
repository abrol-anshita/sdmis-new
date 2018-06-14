<?php

namespace common\models;

use Yii;
use common\models\base\ExamCenterCalendar as BaseExamCenterCalendar;

/**
 * Description of ExamCenterCalendar
 *
 * @author Pawan Kumar
 */
class ExamCenterCalendar extends BaseExamCenterCalendar
{

    public static function primaryKey()
    {
        return  ['exam_center_id', 'date'];
    }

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
                ],
            ]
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

        if (isset($params['examCenterId'])) {
            $modelAQ->andWhere($tableName . '.exam_center_id =:examCenterId', [':examCenterId' => $params['examCenterId']]);
        }

        if (isset($params['date'])) {
            $modelAQ->andWhere($tableName . '.date =:date', [':date' => $params['date']]);
        }

        return (new caching\ModelCache)->getOrSetByParams($modelAQ, $params);
    }
    
    public static function findByExamCenterId($examCenterId, $params =[])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['examCenterId' => $examCenterId], $params));
    }
    
    public static function getExamDates($id, $params = [])
    {
        $data = self::findByExamCenterId($id, $params);
        $list = [];
        if(!empty($data)){
            foreach ($data as $key => $value) {
                $list[] = $value['date'];
            }
        }
        return $list;
    }

}
