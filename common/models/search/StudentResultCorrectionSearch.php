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

    public $status;
    public $from_date;
    public $to_date;
    public $regional_code;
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
    
    
    public $approved = FALSE;
    
    /**
     * * @inheritdoc
     */
    public function rules() {
        return [
            [['eservice_id', 'status', 'academic_year_code', 'stream_code', 'block_code', 'course_code', 'request_year', 'regional_code', 'result_status', 'application_status', ], 'integer'],
            [['created_on', 'request_id','from_date', 'to_date','approved_from_date', 'approved_to_date'], 'safe'],
            [['reference_no', 'enrollment_no', 'student_name'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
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
        //$mmlist = array_keys(Eservice::getMMList());
        //print_r($mmlist);exit;
        $query = StudentResultCorrection::find();

        if($dataArr){
            $query->select('result_correction.title, student.academic_year_code, student.name, course.name as course_name, student.enrollment_no, '
                    . 'student.reference_no, FROM_UNIXTIME(student_result_correction.created_on), student_result_correction.request_id, '
                    . 'student_result_correction.previous_details, student_result_correction.updated_details, '
                    . 'CASE WHEN(student_result_correction.status = 1) THEN "Approved" '
                    . 'WHEN(student_result_correction.status = 2) THEN "Rejected" '
                    .'WHEN(student_result_correction.status = 3) THEN "Verified" '
                    .'WHEN(student_result_correction.status = 4) THEN "ReVerified" '
                    .'WHEN(student_result_correction.status = 5) THEN "Final Verified" '
                    .'WHEN(student_result_correction.status = 6) THEN "Forwarded to SSS" '
                    .'WHEN(student_result_correction.status = 7) THEN "Forwarded to Eval Verifier" '
                    .'WHEN(student_result_correction.status = 8) THEN "Forwarded to Eval Approver" '
                    .'WHEN(student_result_correction.status = 10) THEN "Marked Master Name exists" '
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
       
        $query->innerJoin('student', 'student_result_correction.student_id = student.id');
        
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
           // $query->andWhere('student_activity.created_on >= :approvedFromDate', [':approvedFromDate' => $approvedFromDate]);
           // $query->andWhere('student_activity.application_status =:applicationStatus', [':applicationStatus' => \common\models\StudentEservice::STATUS_APPROVED]);
            $query->andWhere('student_result_correction.status =:status', [':status' => StudentResultCorrection::STATUS_APPROVED]);
        }
        
        if(!empty($this->approved_to_date)){
            $approvedToDate = strtotime($this->approved_to_date);
            //$query->andWhere('student_activity.created_on <= :approvedToDate', [':approvedToDate' => $approvedToDate]);
            //$query->andWhere('student_activity.application_status =:applicationStatus', [':applicationStatus' => \common\models\StudentEservice::STATUS_APPROVED]);
            $query->andWhere('student_result_correction.status =:status', [':status' => StudentResultCorrection::STATUS_APPROVED]);
        }
        
        if(!empty($this->request_year)){
            $query->andWhere(new \yii\db\Expression('FROM_UNIXTIME(student_result_correction.created_on,"%Y")').'= :createdAt', [':createdAt' =>$this->request_year]);
        }
        
        if(!empty($this->result_status)){
            if($this->result_status == Student::IS_RESULT_ATTEMPTED){
                 $query->andWhere(['IN', 'student.is_result', [Student::IS_RESULT_ATTEMPTED, Student::IS_RESULT_FAIL_ATTEMPTED, Student::IS_RESULT_PASS_ATTEMPTED]]);
            }else{
                 $query->andWhere(['NOT IN', 'student.is_result', [Student::IS_RESULT_ATTEMPTED, Student::IS_RESULT_FAIL_ATTEMPTED, Student::IS_RESULT_PASS_ATTEMPTED]]);
            }
        }
        
        if(!empty($this->result_declared)){
            if($this->result_declared == Student::RESULT_NOT_DECLARED){
                 $query->andWhere(['IN', 'student.is_result', [Student::IS_RESULT_BLOCKED_NO]]);
            }else{
                 $query->andWhere(['NOT IN', 'student.is_result', [Student::IS_RESULT_BLOCKED_NO]]);
            }
        }
        
        $query->andFilterWhere([
            'student.academic_year_code' => $this->academic_year_code,
            'student.course_code' => $this->course_code,
            'student.block_code' => $this->block_code,
            'status' => $this->status,
            'student.enrollment_no' => $this->enrollment_no,
            'student.reference_no' => $this->reference_no,
            'student.application_status' => $this->application_status,
            'result_correction_id' => $this->result_correction_id,
            'student_id' => $this->student_id,
            
        ]);
        
        if($addressArr){
            $query->andWhere('student_result_correction.status =:status', [':status' => StudentResultCorrection::STATUS_APPROVED]);
           // $query->andWhere('student_result_correction.delivery_mode =:deliveryMode', [':deliveryMode' => Eservice::DELIVERY_BY_POST]);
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
        if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()) {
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
