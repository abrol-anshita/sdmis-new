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

    public $public_exam_center_code;
    public $code;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['public_exam_center_code','code'], 'integer'],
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
        $query = \common\models\PublicExamAttendance::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ],
            'sort'=> ['defaultOrder' => ['enrollment_no'=>SORT_ASC]]
        ]);

        $this->load($params);
        
        if (!$this->validate()) {
            return $dataProvider;
        }
        
        $query->andFilterWhere([
            'public_exam_center_code' => $this->public_exam_center_code,
            'public_sub_exam_center_code' => $this->code,
            'exam_date' => date('Y-m-d')
        ]);
        
       // echo $query->createCommand()->rawSql; die;
        return $dataProvider;
    }

}
