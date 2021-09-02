<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace backend\models;

/**
 * Description of CalenderForm
 *
 * @author Pawan Kumar
 */
class PracticalCalenderForm extends \yii\base\Model
{

    public $exam_center_code;
    public $start_month;
    public $end_month;
    public $days;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['start_month', 'end_month', 'exam_center_code'], 'required'],
            [['start_month', 'end_month'], 'string'],
            [['days'], 'safe']
        ];
    }

    public function beforeValidate()
    {
        if ($this->start_month > $this->end_month) {
            $this->addError('start_month', 'Start month should be smaller or equal from end month.');
            return false;
        }
        return parent::beforeValidate();
    }

    public function save()
    {
        $transaction = \Yii::$app->db->beginTransaction();
        try {

            $model = \common\models\ExamCentrePractical::findByCode($this->exam_center_code, ['resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT]);
            if ($model === NULL) {
                throw new \components\exceptions\AppException("Sorry, You trying to access exam center doesn't exist or deleted.");
            }

            $monthList = \components\Helper::getMonths($this->start_month, $this->end_month, FALSE);

            $dateRange = [];
            if (!empty($this->days)) {
                foreach ($this->days as $day) {
                    foreach ($monthList as $month) {
                        $this->getDay($day, $month, $dateRange);
                    }
                }
            }

            // echo "<pre>"; print_r($dateRange); die;

            if (!empty($dateRange)) {
                foreach ($dateRange as $date) {
                    $params = [
                        'date' => $date
                    ];
                    $examCalModel = \common\models\ExamCentrePracticalCalendar::findByExamCenterCode($this->exam_center_code, $params);
                    if($examCalModel == NULL) {
                        $examCalModel = new \common\models\ExamCentrePracticalCalendar;
                        $examCalModel->isNewRecord = TRUE;
                        $examCalModel->exam_centre_code = $this->exam_center_code;
                        $examCalModel->date = $date;
                        $examCalModel->subject_code = 121;
                        $examCalModel->seats_available = 20;
                        // echo "<pre>"; print_r($examCalModel); die;
                        $examCalModel->save();
                    }
                }
            }

            $transaction->commit();
            return TRUE;
        }
        catch (\Exception $ex) {
            $transaction->rollBack();
            throw $ex;
        }
    }

    public function getDay($day, $month, &$list)
    {
        $date = new \DateTime($month);
        $date->modify('first ' . ucfirst($day) . ' of this month');
        $thisMonth = $date->format('m');
        while ($date->format('m') === $thisMonth) {
            array_push($list, $date->format('Y-m-d'));
            $date->modify('next ' . ucfirst($day));
        }
    }

}
