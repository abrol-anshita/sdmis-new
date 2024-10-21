<?php


namespace result\models\search;

use Yii;
use result\models\LogPlaResultApi;
use yii\data\ActiveDataProvider;

/**
 * Description of LogPlaResultApiSearch
 *
 * @author Jasbeer Singh
 */
class LogPlaResultApiSearch extends LogPlaResultApi
{
    public $search;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['search'], 'string']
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
        $query = LogPlaResultApi::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ]
        ]);

        $this->load($params);
        
        $query->andFilterWhere([
            'enrollment_no' => $this->enrollment_no
        ]);

        $query->andFilterWhere(['or',
            ['like', 'log_pla_result_api.student_name', $this->search],
            ['like', 'log_pla_result_api.father_name', $this->search],
            ['like', 'log_pla_result_api.mother_name', $this->search],
            ['like', 'log_pla_result_api.guardian_name', $this->search]
        ]);

        return $dataProvider;
    }

}
