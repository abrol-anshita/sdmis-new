<?php

namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Description of ExamCenterSearch
 *
 * @author Pawan Kumar
 */
class ExamCenterSearch extends \common\models\ExamCenter
{
    
    public $regional_code;
    public $state_code;
    public $district_code;
    public $code;
    public $name;

    /** @inheritdoc
     */
    public function rules()
    {
        return [
            [['regional_code', 'code'], 'integer'],
            [['name'], 'safe'],
        ];
    }

    /*
     * @inheritdoc
     */
    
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
        $query = \common\models\ExamCenter::find()
                ->innerJoin('regional', 'regional.code = exam_center.regional_code')
                ->where('exam_center.is_deleted = :isDeleted', [':isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ],
            'sort' => [
                'attributes' => [
                    'name', 'code','is_active', 'seats_available',
                    'regional_code' => [
                        'asc' => ['regional.name' => SORT_ASC],
                        'desc' => ['regional.name' => SORT_DESC],
                    ], 
                ]]
        ]);

        $this->load($params);
        
        if (!$this->validate()) {
            return $dataProvider;
        }
        
        $query->andFilterWhere([
            'regional_code' => $this->regional_code,
            'state_code' => $this->state_code,
            'district_code' => $this->district_code
        ]);
        
        $query->andFilterWhere(['OR',
            ['LIKE', 'exam_center.name', $this->name],
            ['LIKE', 'exam_center.address', $this->name],
            ['LIKE', 'exam_center.address1', $this->name],
            ['LIKE', 'exam_center.address2', $this->name],
            ['LIKE', 'exam_center.code', $this->name]
        ]);

        return $dataProvider;
    }

}
