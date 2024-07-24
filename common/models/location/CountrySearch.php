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
        return [
            [['name', 'guid'], 'string'],
            [['status'], 'safe'],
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
                        'name' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'name' => 'cleanEncodeUTF8',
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
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ],
             'sort' => [
                'attributes' => [
                    'name', 'is_active','code',
            ]]
        ]);

        $this->load($params);
        
        if (!$this->validate()) {
            return $dataProvider;
        }
        
        if (isset($this->status) && $this->status !== '') {
            $query->andWhere('country.is_active=:status', [':status' => $this->status]);
        }
        $query->andWhere(['is_deleted' => \common\models\caching\ModelCache::IS_DELETED_NO]);
        $query->andFilterWhere(['like', 'name', $this->name]);

        return $dataProvider;
    }

}
