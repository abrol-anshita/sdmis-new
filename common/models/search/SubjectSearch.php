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
    public $search;
    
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
            [['search'], 'string'],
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
    public function search($params)
    {
        $query = Subject::find()
                ->where('subject.is_deleted = :isDeleted', [':isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);
        
        $query->andFilterWhere(['like', 'subject.name', $this->search]);
        $query->orderBy(['subject.created_on' => SORT_DESC]);

        return $dataProvider;
    }
}
