<?php


namespace common\models\search;

use Yii;
use common\models\Result;
use yii\data\ActiveDataProvider;

/**
 * Description of ResultSearch
 *
 * @author Pawan Kumar
 */
class ResultSearch extends \yii\base\Model
{
    public $enrollment;
    public $search;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['search', 'enrollment'], 'string']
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
        $query = Result::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ]
        ]);

        $this->load($params);
        
        $query->andFilterWhere([
            'enrollment_no' => $this->enrollment
        ]);

        $query->andFilterWhere(['or',
            ['like', 'result.student_name', $this->search],
            ['like', 'result.father_name', $this->search],
            ['like', 'result.mother_name', $this->search],
            ['like', 'result.guardian_name', $this->search]
        ]);

        return $dataProvider;
    }

}
