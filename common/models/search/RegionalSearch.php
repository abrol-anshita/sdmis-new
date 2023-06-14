<?php

namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Regional;

/**
 * Description of RegionalCenterSearch
 *
 * @author Pawan Kumar
 */
class RegionalSearch extends Regional
{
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
        $query = Regional::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ],
            'sort' => ['attributes' => ['name', 'code', 'email', 'mobile_no', 'phone_no', 'fax_no', 'alternet_email','is_active']]
        ]);
        
        $this->load($params);
        
        if (!$this->validate()) {
            return $dataProvider;
        }
        
         $query->andFilterWhere([
            'state_code' => $this->state_code,
            'district_code' => $this->district_code
        ]);
        
        $query->andFilterWhere(['or',
            ['like', 'regional.code', $this->name],
            ['like', 'regional.name', $this->name],
            ['like', 'regional.address', $this->name],
        ]);
        
        $query->andFilterWhere(['or',
            ['like', 'regional.email', $this->email],
            ['like', 'regional.alternet_email', $this->email],
        ]);
        
        $query->andFilterWhere(['or',
            ['like', 'regional.mobile_no', $this->mobile_no],
            ['like', 'regional.fax_no', $this->mobile_no],
            ['like', 'regional.phone_no', $this->mobile_no],
        ]);

        return $dataProvider;
    }

}
