<?php
namespace common\models\search;

use Yii;
use yii\base\Model;
use \common\models\ExamStudentSubjectSummative;
use common\models\ExamStudyCentrePractical;
use common\models\Block;
use common\models\Stream;
use common\models\Course;
use common\models\ExamOnDemandPractical;

/**
 * Description of AcademicYearSearch
 *
 * @author Pawan Kumar
 */
class SummativeAssessmentSearch extends Model
{
    public $subject_code;
    // public $stream_code;
    public $course_code;
    public $exam_year;
    public $exam_block;
    public $attendance_type;
    public $is_download_format = 0;
    public $is_download_data = 0;
    public $is_freeze = 0;
    public $freeze_state = 0;
    public $study_centre_id;
    public $regional_code;
    // public $assessment_type = ExamStudyCentrePractical::TYPE_SUBMITIVE;
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['subject_code','course_code','study_centre_id'], 'required'],
            [['regional_code','study_centre_id','course_code','exam_year','exam_block','subject_code','is_download_format','is_download_data','is_freeze','assessment_type'], 'integer'], // 'stream_code',
            [['attendance_type'], 'string'],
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
        $this->load($params);
        // print_r($this); die;
        if(!isset($this->subject_code) || empty($this->subject_code)) {
            $pages = new \yii\data\Pagination(['totalCount' => 0, 'pageSize' => 1]);
            return ['records' => [], 'pages' => $pages ,'isDownloadFormat' => 0,'isDownloadData' => 0,'freezeState' => $this->freeze_state];
        }
        
        
            //Filters
            $queryParams = [];
            if(!empty($this->study_centre_id)) {
                $studyCentreId = [];
                $queryParams['examCenterCode'] =  $this->study_centre_id;
            }
            if(!empty($this->course_code)) {
                $queryParams['courseCode'] =  $this->course_code;
            }
            // if(!empty($this->stream_code)) {
            //     $queryParams['streamCode'] =  $this->stream_code;
            // }
            if(!empty($this->attendance_type)) {
                $queryParams['attendanceType'] =  $this->attendance_type;
            }   
            $activeBlockDate = Block::getActiveBlockDate(Stream::STREAM_3CODE);

            if($this->course_code == Course::SECONDARY){
                $activeBlockDate = Block::getActiveBlockDate(Stream::STREAM_3CODE);
            }else{
                $activeBlockDate = Block::getActiveBlockDate(Stream::STREAM_4CODE);
            }   

            $queryParams['academicYearCode'] = empty($this->exam_year) ? $activeBlockDate['academic_year_code'] : $this->exam_year;
            $queryParams['blockCode'] = empty($this->exam_block) ? $activeBlockDate['block_code']: $this->exam_block;
            $queryParams['subjectIsPractical'] = 1;
            $queryParams['confirmFromDate'] = $activeBlockDate['ondemand_practical_start_date'];
            $queryParams['confirmToDate'] = $activeBlockDate['ondemand_practical_end_date'];

            //Pagination
            $students = ExamOnDemandPractical::getSummativeStudentList($this->subject_code,\yii\helpers\ArrayHelper::merge($queryParams,['pagination' => TRUE]));
            $pages = new \yii\data\Pagination(['totalCount' => $students->count(), 'pageSize' =>  \Yii::$app->params['paginationLimit']]);

            $extraParams = ($this->is_download_format == 1 || $this->is_download_data == 1 ) ? []: ['offset' => $pages->offset,'limit'=> $pages->limit];

            $query = ExamOnDemandPractical::getSummativeStudentList($this->subject_code, \yii\helpers\ArrayHelper::merge($queryParams,$extraParams));
            $studentData= ExamOnDemandPractical::addSummativeData($query,$queryParams); 
            // echo'<pre>'; print_r($studentData);die;
            $studentData['headerData']['assessment_centre_id'] = $this->study_centre_id;

            return [
                'records' => $studentData,
                'pages' => $pages,
                'isDownloadFormat' => $this->is_download_format,
                'isDownloadData' => $this->is_download_data,
                'freezeState' => $this->freeze_state
            ];
        // }
        
    }
    
    public function getDataWithStream($studentData)
    {
        $totalRecords = [];
        if($studentData != NULL){
            foreach($studentData['recordData'] as $key => $data){
                $formativeRecords = \common\models\ExamStudentSubjectFormative::findByEnrollmentNo($data['enrollment_no'], [
                    'subjectCode' => $data['subject_code'],
                    'joinExamStudentFormative' => true,
                    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
                ]);
                
                if(!empty($formativeRecords)){
                    $formativeRecords = \yii\helpers\ArrayHelper::map($formativeRecords, 'formative_sequence', 'formative_marks');
                }
                $data['formativeRecords'] = !empty($formativeRecords) ? $formativeRecords : [];
                if($data['stream_code'] == 1){
                    $totalRecords['stream1']['headerData'] = $studentData['headerData'];
                    $totalRecords['stream1']['recordData'][$key] = $data;
                }else{
                    $totalRecords['stream2']['headerData'] = $studentData['headerData'];
                    $totalRecords['stream2']['recordData'][$key] = $data;
                }
            }
        }
        return $totalRecords;
    }
   
}
