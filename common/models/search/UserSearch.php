<?php

namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\User;

/**
 * Description of UserSearch
 *
 * @author Pawan Kumar
 */
class UserSearch extends User
{
    public $search;

    /**
     * @inheritdoc
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    public function rules()
    {
        $baseRules = parent::rules();
        $myRules = [
            [['search'], 'string'],
        ];
        return \yii\helpers\ArrayHelper::merge($baseRules, $myRules);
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
        $query = User::find()
                ->select(['user.*', 'auth_item.name AS role'])
                ->innerJoin('auth_assignment', 'auth_assignment.user_id = user.id')
                ->innerJoin('auth_item', 'auth_item.name = auth_assignment.item_name')
                ->where('user.is_deleted = :isDeleted', [':isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        $query->andFilterWhere(['or',
            ['like', 'user.firstname', $this->search],
            ['like', 'user.lastname', $this->search],
            ['like', 'user.username', $this->search],
            ['like', 'user.email', $this->search]
        ]);
        $query->orderBy(['user.created_on' => SORT_DESC]);

        return $dataProvider;
    }

}
