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
        $query = Country::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        $query->andWhere(['is_deleted' => \common\models\caching\ModelCache::IS_DELETED_NO]);
        $query->andFilterWhere(['like', 'name', $this->name]);

        return $dataProvider;
    }

}
