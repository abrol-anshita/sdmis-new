<?php

namespace common\models\location;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\location\Country;

/**
 * Description of CountrySearch
 *
 * @author Ravi Sikarwar
 */
class CountrySearch extends Country
{

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'status'], 'integer'],
            [['name', 'guid'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function scenarios()
    {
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
        $query = ClassSection::find()->joinWith('class')->joinWith('section');

        // add conditions that should always apply here\

        $options['query'] = $query;
        if (!$this->pagination) {
            $options['pagination'] = $this->pagination;
        }
        else {
            $options['pagination']['pageSize'] = Yii::$app->params['paginationLimit'];
        }
       
        $dataProvider = new ActiveDataProvider($options);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }
 
        
        $query->orderBy(['country.id' => SORT_ASC]);
        return $dataProvider;
    }

}
