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
    public $enrollment;
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['enrollment', 'name'], 'string'],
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
                'pageSize' => Yii::$app->params['paginationLimit']
            ]
        ]);

        $this->load($params);

        // grid filtering conditions
        $query->andFilterWhere([
            'ENROL_N' => $this->enrollment
        ]);
        
        if(!empty($this->name)) {
            $query->andFilterWhere(['like', 'NAME', $this->name]);
        }

        return $dataProvider;
    }

}
