<?php
namespace frontend\models\eservices;

use Yii;
use yii\base\Model;
use common\models\User;

/**
 * Change Subject form
 */
class ChangeCourse extends Model
{
    public $previous_course;
    public $change_course;


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['previous_course', 'change_course'], 'integer'],
            [['previous_course', 'change_course'], 'required'],
            
        ];
    }
    
}






