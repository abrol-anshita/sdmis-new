<?php
namespace backend\models;

use Yii;
use yii\base\Model;
use common\models\User;

/**
 * Change Subject form
 */
class StudentResultForm extends Model
{
    public $result;
    public $talent1;
    public $talent2;
    public $subjects;
    public $virtue1;
    public $virtue2;
    public $virtue3;
    public $other_talent1;
    public $other_talent2;


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['result'], 'required'],
                      
        ];
    }
    
}
