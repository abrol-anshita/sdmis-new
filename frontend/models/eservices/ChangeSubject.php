<?php
namespace frontend\models\eservices;

use Yii;
use yii\base\Model;
use common\models\User;

/**
 * Change Subject form
 */
class ChangeSubject extends Model
{
    public $subjects;
    public $previous_subject;
    public $new_subject;
    public $correction_type;


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['previous_subject', 'new_subject'], 'integer'],
            
        ];
    }
    
}
