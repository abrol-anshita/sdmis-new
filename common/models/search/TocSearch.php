<?php

namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\StudentPreviousSubject;
use common\models\StudentDocument;
use common\models\Student;
use common\models\StudentSubject;
use common\models\Stream;
use common\models\AcademicYear;

/**
 * Description of TocSearch
 *
 * @author Nitish
 */
class TocSearch extends Model
{

    public $academic_year_code;
    public $stream_code;
    public $block_code;
    public $regional_code;
    public $enrollment_no;
    public $reference_no;
    public $course_code;
    public $subject_code;
    public $status;
    public $marksheet_status;
    public $eservice_id;
    public $blank_grid;

    public function rules()
    {
        return [
            [['academic_year_code', 'stream_code', 'block_code', 'regional_code', 'course_code', 'subject_code', 'status', 
                'marksheet_status', 'eservice_id', 'blank_grid'], 'integer'],
            [['enrollment_no', 'reference_no'], 'string']
        ];
    }
    
     public function behaviors()
    {
        return [
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['reference_no']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'reference_no' => 'cleanEncodeUTF8'
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'reference_no' => 'cleanEncodeUTF8'
                    ]
                ]
            ]
        ];
    }
    
    public function search($params = [], $print = false)
    {
               
        $query = StudentPreviousSubject::find()
                ->select([
                    'student_previous_subject.*',
                    'media.cdn_path cdn_path',
                    'student.reference_no reference_no',
                    'student.enrollment_no enrollment_no',
                    'student.marksheet_received marksheet_received'
                ])->where('student_previous_subject.is_transfer_of_credit =:isToc', [':isToc' => StudentPreviousSubject::IS_TOC_YES]);
        $query->innerJoin('student', 'student.id = student_previous_subject.student_id');
        $query->innerJoin('student_document', 'student_document.student_id = student.id');
        $query->innerJoin('media', 'media.id = student_document.media_id');
        $query->andWhere('student_document.type =:type', [':type' => StudentDocument::PREV_CERTIFICATE]);
        $query->andWhere('student.application_status =:applicationStatus', [':applicationStatus' => Student::APPLICATION_STATUS_APPROVED]);
        
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ],
            'sort' => [
                'attributes' => [
                    'reference_no', 'enrollment_no', 'subject_code',
                    'reference_no' => [
                        'asc' => ['student.reference_no' => SORT_ASC],
                        'desc' => ['student.reference_no' => SORT_DESC],
                    ],
                    'enrollment_no' => [
                        'asc' => ['student.enrollment_no' => SORT_ASC],
                        'desc' => ['student.enrollment_no' => SORT_DESC],
                    ]
                ]
            ]
        ]);
        $this->load($params);
        
        if (!$this->validate()) {
            return $dataProvider;
        }
        
        if(!empty($this->block_code)){
            $this->stream_code = substr($this->block_code, 0, 1);
        }
        $query->andFilterWhere([
            'student.academic_year_code'=> $this->academic_year_code,
            'student.stream_code'=> $this->stream_code,
            'student.block_code'=> $this->block_code,
            'student.regional_code'=> $this->regional_code,
            'student.course_code'=> $this->course_code,
            'student.marksheet_received'=> $this->marksheet_status,
            'student_previous_subject.subject_code'=> $this->subject_code,
            'student.enrollment_no'=> $this->enrollment_no,
            'student.reference_no'=> $this->reference_no,
            'student_previous_subject.transfer_of_credit_status'=> $this->status,
        ]);
        
        if(Yii::$app->user->hasMakerRole()){
            $query->andWhere(['IN','student_previous_subject.transfer_of_credit_status', array_keys(StudentSubject::getMakerTocStatus())]);
            $query->andWhere(['IN','student.stream_code', [Stream::STREAM_1CODE, Stream::STREAM_2CODE, Stream::STREAM_5CODE]]);
        }
        if(Yii::$app->user->hasJDSSSRole()){
            $query->andWhere(['IN','student_previous_subject.transfer_of_credit_status', array_keys(StudentSubject::getJDSSSTocStatus())]);
        }
        
        if (Yii::$app->user->hasOnDemandMakerRole()) {
            $query->andWhere(['IN','student_previous_subject.transfer_of_credit_status', array_keys(StudentSubject::getMakerTocStatus())]);
            $query->andWhere('student.stream_code >=:streamCode', [':streamCode' => Stream::STREAM_3CODE]);
        }
        
        if(!empty($this->eservice_id)){
            $query->innerJoin('student_eservice', 'student_eservice.student_id = student.id');
            $query->andWhere('student_eservice.eservice_id = :eserviceId', [':eserviceId' => $this->eservice_id]);
        }
        
        if($print){
            return $query->asArray()->all();
        }
        if($this->blank_grid){
            $query->andWhere('student.academic_year_code =:academicYearCode', [':academicYearCode' => AcademicYear::ACADEMIC_YEAR_2001]);
        }
        return $dataProvider;
    }

}
