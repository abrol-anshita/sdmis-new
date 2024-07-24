<?php

namespace common\models\location;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\location\District;

/**
 * Description of DistrictSearch
 *
 * @author Ravi Sikarwar
 */
class DistrictSearch extends District
{

    public $status;
    public $state;

    public function rules()
    {
        return [
            [['name', 'guid'], 'string'],
            [['status', 'state'], 'safe'],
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
        $query = District::find();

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
            $query->andWhere('district.is_active=:status', [':status' => $this->status]);
        }
        if (isset($this->state) && !empty($this->state)) {
            $query->andWhere(['IN', 'district.state_code', $this->state]);
        }
        $query->andWhere(['is_deleted' => \common\models\caching\ModelCache::IS_DELETED_NO]);
        $query->andFilterWhere(['like', 'name', $this->name]);

        return $dataProvider;
    }

}
