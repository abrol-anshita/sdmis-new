<?php

namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\StudentResultCorrection;
use common\models\Student;
use common\models\ResultCorrection;


/**
 * Description of StudentResultCorrectionSearch
 *
 * @author Gaurvi Jain
 */
class StudentResultCorrectionSearch extends StudentResultCorrection {

    
    public $result_correction_id; 
    public $status;
    public $from_date;
    public $to_date;
    public $regional_code;
    public $subject_code;
    public $reference_no;
    public $enrollment_no;
    public $student_name;
    public $academic_year_code;
    public $course_code;
    public $block_code;
    public $stream_code;
    public $student_id;
    public $request_year;
    public $result_status;
    public $application_status;
    public $approved_from_date;
    public $approved_to_date;
    public $assigned_user_id;
    public $mapped_code;
    public $exam_year;
    public $exam_block;
    
    public $approved = FALSE;
    
    /**
     * * @inheritdoc
     */
    public function rules() {
        return [
            [['result_correction_id', 'status', 'academic_year_code','subject_code', 'stream_code', 'block_code', 'course_code', 'request_year', 'regional_code', 'result_status', 'application_status', 'exam_year', 'exam_block'], 'integer'],
            [['created_on', 'request_id','from_date', 'to_date','approved_from_date', 'approved_to_date'], 'safe'],
            [['reference_no', 'enrollment_no', 'student_name'], 'string'],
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
                'attributes' => ['request_id','from_date','to_date','approved_from_date','approved_to_date','student_name','reference_no','enrollment_no']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'request_id' => 'cleanEncodeUTF8',
                        'from_date'  => 'cleanEncodeUTF8',
                        'to_date'  => 'cleanEncodeUTF8',
                        'approved_from_date'  => 'cleanEncodeUTF8',
                        'approved_to_date'  => 'cleanEncodeUTF8',
                        'student_name'  => 'cleanEncodeUTF8',
                        'reference_no'  => 'cleanEncodeUTF8',
                        'enrollment_no'  => 'cleanEncodeUTF8'
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'request_id' => 'cleanEncodeUTF8',
                        'from_date'  => 'cleanEncodeUTF8',
                        'to_date'  => 'cleanEncodeUTF8',
                        'approved_from_date'  => 'cleanEncodeUTF8',
                        'approved_to_date'  => 'cleanEncodeUTF8',
                        'student_name'  => 'cleanEncodeUTF8',
                        'reference_no'  => 'cleanEncodeUTF8',
                        'enrollment_no'  => 'cleanEncodeUTF8'
                    ]
                ]
            ]
        ];
    }
    
    public function scenarios() {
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
    public function search($params, $options = [], $dataArr = false, $addressArr = FALSE) {
      
        $query = StudentResultCorrection::find();

        if($dataArr){
            $query->select('result_correction.title, student.academic_year_code, student.name, course.name as course_name, student.enrollment_no, '
                    . 'student.reference_no, FROM_UNIXTIME(student_result_correction.created_on), student_result_correction.request_id, '
                    . 'student_result_correction.previous_details, student_result_correction.updated_details, '
                    . 'CASE WHEN(student_result_correction.status = 1) THEN "Verified" '   
                    . 'ELSE "Pending"  END  as status '   
                    );
        }
        
         if($addressArr){
            $query->select('result_correction.title, student.academic_year_code, student.name, course.name as course_name, student.enrollment_no, '
                    . 'student.reference_no, FROM_UNIXTIME(student_result_correction.created_on), student_result_correction.request_id, '
                    .', student_result_correction.student_id'
                    );
        }
        
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ],
            'sort' => [
            'attributes' => [
                'status', 'request_id','name', 'academic_year_code', 'course_code', 'enrollment_no', 'result_correction_id', 'reference_no','created_on',
            ],
            'defaultOrder' => [ 'created_on' => SORT_DESC ],
            ]
        ]);

        $this->load($params);
        
        if (!$this->validate()) {
            return $dataProvider;
        }
        
        $query->innerJoin('student', 'student_result_correction.student_id = student.id');
        $query->innerJoin('subject', 'student_result_correction.subject_code = subject.code');
        
        if($dataArr || $addressArr){
            $query->innerJoin('course', 'course.code = student.course_code');
            $query->innerJoin('result_correction', 'result_correction.id = student_result_correction.result_correction_id');
        }
       
        
        $query->andWhere('student_result_correction.student_fee_id IS NOT NULL');
        
        if(!empty($this->from_date)){
            $fromDate = strtotime($this->from_date);
            $query->andWhere('student_result_correction.created_on >= :fromDate', [':fromDate' => $fromDate]);
        }
        
        if(!empty($this->to_date)){
            $toDate = strtotime($this->to_date);
            $query->andWhere('student_result_correction.created_on <= :toDate', [':toDate' => $toDate]);
        }
        
         if(!empty($this->approved_from_date)){
            //$query->innerJoin('student_activity', 'student_result_correction.id = student_activity.student_result_correction_id');
            $approvedFromDate = strtotime($this->approved_from_date);
            $query->andWhere('student_result_correction.created_on >= :approvedFromDate', [':approvedFromDate' => $approvedFromDate]);
            }
        
        if(!empty($this->approved_to_date)){
            $approvedToDate = strtotime($this->approved_to_date);
            $query->andWhere('student_result_correction.created_on <= :approvedToDate', [':approvedToDate' => $approvedToDate]);
            }
        
        if(!empty($this->request_year)){
            $query->andWhere(new \yii\db\Expression('FROM_UNIXTIME(student_result_correction.created_on,"%Y")').'= :createdAt', [':createdAt' =>$this->request_year]);
        }
        
        
        $query->andFilterWhere([
            'student.academic_year_code' => $this->academic_year_code,
            'student.course_code' => $this->course_code,
            'student.block_code' => $this->block_code,
            'subject.code' => $this->subject_code,
            'status' => $this->status,
            'student.enrollment_no' => $this->enrollment_no,
            'student.reference_no' => $this->reference_no,
            'student.application_status' => $this->application_status,
            'result_correction_id' => $this->result_correction_id,
            'student_id' => $this->student_id,
           //'student_result_correction.mapped_centre_code' =>$this->regional_code,     
           'student_result_correction.exam_year' => $this->exam_year,
           'student_result_correction.exam_block' => $this->exam_block,       
        ]);
        
        if($addressArr){
            $query->andWhere('student_result_correction.status =:status', [':status' => \common\models\StudentResultCorrection::STATUS_APPROVED]);
        }
        $userid = Yii::$app->user->id;
           
        if (Yii::$app->user->hasRCellStaffRole()) {   
            //$query->andWhere('student_result_correction.status =:status', [':status' => \common\models\StudentResultCorrection::STATUS_ASSIGNED]);
            $query->andWhere('student_result_correction.assigned_user_id =:assignedUserId', [':assignedUserId' => $userid]);
        }
        
          // Verifier Data Restrictions
        if (Yii::$app->user->hasResultCorrectionVeRole()) {
            $query->andWhere('student.regional_code =:regionalCode AND student.regional_code IS NOT NULL', [':regionalCode' => $this->regional_code]);
        }
        
        if (Yii::$app->user->hasSpotEvaluationCentreRole()) {       
            $query->andWhere('student_result_correction.mapped_centre_code IS NOT NULL');
            $query->andWhere('student_result_correction.mapped_centre_code =:mappedCode', [':mappedCode' => $this->regional_code]);
        }
         
        if (!empty($this->stream_code)) {
            if (strlen($this->stream_code) > 1) {
                $arr = str_split($this->stream_code);
                $streamCode = $arr[0];
                $blockCode = $arr[1];
                $query->andFilterWhere([
                    'student.stream_code' => $streamCode,
                    'student.block_code' => $this->stream_code
                ]);
            }
            else {
                $query->andFilterWhere(['student.stream_code' => $this->stream_code]);
            }
        }
        
        $query->andFilterWhere(['like', 'student_result_correction.request_id', $this->request_id]);
        $query->andFilterWhere(['like', 'student.name', $this->student_name]);
        
        
        //Regional Center filter for Admin & SubAdmin
        if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasDdEvaluationRole()) {
          if (!empty($this->regional_code)) {
              $query->andWhere('student.regional_code =:regionalCode', [':regionalCode' => $this->regional_code]);
          }
        }
 
        //print_r($query->createCommand()->getRawSql());exit;
        if($dataArr || $addressArr) {
            return $query->asArray()->all();
        }
       
        return $dataProvider;
    }

}
