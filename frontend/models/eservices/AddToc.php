<?php
namespace frontend\models\eservices;

use Yii;
use yii\base\Model;
use common\models\User;

/**
 * Change Subject form
 */
class AddToc extends Model
{
    public $previous_subject;
    public $previous_board;
    public $previous_passing_year;
    public $previous_roll_number;
    public $previous_other_subject;
    public $previous_theory;
    public $previous_practical;
    public $is_toc;
    public $supporting_document;
    


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['previous_subject'], 'integer'],
            [['previous_theory'], 'required'],
            [['previous_theory', 'previous_practical'], 'integer'],
            [['previous_board', 'previous_passing_year', 'previous_roll_number'], 'required'],
            [['supporting_document'],
                'file', 'extensions' => ['png', 'jpg', 'jpeg', 'gif'], 'maxSize' => 1024 * 1024],
            
        ];
    }
    
     public static function getYear($limit = NULL) {
        $year = (int) date('Y');
        $data = [];
        do {
            $data[$year] = $year;
            $year--;
        } while ($year != 1959);
        return $data;
    }
    
     public function validateTOCSubject() {
        $board = \common\models\Board::findByCode($this->previous_board);
        $eligibleForToc = false;
        $tocCount = [];
        $mainSubjectCount = [];
        if (empty($board)) {
            throw new \components\exceptions\AppException('Board can\'t be empty');
        }
       
        $diff = date('Y') - $this->previous_passing_year;
        if ($diff == 0) {
            $eligibleForToc = true;
        } elseif ($diff < $board['toc_min_year_limit']) {
            $eligibleForToc = true;
        } elseif ($diff >= $board['toc_min_year_limit'] && $diff < $board['toc_max_year_limit']) {
            $eligibleForToc = true;
        } else {
            $eligibleForToc = false;
        }
        if (!$eligibleForToc) {
            throw new \components\exceptions\AppException('You are not eligible for TOC');
        }
        //print_r($this->previous_subject);exit;
        if(!empty($this->previous_subject)){
            $result = $this->_checkIsPractical($this->previous_subject);
            if($result && empty($this->previous_practical)){
                 throw new \components\exceptions\AppException('Please fill Practical marks for Practical TOC Subject '
                         . \common\models\Subject::getName($this->previous_subject));
            }
        }

        return true;
    }
    
    private function _checkIsPractical($subjectCode = NULL)
    {
        $subjectDetail = \common\models\Subject::findByCode($subjectCode);
        if(empty($subjectDetail)){
            return false;
        }
        if(!empty($subjectDetail) && $subjectDetail['is_practical'] == 1){
            return true;
        }
        return false;
    }
    
}
