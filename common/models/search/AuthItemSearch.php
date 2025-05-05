<?php

namespace common\models\search;

use common\models\AuthItem;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Description of RoleSearch
 *
 * @author Pawan Kumar
 */
class AuthItemSearch extends AuthItem
{

    public $name;
    public $type;

    public function rules()
    {
        return [
            ['name', 'string'],
            ['type', 'integer']
        ];
    }
    /**
     * {@inheritdoc}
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
        $query = AuthItem::find();
        $query->select([
            'auth_item.*',
            new \yii\db\Expression('COUNT(auth_assignment.user_id) as userCount'),
        ]);
        $query->leftJoin('auth_assignment','auth_assignment.item_name=auth_item.name');

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);
        // if (!$this->validate()) {
        //     print_r($this->errors);die;
        //     // return $dataProvider;
        // }

        $query->andFilterWhere([
            'auth_item.type' => AuthItem::TYPE_ROLE
        ]);
      
        $query->andFilterWhere(['like', 'name', $this->name]);
        $query->groupBy('auth_item.name');

        return $dataProvider;
    }
}
