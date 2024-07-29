<?php

namespace common\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\StudyCenterStatus;

/**
 * Description of StudyCenterStatusSearch
 *
 * @author Jasbeer Singh
 */
class StudyCenterStatusSearch extends StudyCenterStatus
{
    /**
     * @inheritdoc
     */
    public $code;
    public $country_code;
    public $state_code;
    public $district_code;
    public $regional_center_code;
    public $search;
    public $status;
    
    const SHORT_FEE_PAID = 1;
    const SHORT_FEE_UNPAID = 2;

    public function rules()
    {
        return [
            [['country_code', 'state_code','district_code', 'regional_center_code'], 'integer'],
            [['search', 'code', 'status'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['code', 'search']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'code' => 'cleanEncodeUTF8',
                        'search' => 'cleanEncodeUTF8',
                        
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'code' => 'cleanEncodeUTF8',
                        'search' => 'cleanEncodeUTF8',
                    ]
                ]
            ]
        ];
    }
    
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
    public function search($params =[])
    {
       
        $query = StudyCenterStatus::find()->innerJoin('study_center', 'study_center.id = study_center_status.study_center_id');
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ],
            'sort' => [
                'attributes' => [
                    'name', 'code','study_center_type', 
                    'regional_code' => [
                        'asc' => ['regional.name' => SORT_ASC],
                        'desc' => ['regional.name' => SORT_DESC],
                    ], 
            ]]
        ]);

        $this->load($params);
        
        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }
        
        $query ->andWhere(['study_center.is_deleted' => \common\models\caching\ModelCache::IS_DELETED_NO]);
        $query->andFilterWhere([
            'study_center.country_code' => $this->country_code,
            'study_center.state_code' => $this->state_code,
            'study_center.district_code' => $this->district_code,
            'regional_center_code' => $this->regional_center_code,
            'study_center_status.is_approved' => $this->status
        ]);
        
        $query->andFilterWhere(['like', 'study_center.code', $this->code]);
        $query->andFilterWhere(['or',
            ['like', 'study_center.name', $this->search],
            ['like', 'study_center.school', $this->search],
            ['like', 'study_center.address1', $this->search],
            ['like', 'study_center.address2', $this->search],
            ['like', 'study_center.address3', $this->search],
            ['like', 'study_center.town_name', $this->search]
        ]);
        
        if (Yii::$app->user->hasMakerRole()) {
            $query->andWhere('study_center.regional_center_code =:regionalCode AND study_center.regional_center_code IS NOT NULL', [':regionalCode' => $this->regional_center_code]);
        }
       
        if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() && Yii::$app->user->hasStudyCenterAccrediationRole()) {
            if (!empty($this->regional_code)) {
                $query->andWhere('study_center.regional_center_code =:regionalCode', [':regionalCode' => $this->regional_center_code]);
            }
        }
       
        return $dataProvider;
    }

}
