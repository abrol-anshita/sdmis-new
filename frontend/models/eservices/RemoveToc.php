<?php
namespace frontend\models\eservices;

use Yii;
use yii\base\Model;
use common\models\User;

/**
 * Change Subject form
 */
class RemoveToc extends Model
{
    public $previous_subject;
    public $remove_subject;


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['previous_subject', 'remove_subject'], 'integer'],
            [['previous_subject', 'remove_subject'], 'required'],
            
        ];
    }
    
}



