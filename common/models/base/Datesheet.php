<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "datesheet".
 *
 * @property string $parent_cent_no
 * @property string $sub_cent_no
 * @property string $subject
 * @property string $date
 */
class Datesheet extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'datesheet';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['date'], 'safe'],
            [['parent_cent_no', 'sub_cent_no'], 'string', 'max' => 5],
            [['subject'], 'string', 'max' => 3],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'parent_cent_no' => 'Parent Cent No',
            'sub_cent_no' => 'Sub Cent No',
            'subject' => 'Subject',
            'date' => 'Date',
        ];
    }
}
