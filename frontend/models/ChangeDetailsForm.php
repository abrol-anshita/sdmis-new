<?php
namespace frontend\models;

use Yii;
use yii\base\Model;
use common\models\Student;

/**
 * ChangeDetailsForm
 */
class ChangeDetailsForm extends Model
{
    public $change_attribute;
    public $stream_code;
    public $block_code;


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['change_attribute'], 'required'],
            [['change_attribute', 'stream_code', 'block_code'], 'integer'],
            ['stream_code', 'required', 'when' => function ($model) {
                    return $model->change_attribute == \common\models\Eservice::CHANGE_STREAM;
                }, 'whenClient' => "function (attribute, value) {
                return $('#changedetailsform-change_attribute').val() == '33';
                }"
            ],
        ];
    }
}
