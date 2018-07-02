<?php
namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\BlockDate;
/**
 * Description of BlockDateSearch
 *
 * @author Nitish
 */
class BlockDateSearch extends BlockDate
{
    /** 
     ** @inheritdoc
     */
    public function rules()
    {
        return [
            [['stream_code', 'academic_year_code', 'block_code'], 'integer'],
            [['stream_code', 'academic_year_code', 'block_code'], 'safe'],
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
        $query = BlockDate::find()
                ->where('block_date.is_deleted = :isDeleted', [':isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['attributes' => [
                    'stream_code',
                    'academic_year_code',
                    'block_code',
                    'created_on' => [
                        'default' => SORT_DESC
                    ]
                ]
            ]
        ]);

        $this->load($params);
        
        $query->andFilterWhere([
            'stream_code' => $this->stream_code,
            'academic_year_code' => $this->academic_year_code,
            'block_code' => $this->block_code
        ]);

        return $dataProvider;
    }
}
