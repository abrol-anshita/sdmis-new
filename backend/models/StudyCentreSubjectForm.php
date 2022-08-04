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
                if(!empty($this->subject_code) && (count($this->subject_code) > $subjectCodeLimit || count($subjectAdded) > $subjectCodeLimit)){
                    $this->subject_code = $subjectAdded;
                    throw new \components\exceptions\AppException('Maxiumum 3 subjects allowed.');
                }
                foreach ($this->subject_code as $subjectCode) {
                    if (in_array($subjectCode, $subjectAdded)) {
                        continue;
                    }

                    if (!is_numeric($subjectCode) || empty(trim($subjectCode))) {
                        $this->addError('subject_code', 'Invalid subject');
                        return FALSE;
                    }

                    $subjectsModel = new StudyCentreSubject;
                    $subjectsModel->subject_code = $subjectCode;
                    $subjectsModel->study_center_id = $this->study_center_id;
                    
                    if (!$subjectsModel->save()) {
                        $this->addError('subject_code', \components\Helper::convertModelErrorsToString($subjectsModel->getErrors()));
                        return false;
                    }                      
                }
            } else {
                $this->addError('subject_code', 'Subject is required.');
                return false;
            }
            
            $transaction->commit();

        } catch (\Exception $ex) {
            $transaction->rollBack();
            $this->addError('subject_code', $ex->getMessage());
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
            'resultCount' => ModelCache::RETURN_ALL, 
            'isActive' => 1
        ]);

        if (!empty($subjects)) {
            $subjectCodes = array_column($subjects, 'subject_code');
            $this->subject_code = $this->subjectAdded = $subjectCodes;
        }
    }


}
