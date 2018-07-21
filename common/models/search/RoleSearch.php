<?php


namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Role;
/**
 * Description of RoleSearch
 *
 * @author Pawan Kumar
 */
class RoleSearch extends Role
{
    public $name;
    public $type;
    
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
        $query = Role::find()
                ->where('role.status =:status', [':status' => Role::STATUS_ACTIVE]);
        
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ]
        ]);

        $this->load($params);
        $query->orderBy(['name' => SORT_ASC]);

        return $dataProvider;
    }

}
