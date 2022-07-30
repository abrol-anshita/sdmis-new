<?php

namespace backend\models;

use common\models\caching\ModelCache;
use common\models\StudyCentreSubject;
use Yii;
use yii\base\Model;

/**
 * Description of StudyCentreSubjectForm
 *
 * @author Jaspreet
 */
class StudyCentreSubjectForm extends Model
{
    public $id;
    public $guid;
    public $subject_code;
    public $study_center_id;
    public $subjects;

    

    public function rules()
    {
        return [
            [['study_center_id', ], 'required'],
            
            [['guid'], 'string', 'max' => 40],
            [['id'], 'integer'],
            
            [['subjects'], 'safe'],
            
            
        ];
    }

    public function loadSubjectDetail($subjectModel)
    {
        if (empty($subjectModel)) {
            throw new \components\exceptions\AppException('Invalid id');
        }
       
        
        
        $subjects = SubjectExpertDetail::findBySubjectExpertId($subjectModel->id, ['resultCount' => ModelCache::RETURN_ALL, 'isActive' => true]);
        if (!empty($subjects)) {
            $subjectCodes = array_column($subjects, 'subject_code');
            // print_r($subjects);die;
            $subjectCodeStrArr = \common\models\Subject::getSubjectExpertDropdown(null, ['code' => $subjectCodes]);
            $this->subjects = [];
            foreach($subjectCodeStrArr as $subjectCodeStr => $subjectName) {
                
                $subjectCodeArr = explode('|', $subjectCodeStr);
                $subjectCodes = [];
                foreach($subjectCodeArr as $subjectCode) {
                    $subjectCodeCourseArr = explode('-', $subjectCode);
                    $subjectCodes[$subjectCodeCourseArr[0]] = $subjectCodeCourseArr[1];
                }
                
                $this->subjects[] = [
                    'subject_name' => $subjectName,
                    'subject_code' => $subjectCodes,
                    
                ];
            }            
            // die;
            // $this->subjects = $subjects;
        }
        // echo '<pre>'; print_r($subjects);die;
    }


}
