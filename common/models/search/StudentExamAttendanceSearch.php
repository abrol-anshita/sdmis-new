<?php

namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
/**
 * Description of StudentExamAttendanceSearch
 *
 * @author Pawan Kumar
 */
class StudentExamAttendanceSearch extends \common\models\StudentExamAttendance
{

    public $exam_center_code;
    public $parent_exam_center;
    public $code;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['exam_center_code', 'parent_exam_center'], 'integer'],
            [['exam_center_code','code'], 'integer'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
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
        $query = \common\models\StudentExamAttendance::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ],
            'sort'=> ['defaultOrder' => ['enrollment_no'=>SORT_ASC]]
        ]);

        $this->load($params);

        $query->andFilterWhere([
            'exam_center_code' => $this->exam_center_code,
            'parent_exam_center' => $this->parent_exam_center,
            //'code' => $this->code,
            'exam_date' => date('Y-m-d'),
        ]);

        return $dataProvider;
    }

}
