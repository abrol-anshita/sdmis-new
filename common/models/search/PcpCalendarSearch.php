<?php
namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\PcpCalendar;
/**
 * Description of PcpCalendarSearch
 *
 * @author Amit Handa
 */
class PcpCalendarSearch extends PcpCalendar
{
    public $study_center_id;
    public $academic_year_code;
    public $block_code;
    public $medium_code;
    public $subject_code;
    public $course_code;
    public $batch;
    public $from_date;
    public $to_date;
    public $action;
    
    /** @inheritdoc
     */
    public function rules()
    {
        return [
            [['study_center_id', 'academic_year_code', 'block_code', 'medium_code', 'subject_code', 'course_code'], 'integer'],
            [['batch', 'from_date', 'to_date', 'action'], 'safe'],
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
    public function search($params, $isArray = false)
    {
        $query = PcpCalendar::find()
                ->innerJoin('pcp_batch', 'pcp_calendar.pcp_batch_id = pcp_batch.id');
        
        if(isset($params['selectCols'])) {
           $query->select($params['selectCols']);
        }
        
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
            'pcp_batch.medium_code' => $this->medium_code,
            'pcp_batch.subject_code' => $this->subject_code,
            'pcp_batch.course_code' => $this->course_code
        ]);
        
        $query->andFilterWhere(['like', 'pcp_batch.batch', $this->batch]);
        
        if(isset($this->from_date) && !empty($this->from_date)) {
            $query->andWhere('pcp_calendar.date >= :fromDate', [':fromDate' => date('Y-m-d', strtotime($this->from_date))]); 
        }

        if(isset($this->to_date) && !empty($this->to_date)) {
           $query->andWhere('pcp_calendar.date <= :toDate', [':toDate' => date('Y-m-d', strtotime($this->to_date))]);
        }
        
        if(empty($this->block_code)) {
            $query->andWhere('pcp_batch.block_code = :blockCode', [':blockCode' => \common\models\Block::STREAM_1BLOCK_1_CODE]);
        }
        
        if(empty($this->academic_year_code)) {
            $query->andWhere('pcp_batch.academic_year_code = :academicYearCode', [':academicYearCode' => \common\models\AcademicYear::getActiveAcademicYearCode(\common\models\Block::STREAM_1BLOCK_1_CODE)]);
        }
        
        $query->orderBy(['pcp_calendar.id' => SORT_DESC]);
        if(isset($isArray) && !empty($isArray)) {
            return $query->asArray()->all();
        }
       // echo $query->createCommand()->rawSql; die;
        return $dataProvider;
    }
}
