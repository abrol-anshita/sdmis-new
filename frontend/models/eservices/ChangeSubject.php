<?php
namespace frontend\models\eservices;

use Yii;
use yii\base\Model;
use common\models\User;

/**
 * Locate Study Center form
 */
class ChangeSubject extends Model
{
    public $subjects;
    public $previous_subject;
    public $new_subject;
    public $study_center_id;
    public $correction_type;


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['study_center_country', 'study_center_state', 'study_center_district', 'study_center_id', 'correction_type'], 'integer'],
            
        ];
    }
    
}
