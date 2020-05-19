<?php

namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\StudentSubject;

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
    public $course_code;
    public $subject_code;
    public $status;

    public function rules()
    {
        return [
            [['academic_year_code', 'stream_code', 'block_code', 'regional_code', 'course_code', 'subject_code', 'status'], 'integer'],
            [['enrollment_no'], 'string']
        ];
    }

    public function search($params = [], $print = false)
    {
        $this->load($params);
        
        $query = StudentSubject::find();
//                ->where('student_subject.is_transfer_of_credit =:isToc', [
//            ':isToc' => StudentSubject::IS_TOC_YES
//        ]);
        $query->innerJoin('student', 'student.id = student_subject.student_id');
        
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ],
        ]);
        
        
        $query->andFilterWhere([
            'student.academic_year_code'=> $this->academic_year_code,
            'student.regional_code'=> $this->regional_code,
            'student.stream_code'=> $this->stream_code,
            'student.block_code'=> $this->block_code,
            'student.regional_code'=> $this->regional_code,
            'student.course_code'=> $this->course_code,
            'student_subject.subject_code'=> $this->subject_code,
            'student.enrollment_no'=> $this->enrollment_no,
            'student_subject.status'=> $this->status,
        ]);
        
        $query->orderBy([
            'student.created_on' => SORT_DESC,
            'student.academic_year_code' => SORT_ASC,
            'student.regional_code' => SORT_ASC,
            'student.stream_code' => SORT_ASC,
            'student.block_code' => SORT_ASC,
            'student_subject.subject_code' => SORT_ASC
        ]);
        
        if($print){
            return $query->asArray()->all();
        }
        
        return $dataProvider;
    }

}
