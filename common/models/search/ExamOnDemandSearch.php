<?php

namespace common\models\search;


use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\ExamOnDemand;
use common\models\Student;

/**
 * Description of ExamOnDemandSearch
 *
 * @author Pawan Kumar
 */
class ExamOnDemandSearch extends ExamOnDemand
{

    public $confirm_date;
    public $subject_code;
    public $course_code;
    public $exam_center_code;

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
        $myRules = [
            [['subject_code', 'course_code'], 'integer'],
            [['confirm_date', 'exam_center_code'], 'safe']
        ];

        return $myRules;
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function examCenterSearch($params)
    {
        $query = ExamOnDemand::find()
                ->select(['exam_on_demand.*', 'COUNT(exam_on_demand.student_id) AS totalStudent', 'examination_paper.hash_password AS hash_password' ])
                ->innerJoin('subject', 'subject.code = exam_on_demand.subject_code')
                ->innerJoin('examination_paper', 'examination_paper.subject_code = exam_on_demand.subject_code')
                ->groupBy('exam_on_demand.subject_code', 'exam_on_demand.confirm_date');


        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ],
        ]);

        $this->load($params);

        $query->andWhere('exam_on_demand.confirm_date = :confirmDate', [':confirmDate' => $this->confirm_date]);
        $query->andWhere('exam_on_demand.exam_center_code = :examCenterCode', [':examCenterCode' => $this->exam_center_code]);
        $query->andFilterWhere([
            'subject.course_code' => $this->course_code,
            'exam_on_demand.subject_code' => $this->subject_code
        ]);

        $query->orderBy(['exam_on_demand.subject_code' => SORT_ASC]);

        return $dataProvider;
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
        $query = ExamOnDemand::find()
                ->innerJoin('student', 'student.id = exam_on_demand.student_id')
                ->andWhere(['in', 'student.application_status', [Student::APPLICATION_STATUS_APPROVED, Student::APPLICATION_STATUS_PROVISIONAL_APPROVED]])
                ->orderBy(['student.enrollment_no' => SORT_ASC]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ],
        ]);

        $this->load($params);

        $query->andFilterWhere([
            'exam_center_code' => $this->exam_center_code,
            'confirm_date' => date('Y-m-d'),
        ]);
        
        return $dataProvider;
    }

}
