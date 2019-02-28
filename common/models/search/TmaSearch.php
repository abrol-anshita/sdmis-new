<?php

namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\StudentSubject;
use common\models\Student;

/**
 * TmaSearch represents the model behind the search form of `TMA`.
 */
class TmaSearch extends StudentSubject
{
    public $subject_code;
    public $subject_name;
    public $course_code;
    public $enrollment_no;
    public $academic_year_code;
    public $block_code;
    public $name;
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
           [['name',  'created_on', 'reference_no', 'enrollment_no', 'subject_name'], 'string'],
           [['application_status', 'stream_code', 'course_code', 'subject_code', 'block_code'], 'integer'],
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
        $query = StudentSubject::find()
                ->select('student_subject.student_id,student.name, student.enrollment_no, student.course_code, subject.name as subject_name, student_subject.subject_code')
                ->where('student.is_deleted = :isDeleted', [':isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO])
                ->andWhere('student.application_status = :applicationStatus', [':applicationStatus' => Student::APPLICATION_STATUS_APPROVED])
                ->andWhere('student.stream_code = :streamCode', [':streamCode' => \common\models\Stream::STREAM_1CODE])
                ->innerJoin('student', 'student.id = student_subject.student_id')
                ->innerJoin('subject', 'subject.code = student_subject.subject_code')
                ;

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
            'attributes' => [
                'student_id','name', 'academic_year_code', 'course_code', 'enrollment_no', 'subject_name', 'subject_code',
            ],
            'defaultOrder' => [ 'student_id' => SORT_DESC ],
            ],
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ]
        ]);

        $this->load($params);

        // grid filtering conditions

        $query->andFilterWhere(['like', 'student.course_code', $this->course_code])
            ->andFilterWhere(['like', 'student.enrollment_no', $this->enrollment_no])
            ->andFilterWhere(['like', 'student.academic_year_code', $this->academic_year_code])
            ->andFilterWhere(['like', 'student.block_code', $this->block_code])
            ->andFilterWhere(['like', 'student_subject.subject_code', $this->subject_code])
            ;
       //echo $query->createCommand()->rawSql;exit;
        return $dataProvider;
    }
}
