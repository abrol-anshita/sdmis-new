<?php
namespace frontend\models\eservices;

use Yii;
use yii\base\Model;
use common\models\User;

/**
 * Change Subject form
 */
class RemoveSubject extends Model
{
    public $remove_subject;


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['remove_subject'], 'integer'],
            
            
        ];
    }
    
}

