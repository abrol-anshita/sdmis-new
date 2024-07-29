<?php

namespace common\models\search;

use Yii;
use yii\data\ActiveDataProvider;
use common\models\ExistingStudentSubject;
use common\models\ExistingStudent;
use common\models\Block;
use common\models\Student;

/**
 * Description of ExistingStudentTmaSearch
 *
 * @author Nitish
 */
class ExistingStudentTmaSearch extends ExistingStudentSubject
{

    public $subject_code;
    public $subject_name;
    public $course_code;
    public $enrollment_no;
    public $academic_year_code;
    public $block_code;
    public $name;
    public $regional_code;
    public $study_center_id;
    public $tma_marks;
    public $father_name;
    public $mother_name;
    public $reference_no;
    public $tma_status;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['name', 'created_on', 'reference_no', 'enrollment_no', 'subject_name', 'father_name', 'mother_name', 'reference_no'], 'string'],
            [['academic_year_code', 'application_status', 'stream_code', 'course_code', 'subject_code', 'block_code', 'regional_code', 'study_center_id', 'tma_status'], 'integer'],
        ];
    }

    /**
     * @inheritdoc
     */
    
    public function behaviors()
    {
        return [
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['enrollment_no', 'reference_no','name','father_name','mother_name']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'enrollment_no' => 'cleanEncodeUTF8',
                        'reference_no' => 'cleanEncodeUTF8',
                        'name' => 'cleanEncodeUTF8',
                        'father_name' => 'cleanEncodeUTF8',
                        'mother_name' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'enrollment_no' => 'cleanEncodeUTF8',
                        'reference_no' => 'cleanEncodeUTF8',
                        'name' => 'cleanEncodeUTF8',
                        'father_name' => 'cleanEncodeUTF8',
                        'mother_name' => 'cleanEncodeUTF8',
                    ]
                ]
            ]
        ];
    }
    
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return ExistingStudentSubject::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params, $isPrint = false)
    {
        $query = ExistingStudentSubject::find()
                ->select([
                    'existing_student_subject.id',
                    'existing_student.ENROL_N AS enrollment_no',
                    'existing_student.ENROL AS reference_no',
                    'existing_student.COURSE AS course_code',
                    'existing_student.NAME name',
                    'existing_student.FNAME father_name',
                    'existing_student.MNAME mother_name',
                    'existing_student_subject.existing_student_id',
                    'existing_student_subject.subject_code',
                    'subject.name as subject_name',
                    'subject.tma_max_marks',
                    'existing_student_subject.tma_marks',
                    'existing_student_subject.tma_revised_marks',
                    'existing_student_subject.tma_status',
                    new \yii\db\Expression('CASE WHEN(existing_student_subject.tma_status = 1) THEN "AI Freeze" WHEN(existing_student_subject.tma_status = 2) THEN "RC Freeze" ELSE "Pending"  END  as status'),
                ])
                ->where('existing_student.is_tma_student = :isTmaStudent', [':isTmaStudent' => ExistingStudent::IS_TMA_STUDENT_YES])
                ->innerJoin('existing_student', 'existing_student.id = existing_student_subject.existing_student_id')
                ->innerJoin('subject', 'subject.code = existing_student_subject.subject_code');
        
        
        // add conditions that should always apply here
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'attributes' => [
                    'existing_student_id', 'name', 'academic_year_code', 'course_code', 'enrollment_no', 'reference_no', 
                    'course_code', 'reference_no', 'father_name', 'mother_name', 'tma_marks', 'subject_name', 'subject_code',
                    'tma_revised_marks', 'maximum_marks', 'tma_status'
                ],
                'defaultOrder' => ['enrollment_no' => SORT_DESC],
            ],
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ]
        ]);

        $this->load($params);
        // grid filtering conditions
        if (!$this->validate()) {
            return $dataProvider;
        }
        $query->andFilterWhere(['existing_student.COURSE' => $this->course_code])
                ->andFilterWhere(['existing_student.ENROL_N' => $this->enrollment_no])
                ->andFilterWhere(['existing_student.ENROL' => $this->reference_no])
                ->andFilterWhere(['like', 'existing_student.NAME', $this->name])
                ->andFilterWhere(['like', 'existing_student.FNAME', $this->father_name])
                ->andFilterWhere(['like', 'existing_student.MNAME', $this->mother_name])
                ->andFilterWhere(['existing_student.YEAR' => $this->academic_year_code])
                ->andFilterWhere(['existing_student_subject.subject_code' => $this->subject_code])
                ->andFilterWhere(['existing_student_subject.tma_status' => $this->tma_status]);
        
        if(!empty($this->regional_code)){
            $regionalCode = 'REG'. substr($this->regional_code, -2);
            $query->andWhere('existing_student.REGION =:regionalCode', [':regionalCode' => $regionalCode]);
        }

        if ($isPrint) {
            return $query->asArray()->all();
        }

        return $dataProvider;
    }

}
