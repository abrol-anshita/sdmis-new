<?php
namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\PcpBatch;
/**
 * Description of PcpBatchSearch
 *
 * @author Amit Handa
 */
class PcpBatchSearch extends PcpBatch
{
    public $action;
    
    /** @inheritdoc
     */
    public function rules()
    {
        return [
            [['study_center_id', 'academic_year_code', 'block_code', 'course_code', 'medium_code', 'subject_code'], 'integer'],
            [['name', 'action'], 'safe'],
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
        $query = PcpBatch::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ]
        ]);

        $this->load($params);
        
        $query->andFilterWhere([
            'pcp_batch.study_center_id' => $this->study_center_id,
            'pcp_batch.academic_year_code' => $this->academic_year_code,
            'pcp_batch.block_code' => $this->block_code,
            'pcp_batch.course_code' => $this->course_code,
            'pcp_batch.medium_code' => $this->medium_code,
            'pcp_batch.subject_code' => $this->subject_code
        ]);
        
        if(empty($this->block_code)) {
            $query->andWhere('pcp_batch.block_code = :blockCode', [':blockCode' => \common\models\Block::STREAM_1BLOCK_1_CODE]);
        }
        
        if(empty($this->academic_year_code)) {
            $query->andWhere('pcp_batch.academic_year_code = :academicYearCode', [':academicYearCode' => \common\models\AcademicYear::getActiveAcademicYearCode(\common\models\Block::STREAM_1BLOCK_1_CODE)]);
        }
        //echo $query->createCommand()->rawSql; die;
        $query->andFilterWhere(['like', 'pcp_batch.name', $this->name]);
        
        $query->orderBy(['pcp_batch.id' => SORT_DESC]);
        return $dataProvider;
    }
}
