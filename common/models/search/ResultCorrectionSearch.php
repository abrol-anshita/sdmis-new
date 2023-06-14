<?php
namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\ResultCorrection;
/**
 * Description of ResultCorrectionSearch
 *
 * @author Gaurvi Jain
 */
class ResultCorrectionSearch extends ResultCorrection
{
    public $title;
    public $status;
    /** @inheritdoc
     */
    public function rules()
    {
        return [
            [['status'], 'integer'],
            ['title', 'string'],
            [['title', 'description'], 'safe'],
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
        $query = ResultCorrection::find()
                ->where('result_correction.is_deleted = :isDeleted', [':isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO]);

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
            'is_active' => $this->status,
            
        ]);
        
        $query->andFilterWhere(['like', 'result_correction.title', $this->title]);
           return $dataProvider;
    }
}