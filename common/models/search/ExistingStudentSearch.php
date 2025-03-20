<?php

namespace common\models\search;


use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\ExistingStudent;
/**
 * Description of ExistingStudentSearch
 *
 * @author Pawan Kumar
 */
class ExistingStudentSearch extends ExistingStudent
{

   public $name;
   public $mname;
   public $fname;
    public $enrollment;
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['name', 'mname', 'fname'], 'string'],
            [['enrollment'], 'integer'],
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
        $query = ExistingStudent::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit'] ?? 20,
            ]
        ]);

        if (!$this->load($params) || !$this->validate()) {
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere(['ENROL_N' => $this->enrollment])
              ->andFilterWhere(['like', 'NAME', $this->name])
              ->andFilterWhere(['like', 'FNAME', $this->fname])
              ->andFilterWhere(['like', 'MNAME', $this->mname]);

        return $dataProvider;
    }

}
