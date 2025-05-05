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

        $query->select([
            'block_date.*',
            'academic_year.code as academicYearCodeText'
        ]);
        $query->leftJoin('academic_year','academic_year.code=block_date.academic_year_code');

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ]
        ]);

        $this->load($params);
        
        $query->andFilterWhere([
            'block_date.stream_code' => $this->stream_code,
            'block_date.academic_year_code' => $this->academic_year_code,
            'block_date.block_code' => $this->block_code
        ]);

        return $dataProvider;
    }
}
