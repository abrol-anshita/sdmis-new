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
    public $status;
    
    public function rules()
    {
        $baseRules = parent::rules();
        return [
            [['id'], 'integer'],
            [['name', 'guid','search'], 'string'],
            [['status'], 'safe'],
        ];
        return \yii\helpers\ArrayHelper::merge($baseRules, $myRules);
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

        if (isset($this->status) && $this->status !== '') {
            $query->andWhere('country.is_active=:status', [':status' => $this->status]);
        }
        $query->andWhere(['is_deleted' => \common\models\caching\ModelCache::IS_DELETED_NO]);
        $query->andFilterWhere(['like', 'name', $this->name]);

        return $dataProvider;
    }

}
