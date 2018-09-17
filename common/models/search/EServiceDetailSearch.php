<?php

namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\EserviceDetail;

/**
 * EserviceDetailSearch represents the model behind the search form of `common\models\EserviceDetail`.
 */
class EserviceDetailSearch extends EserviceDetail
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [[ 'eservice_id', 'created_on', 'created_by', 'modified_on', 'modified_by'], 'integer'],
            [['with_effect_date', 'is_active'], 'safe'],
            [['fee'], 'number'],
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
        $query = EserviceDetail::find()
                ->where('eservice_detail.is_deleted = :isDeleted', [':isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO]);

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
            'eservice_id' => $this->eservice_id,
            'fee' => $this->fee,
            'created_on' => $this->created_on,
            'created_by' => $this->created_by,
            'modified_on' => $this->modified_on,
            'modified_by' => $this->modified_by,
        ]);

        $query ->andFilterWhere(['like', 'is_active', $this->is_active]);
           

        return $dataProvider;
    }
}
