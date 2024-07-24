<?php
namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Subject;
/**
 * Description of SubjectSearch
 *
 * @author Azam
 */
class SubjectSearch extends Subject
{   
    /** 
     ** @inheritdoc
     */
    public function rules()
    {
        return [
            [['code', 'course_code', 'is_practical','is_vocational', 'on_demand'], 'integer'],
            [['name'], 'safe'],
        ];
    }
    
    public function behaviors()
    {
        return [
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['code','name']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'name' => 'cleanEncodeUTF8',
                        'code' => 'cleanEncodeUTF8',
                        
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'name' => 'cleanEncodeUTF8',
                        'code' => 'cleanEncodeUTF8',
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
        $query = Subject::find()
                ->where('subject.is_deleted = :isDeleted', [':isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO]);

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
            'code' => $this->code,
            'course_code' => $this->course_code,
            'is_practical' => $this->is_practical,
            'is_vocational' => $this->is_vocational,
            'on_demand' => $this->on_demand
        ]);
        $query->andFilterWhere(['like', 'subject.name', $this->name]);

        return $dataProvider;
    }
}
