<?php


namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\ListType;
/**
 * Description of ListTypeSearch
 *
 * @author Pawan Kumar
 */
class ListTypeSearch extends ListType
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
    
    public function rules()
    {
        $baseRules = parent::rules();
        $myRules = [
            [['name', 'type'], 'string'],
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
    public function search($params = [], $isResultType = false)
    {
        $query = ListType::find()
                ->where('list_type.is_deleted = :isDeleted', [':isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO]);

        if($isResultType) {
            $query->andWhere(['IN', 'list_type.type', ListType::getResultType()]);
        }
        
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ]
        ]);
        

        $this->load($params);

        $query->andFilterWhere(['like', 'list_type.name', $this->name]);
        $query->andFilterWhere(['list_type.type' => $this->type]);

        return $dataProvider;
    }
    
}
