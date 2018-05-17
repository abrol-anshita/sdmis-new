<?php
namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\StudyMedium;
/**
 * Description of StudyMediumSearch
 *
 * @author Azam
 */
class StudyMediumSearch extends StudyMedium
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
        $query = StudyMedium::find()
                ->where('study_medium.is_deleted = :isDeleted', [':isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);
        
        $query->andFilterWhere([
            'code' => $this->code
        ]);
        $query->andFilterWhere(['like', 'study_medium.name', $this->name]);
        $query->orderBy(['study_medium.created_on' => SORT_DESC]);

        return $dataProvider;
    }
}
