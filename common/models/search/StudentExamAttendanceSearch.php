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
    public $code;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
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
            'parent_exam_center' => $this->exam_center_code,
            'exam_center_code' => $this->code,
            'exam_date' => date('Y-m-d'),
        ]);
        
       // echo $query->createCommand()->rawSql; die;
        return $dataProvider;
    }

}
