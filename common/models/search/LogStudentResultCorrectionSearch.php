<?php
namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Description of LogStudentResultCorrectionSearch
 *
 * @author Gaurvi Jain
 */
class LogStudentResultCorrectionSearch extends \common\models\LogStudentResultCorrection
{
    public $device_type;
    public $ip_address;
    public $useragent;
    public $created_on;
    public $from_date;
    public $to_date;
    public $student_result_correction_id;
    public $application_status;
    public $user_by;
    public $role_id;
    public $reference_no;
    public $enrollment_no;
    public $application_type;
    public $academic_year_code;
    public $stream_code;
    public $block_code;
    public $regional_center_code;
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['device_type', 'ip_address', 'useragent', 'created_on', 'reference_no', 'enrollment_no', 'from_date', 'to_date', 'application_type'], 'string'],
            [['student_result_correction_id', 'application_status', 'user_by', 'academic_year_code', 'stream_code', 'block_code', 'regional_center_code', 'role_id'], 'integer'],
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
        $query = \common\models\LogStudentResultCorrection::find();
        $query->innerJoin('student_result_correction', 'log_student_result_correction.student_result_correction_id = student_result_correction.id');
        
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ]
        ]);

        $this->load($params);
        
        $query->andFilterWhere([
            'student_result_correction_id' => $this->student_result_correction_id,
            'application_status' => $this->application_status,
            'application_type' => $this->application_type,
            'user_by' => $this->user_by,
            'device_type' => $this->device_type,
            'useragent' => $this->useragent
        ]);
        $query->andFilterWhere(['like', 'ip_address', $this->ip_address]);
        
        if(!empty($this->reference_no)){
            $query->andWhere('student.reference_no = :referenceNo', [':referenceNo' => $this->reference_no]);
        }
        if(!empty($this->academic_year_code)){
            $query->andWhere('student.academic_year_code = :academicYearCode', [':academicYearCode' => $this->academic_year_code]);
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
        if(!empty($this->regional_center_code)){
            $query->andWhere('student.regional_code = :regionalCenterCode', [':regionalCenterCode' => $this->regional_center_code]);
        }
        
        if(!empty($this->student_result_correction_id)){
            $query->andWhere('log_student_result_correction.student_result_correction_id = :studentResultCorrectionId', [':studentResultCorrectionId' => $this->student_result_correction_id]);
        }
        
        if(!empty($this->enrollment_no)){
            $query->andWhere('student.enrollment_no = :enrollmentNo', [':enrollmentNo' => $this->enrollment_no]);
        }
        
        if(!empty($this->from_date)){
            $fromDate = strtotime($this->from_date);
            $query->andWhere('log_student_result_correction.created_on >= :fromDate', [':fromDate' => $fromDate]);
        }
        
        if(!empty($this->to_date)){
            $toDate = strtotime($this->to_date);
            $query->andWhere('log_student_result_correction.created_on <= :toDate', [':toDate' => $toDate]);
        }
        return $dataProvider;
    }
    
    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return Array
     */
    public function searchUserActivity($params)
    {
        $this->load($params);
        $queryParams = [
            'existingLearner' => \common\models\Student::IS_EXISTING_LEARNER_NO,
            'applicationType' => $this->application_type,
        ];
        if(!empty($this->from_date)){
            $queryParams['fromDate'] = $this->from_date;
        }
        if(!empty($this->to_date)){
            $queryParams['toDate'] = $this->to_date;
        }
        if(!empty($this->academic_year_code)){
            $queryParams['academicYearCode'] = $this->academic_year_code;
        }
        if(!empty($this->regional_center_code)){
            $queryParams['regionalCenterCode'] = $this->regional_center_code;
        }
        if(!empty($this->reference_no)){
            $queryParams['referenceNo'] = $this->reference_no;
        }
        if(!empty($this->enrollment_no)){
            $queryParams['enrollmentNo'] = $this->enrollment_no;
        }
        if(!empty($this->application_status)){
            $queryParams['applicationStatus'] = $this->application_status;
        }
        if(!empty($this->user_by)){
            $queryParams['userBy'] = $this->user_by;
        }
        if(!empty($this->role_id)){
            $queryParams['roleId'] = $this->role_id;
        }
        if(!empty($this->device_type)){
            $queryParams['deviceType'] = $this->device_type;
        }
        if (!empty($this->stream_code)) {
            if (strlen($this->stream_code) > 1) {
                $arr = str_split($this->stream_code);
                $queryParams['streamCode'] = $arr[0];
                $queryParams['blockCode'] = $this->stream_code;
            }
            else {
                $queryParams['streamCode'] = $this->stream_code;
            }
        }

        $records = \common\models\LogStudentResultCorrection::getUserActivityData($queryParams);

        return $records;
    }
}
