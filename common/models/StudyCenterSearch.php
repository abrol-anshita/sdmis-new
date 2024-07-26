<?php

namespace common\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\StudyCenter;

/**
 * Description of StudyCenterSearch
 *
 * @author Ravi Sikarwar
 */
class StudyCenterSearch extends StudyCenter
{
    /**
     * @inheritdoc
     */
    public $code;
    public $country_code;
    public $state_code;
    public $district_code;
    public $regional_center_code;
    public $is_army;
    public $jail;
    public $is_science;
    public $search;
    public $study_center_type;
    public $category;
    public $status;
    public $short_fee;
    
    const SHORT_FEE_PAID = 1;
    const SHORT_FEE_UNPAID = 2;

    public function rules()
    {
        return [
            [['country_code', 'state_code','district_code', 'regional_center_code', 'study_center_type', 'category', 'short_fee'], 'integer'],
            [['search', 'code', 'is_science', 'status'], 'string'],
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
                'attributes' => ['code','search']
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
       
        $query = StudyCenter::find()->innerJoin('regional', 'regional.code = study_center.regional_center_code');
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
        
        $this->load($params);
        if (!$this->validate()) {
            return $dataProvider;
        }
        
        $query ->andWhere(['study_center.is_deleted' => \common\models\caching\ModelCache::IS_DELETED_NO]);
        $query->andFilterWhere([
            'study_center.country_code' => $this->country_code,
            'study_center.state_code' => $this->state_code,
            'study_center.district_code' => $this->district_code,
            'regional_center_code' => $this->regional_center_code,
            'is_science' => $this->is_science,
            'study_center_type' => $this->study_center_type,
            'category' => $this->category,
            'study_center.is_active' => $this->status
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
        
        if(!empty($this->short_fee)) {
            $query->innerJoin('other_fee', 'other_fee.reference_id = study_center.id');
            $query->andWhere('other_fee.module = :feeModule', [':feeModule' => \common\models\OtherFee::MODULE_SHORT_FEE]);
            if($this->short_fee == self::SHORT_FEE_PAID){
                $query->andWhere('other_fee.status = :feeStatus', [':feeStatus' => \common\models\OtherFee::STATUS_PAID]);
            }
            if($this->short_fee == self::SHORT_FEE_UNPAID){
                $query->andWhere('other_fee.status = :feeStatus', [':feeStatus' => \common\models\OtherFee::STATUS_UNPAID]);
            }  
        }
       
        return $dataProvider;
    }

}
