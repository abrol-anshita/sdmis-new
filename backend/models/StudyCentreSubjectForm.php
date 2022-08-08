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
    public $created_by;

    protected $subjectAdded = [];
    

    public function rules()
    {
        return [
            [['study_center_id', ], 'required'],
            [['guid'], 'string', 'max' => 40],
            [['id','created_by'], 'integer'],
            [['subject_code'], 'safe'],
            
            
        ];
    }

    public function saveDetails()
    {
        $transaction = Yii::$app->db->beginTransaction();
         try {

            $subjectCodeLimit  = 3;
            if (!empty($this->subject_code)) {
               
                $subjectAdded = $this->subjectAdded;
                foreach ($this->subject_code as $courseCode => $selectedSubjects) {
                    if(empty($selectedSubjects)){
                        continue;
                    }

                    if((count($selectedSubjects) > $subjectCodeLimit || (isset($subjectAdded[$courseCode]) && count($subjectAdded[$courseCode]) > $subjectCodeLimit)) ){
                        $this->subject_code[$courseCode] = $subjectAdded[$courseCode];
                        throw new \components\exceptions\AppException('Maxiumum '.$subjectCodeLimit.' subjects allowed.');
                    }
                    foreach ($selectedSubjects as $subjectCode) {
                        if (isset($subjectAdded[$courseCode]) && in_array($subjectCode, $subjectAdded[$courseCode])) {
                            continue;
                        }
    
                        if (!is_numeric($subjectCode) || empty(trim($subjectCode))) {
                            $this->addError('subject_code['.$courseCode.']', 'Invalid subject');
                            return FALSE;
                        }
    
                        $subjectsModel = new StudyCentreSubject;
                        $subjectsModel->subject_code = $subjectCode;
                        $subjectsModel->study_center_id = $this->study_center_id;
                        
                        if (!$subjectsModel->save()) {
                            $this->addError('subject_code['.$courseCode.']', \components\Helper::convertModelErrorsToString($subjectsModel->getErrors()));
                            return false;
                        }                      
                    }
                }
            } else {
                $this->addError('subject_code['.$courseCode.']', 'Subject is required.');
                return false;
            }
            
            $transaction->commit();

        } catch (\Exception $ex) {
            $transaction->rollBack();
            $this->addError('subject_code['.$courseCode.']', $ex->getMessage());
            return false;
            // throw new \components\exceptions\AppException($ex->getMessage());
        }
        return true;
    }

    public function loadSubjectDetails()
    {
        if (empty($this->study_center_id)) {
            throw new \components\exceptions\AppException('Invalid id');
        }
       
        $subjects = StudyCentreSubject::findByStudyCenterId($this->study_center_id, [
            'selectCols' => [
                'study_centre_subject.*',
                'subject.course_code'
            ],
            'joinWithSubject' => 'leftJoin',
            'resultCount' => ModelCache::RETURN_ALL, 
            'isActive' => 1
        ]);

        if (!empty($subjects)) {
            $subjectCodes = \yii\helpers\ArrayHelper::map($subjects,'subject_code','subject_code','course_code');
            foreach($subjectCodes as $courseCode => $data){
                $values = array_values($data); 
                $this->subject_code[$courseCode] = $values;
                $this->subjectAdded[$courseCode] = $values;
            }
        }
    }


}
