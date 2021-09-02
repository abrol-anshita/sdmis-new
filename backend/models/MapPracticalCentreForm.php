<?php

namespace backend\models;

use common\models\Block;
use common\models\caching\ModelCache;
use Yii;
use common\models\ExamCentrePractical;
use common\models\ExamOnDemand;
use yii\base\Model;

class MapPracticalCentreForm extends Model
{
    public $course;
    public $subject_code;
    public $student;
    public $examCentreCode;
    public $examPracticalCenterCode;
    public $date;

    public function rules()
    {
        return [
            [['subject_code', 'examCentreCode', 'course'], 'integer'],
            [['student', 'examPracticalCenterCode', 'date'], 'safe'],
            [['subject_code', 'examCentreCode', 'student', 'examPracticalCenterCode'], 'required']
        ];
    }

    public function save()
    {
        if(empty($this->course) || empty($this->subject_code) || empty($this->student) || empty($this->examCentreCode) || empty($this->examPracticalCenterCode) || empty($this->date)){
            return false;
        }

        $activeBlockDate = Block::getActiveBlockDate($this->course);

        $queryParams = [
            'academicYearCode' => $activeBlockDate['academic_year_code'],
                'blockCode' => $activeBlockDate['block_code'],
                'subjectCode' => $this->subject_code,
                'resultCount' =>ModelCache::RETURN_ALL,
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ];

        if(is_array($this->student)){
            $queryParams['inStudentId'] = $this->student;
        }

        $examOnDemandData = ExamOnDemand::findByExamCenterCode($this->examCentreCode, $queryParams);
        if(!empty($examOnDemandData)){
            foreach($examOnDemandData as $examOnDemand){
                $examOnDemand->practical_centre_code = $this->examPracticalCenterCode;
                $examOnDemand->practical_date = date('Y-m-d', strtotime($this->date));

                if(!$examOnDemand->save(true, ['practical_centre_code', 'practical_date']))
                {
                    echo $examOnDemand->getErrors(); 
                }
            }
        }

        return true;
    }
} 