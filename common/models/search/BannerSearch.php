<?php
namespace common\models\search;

use Yii;
use yii\base\Model;
use common\models\MstBanner;
use yii\data\ActiveDataProvider;

/**
 * Description of BannerSearch
 *
 * @author Nitish
 */
class BannerSearch extends Model
{
    public $name;
    public $status;
    
    public function rules()
    {
        return [
            ['status', 'integer'],
            ['name', 'integer']
        ];
    }
    
    public function behaviors()
    {
        return [
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['name']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'name' => 'cleanEncodeUTF8'
                        
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'name' => 'cleanEncodeUTF8'
                    ]
                ]
            ]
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
        $query = MstBanner::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ]
        ]);

        $this->load($params);
        
        if (!$this->validate()) {
            return $dataProvider;
        }
        
        $query->andFilterWhere([
            'is_active' => $this->status
        ]);
        $query->andFilterWhere(['like', 'mst_banner.name', $this->name]);
        
        return $dataProvider;
    }
}
