<?php
namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Stream;
/**
 * Description of StreamSearch
 *
 * @author Azam
 */
class StreamSearch extends Stream
{
    
    /** @inheritdoc
     */
    public function rules()
    {
        return [
            [['code'], 'integer'],
            [['name', 'enrolment_code'], 'safe'],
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
        $query = Stream::find()
                ->where('stream.is_deleted = :isDeleted', [':isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['attributes' => [
                    'code',
                    'name',
                    'enrolment_code',
                    'created_on' => [
                        'default' => SORT_DESC
                    ]
                ]
            ]
        ]);

        $this->load($params);
        
        $query->andFilterWhere([
            'code' => $this->code
        ]);
        $query->andFilterWhere(['like', 'stream.name', $this->name]);
        $query->andFilterWhere(['like', 'stream.enrolment_code', $this->enrolment_code]);

        return $dataProvider;
    }
}
