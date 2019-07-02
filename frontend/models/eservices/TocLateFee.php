<?php
namespace frontend\models\eservices;

use Yii;
use yii\base\Model;
use common\models\User;

/**
 * Change Subject form
 */
class TocLateFee extends Model
{
    public $previous_subject;


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            //[['previous_subject'], 'integer'],
            //[['previous_subject'], 'required'],
            
        ];
    }
    
}
