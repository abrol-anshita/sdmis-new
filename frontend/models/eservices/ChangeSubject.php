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
    public $previous_subject;
    public $new_subject;


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['previous_subject', 'new_subject'], 'integer'],
            [['previous_subject', 'new_subject'], 'required'],
            
        ];
    }
    
}
