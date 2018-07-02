<?php
namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Medium;
/**
 * Description of MediumSearch
 *
 * @author Azam
 */
class MediumSearch extends Medium
{
    /** 
     * @inheritdoc
    */
    public function rules()
    {
        return [
            [['code'], 'integer'],
            [['name'], 'safe'],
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
        $query = Medium::find()
                ->where('medium.is_deleted = :isDeleted', [':isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['attributes' => [
                    'code',
                    'name',
                    'created_on' => [
                        'default' => SORT_DESC
                    ]
                ]
            ]
        ]);

        $this->load($params);
        
        $query->andFilterWhere([
            'code' => $this->code
        ]);
        $query->andFilterWhere(['like', 'medium.name', $this->name]);

        return $dataProvider;
    }
}
