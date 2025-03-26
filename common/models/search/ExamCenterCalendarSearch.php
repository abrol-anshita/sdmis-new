<?php

namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\ExamCenterCalendar;

/**
 * Description of ExamCenterCalendarSearch
 *
 * @author Amit Handa
 */
class ExamCenterCalendarSearch extends ExamCenterCalendar
{
    public $search;
    public $from_date;
    public $to_date;
    public $exam_center_code;
    public $seats_balance;

    /**
     * @inheritdoc
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    public function rules()
    {
        return [
            [['search', 'from_date', 'to_date'], 'string'],
            [['exam_center_code'], 'integer'],
        ];
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $query = ExamCenterCalendar::find();
        $query->select([
            'exam_center_calendar.*',
            'exam_center.name as examCenterName'
        ]);
        $query->innerJoin('exam_center','exam_center.code=exam_center_calendar.exam_center_code');

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ],
             'sort' => [
                'attributes' => [
                    'exam_center_code', 'date'
            ]]
        ]);

        $this->load($params);
        $query->andFilterWhere([
            'exam_center_code' => $this->exam_center_code
        ]);
        
        if(isset($this->from_date) && !empty($this->from_date)) {
            $query->andWhere('exam_center_calendar.date >= :fromDate', [':fromDate' => date('Y-m-d H:i:s', strtotime($this->from_date))]); 
        }

        if(isset($this->to_date) && !empty($this->to_date)) {
           $query->andWhere('exam_center_calendar.date <= :toDate', [':toDate' => date('Y-m-d 23:59:59', strtotime($this->to_date))]);
        }

        return $dataProvider;
    }

}
