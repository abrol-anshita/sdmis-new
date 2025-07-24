<?php


namespace result\models\search;

use DateTime;
use DateTimeZone;
use Yii;
use result\models\LogPlaResultApi;
use yii\data\ActiveDataProvider;
use yii\data\ArrayDataProvider;

/**
 * Description of LogPlaResultApiSearch
 *
 * @author Jasbeer Singh
 */
class LogPlaResultApiSearch extends LogPlaResultApi
{
    public $search;
    public $status;
    public $status_key;
    public $exam_year;
    public $exam_month;
    public $exam_date;
    public $state;
    public $district;
    public $page_size;

    const SCENARIO_SUMMARY = 'summary';
    const SCENARIO_LIST = 'list';

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['search', 'state', 'district', 'exam_month', 'exam_date', 'status_key'], 'string'],
            [['exam_year', 'exam_month', 'exam_date', 'state'], 'required', 'on' => self::SCENARIO_SUMMARY],
            [['exam_year'], 'number'],
            [['status', 'page_size'], 'integer'],

            // [['status'], 'in', 'range' => LogPlaResultApi::getLogResultPlaStatusArr(), 'strict' => true]

        ];
    }

    public function scenarios()
    {
        $scenarios = parent::scenarios();
        $scenarios[self::SCENARIO_SUMMARY] = ['exam_year', 'exam_month', 'exam_date', 'state', 'status', 'district'];
        $scenarios[self::SCENARIO_LIST] = ['search', 'exam_year', 'exam_month', 'exam_date', 'state', 'status', 'district', 'status_key', 'page_size'];
        return $scenarios;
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
        // print_r($params);die;

        $query = LogPlaResultApi::find();
        $this->load($params);
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => ($this->page_size > 0) ? $this->page_size : Yii::$app->params['paginationLimit'],
                // 'pageSize' => 5
            ]
        ]);

        $query->andFilterWhere([
            'enrollment_no' => $this->enrollment_no
        ]);
        
        $query->andFilterWhere([
            'or',
            ['like', 'log_pla_result_api.enrollment_no', $this->search],
            ['like', 'log_pla_result_api.udise_code', $this->search],
            ['like', 'log_pla_result_api.first_name', $this->search],
            ['like', 'log_pla_result_api.father_name', $this->search],
            ['like', 'log_pla_result_api.mother_name', $this->search],
        ]);

        if (!empty($this->exam_year)) {
            $query->andWhere('log_pla_result_api.exam_year = :exam_year', [':exam_year' => $this->exam_year]);
        }

        if (!empty($this->exam_month)) {
            $query->andWhere('log_pla_result_api.exam_month = :exam_month', [':exam_month' => $this->exam_month]);
        }

        if (!empty($this->exam_date)) {
            $timestamp = strtotime($this->exam_date);
            // Create a DateTime object in UTC
            $date = new DateTime("@$timestamp");
            $date->setTimezone(new DateTimeZone("UTC"));
            // Format to ISO 8601 with milliseconds and Z
            $examDate = $date->format("Y-m-d\TH:i:s.000\Z");
            $query->andWhere('log_pla_result_api.exam_date = :examDate', [':examDate' => $examDate]);
        }

        if ($this->status !== NULL && $this->status !== '') {
            $query->andWhere('log_pla_result_api.status = :status', [':status' => $this->status]);
        }

        if (!empty($this->status_key)) {
            $query->andWhere('log_pla_result_api.status_key = :statusKey', [':statusKey' => $this->status_key]);
        }

        if (!empty($this->state)) {
            $this->state = str_pad($this->state, 2, '0', STR_PAD_LEFT);
            $query->andWhere('log_pla_result_api.state = :state', [':state' => $this->state]);
        }

        if (!empty($this->district)) {
            $query->andWhere('log_pla_result_api.district = :district', [':district' => $this->district]);
        }

        // echo $query->createCommand()->getRawSql();die;

        return $dataProvider;
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return SqlDataProvider
     */
    public function searchSummary($params)
    {

        // print_r($params);die;
        $query = LogPlaResultApi::find()
            ->select(['exam_year', 'exam_month', 'exam_date', 'state', 'district', 'COUNT(*) AS student_count', 'SUM(status_key="P") as passed', 'SUM(status_key="I") as passed_with_improvement', 'SUM(status_key="F") as failed', 'SUM(status='.LogPlaResultApi::STATUS_APPROVED.') as approved', 'SUM(status='.LogPlaResultApi::STATUS_REJECTED.') as rejected', 'SUM(status='.LogPlaResultApi::STATUS_PENDING.') as pending']);
        
        $this->load($params);
      
        if (!empty($this->exam_year)) {
            $query->andWhere('log_pla_result_api.exam_year = :exam_year', [':exam_year' => $this->exam_year]);
        }

        if (!empty($this->exam_month)) {
            $query->andWhere('log_pla_result_api.exam_month = :exam_month', [':exam_month' => $this->exam_month]);
        }

        if (!empty($this->exam_date)) {
            $timestamp = strtotime($this->exam_date);
            // Create a DateTime object in UTC
            $date = new DateTime("@$timestamp");
            $date->setTimezone(new DateTimeZone("UTC"));
            // Format to ISO 8601 with milliseconds and Z
            $examDate = $date->format("Y-m-d\TH:i:s.000\Z");
            $query->andWhere('log_pla_result_api.exam_date = :examDate', [':examDate' => $examDate]);
        }

        if (!empty($this->state)) {
            $query->andWhere('log_pla_result_api.state = :state', [':state' => $this->state]);
        }

        if (!empty($this->district)) {
            $query->andWhere('log_pla_result_api.district = :district', [':district' => $this->district]);
        }
        
        if ($this->status !== NULL && $this->status !== '') {
            $query->andWhere('log_pla_result_api.status = :status', [':status' => $this->status]);
        }

        $query->groupBy(['exam_year', 'exam_month', 'exam_date', 'state', 'district']);
        
        $models = $query->asArray()->all();

        // echo '<pre>'; print_r($models); die;

        $dataProvider = new ArrayDataProvider([
            'allModels' => $models,
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);

        return $dataProvider;
    }
}
