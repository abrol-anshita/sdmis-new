<?php

namespace backend\models;

use common\models\caching\ModelCache;
use common\models\Subject;
use common\models\TmaDetail;
use Yii;
use yii\base\Model;

/**
 * Description of TmaDetailForm
 *
 * @author Jaspreet
 */
class TmaDetailForm extends Model
{
    public $id;
    public $subject_code;
    public $academic_year_code;
    public $status;
    public $question;
    public $max_marks;
    public $question_no;
    
    public $subjectTmaMaxMark;

    public function rules()
    {
        return [
            [['id', 'subject_code', 'academic_year_code', 'status', 'max_marks', 'question_no'], 'integer'],
            [['question'], 'safe'],
            [['employments', 'type'], 'safe'],
        ];
    }

    public function saveDetails($id)
    {
        $transaction = Yii::$app->db->beginTransaction();
        try {
            if($id !== NULL) {
                $tmaDetailmodel = TmaDetail::findById($id, [
                    'selfTableJoin' => 'innerJoin',
                    'selectCols' => ['selfTmaDetail.*'],
                    'resultCount' => ModelCache::RETURN_ALL,
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                ]);
    
                if ($tmaDetailmodel === NULL) {
                    throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
                }

                $question = $this->question;
                foreach ($tmaDetailmodel as $ques) {
                    $ques->academic_year_code = $this->academic_year_code;
                    $ques->subject_code = $this->subject_code;
                    $ques->question_no = $question[$ques['question_no']]['question_no'];
                    $ques->max_marks = $question[$ques['question_no']]['max_marks'];
                    $ques->status = $this->status;

                    if (!$ques->save()) {
                        $this->addError('name', \components\Helper::convertModelErrorsToString($ques->getErrors()));
                        return false;
                    }
                }
                
            }else{
                if (!empty($this->question)) {
                    $subjectModel = Subject::findByCode($this->subject_code,[
                        'selectCols' => ['tma_max_marks'],
                    ]);
                    $this->subjectTmaMaxMark = $subjectModel['tma_max_marks'];
    
                    $question = $this->question;
                    $totalMaxMarks = 0;
                    foreach ($question as $ques) {
                        $tmaDetailModel = new TmaDetail;
                        $tmaDetailModel->academic_year_code = $this->academic_year_code;
                        $tmaDetailModel->subject_code = $this->subject_code;
                        $tmaDetailModel->question_no = $ques['question_no'];
                        $tmaDetailModel->max_marks = $ques['max_marks'];
                        $tmaDetailModel->status = $this->status;
                        $tmaDetailModel->created_by = Yii::$app->user->id;
    
                        $totalMaxMarks += $tmaDetailModel->max_marks; 
                        if($this->subjectTmaMaxMark < $totalMaxMarks){
                            $this->addError('question', 'Sum of all Questions Marks cant be more than max marks('.$this->subjectTmaMaxMark.')');
                            return false;
                        }
    
                        if (!$tmaDetailModel->save()) {
                            $this->addErrors($tmaDetailModel->getErrors());
                            return false;
                        }
                    }
                }
            }
            
            $transaction->commit();

        } catch (\Exception $ex) {
            $transaction->rollBack();
            
            throw new \components\exceptions\AppException($ex->getMessage());
        }
        return true;
    }

    public function loadDetails($id)
    {
        if($id !== NULL) {
            $tmaDetailmodel = TmaDetail::findById($id, [
                'selfTableJoin' => 'innerJoin',
                'selectCols' => ['selfTmaDetail.*'],
                'resultCount' => ModelCache::RETURN_ALL,
            ]);

            if ($tmaDetailmodel === NULL) {
                throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
            }
            $this->academic_year_code = $tmaDetailmodel[0]['academic_year_code'];
            $this->subject_code = $tmaDetailmodel[0]['subject_code'];
            $this->status = $tmaDetailmodel[0]['status'];
            foreach ($tmaDetailmodel as $val) {
                $this->question[$val['question_no']]['question_no'] = $val['question_no'];
                $this->question[$val['question_no']]['max_marks'] = $val['max_marks'];
                
            }
            
        }

    }
 
}
