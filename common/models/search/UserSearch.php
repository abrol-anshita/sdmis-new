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
    public $email;
    public $role_id;
    public $status;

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
        return [
            [['role_id', 'search', 'email'], 'string'],
            [['status'], 'integer'],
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
        $selectCols = [
            'user.*',
            new \yii\db\Expression('GROUP_CONCAT(auth_assignment.item_name) as authAssignmentsName')
        ];
        $query = User::find()->select($selectCols)
                // ->innerJoin('role', 'role.id = user.role_id')
                ->innerJoin('auth_assignment', 'auth_assignment.user_id = user.id')
                // ->select(['user.*', 'group_concat(auth_assignment.item_name) as roles'])
                ->where('user.is_deleted = :isDeleted', [':isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ],
             'sort' => [
                'attributes' => [
                    'email', 'firstname','username', 'role','status',
                    'role_id' => [
                        'asc' => ['auth_assignment.item_name' => SORT_ASC],
                        'desc' => ['auth_assignment.item_name' => SORT_DESC],
                    ], 
            ]]
        ]);

        $this->load($params);
        $query->andFilterWhere([
            'status' => $this->status,
            'auth_assignment.item_name' => $this->role_id,
            'email' => $this->email
        ]);

        $query->andFilterWhere(['or',
            ['like', 'user.firstname', $this->search],
            ['like', 'user.lastname', $this->search],
            ['like', 'user.username', $this->search]
        ]);

        $query->groupBy(['user.id']);

        return $dataProvider;
    }

}
