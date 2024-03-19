<?php

namespace result\models\base;

use Yii;

/**
 * This is the model class for table "result_pla".
 *
 * @property string $mhtno
 * @property string $state
 * @property string $distt
 * @property string $roll
 * @property string $name
 * @property string $mname
 * @property string $fname
 * @property string $age
 * @property string $exam_date
 * @property string $mrk_read
 * @property string $mrk_write
 * @property string $mrk_numer
 * @property string $mrk_total
 * @property string $result
 * @property string $date_dec
 */
class ResultPla extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'result_pla';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['mhtno', 'state', 'distt', 'roll', 'name', 'mname', 'fname', 'age', 'exam_date', 'mrk_read', 'mrk_write', 'mrk_numer', 'mrk_total', 'result', 'date_dec'], 'required'],
            [['mhtno'], 'string', 'max' => 9],
            [['state', 'distt'], 'string', 'max' => 30],
            [['roll'], 'string', 'max' => 14],
            [['name', 'mname', 'fname'], 'string', 'max' => 70],
            [['age', 'mrk_total'], 'string', 'max' => 3],
            [['exam_date', 'date_dec'], 'string', 'max' => 10],
            [['mrk_read', 'mrk_write', 'mrk_numer'], 'string', 'max' => 2],
            [['result'], 'string', 'max' => 20],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'mhtno' => 'Mhtno',
            'state' => 'State',
            'distt' => 'Distt',
            'roll' => 'Roll',
            'name' => 'Name',
            'mname' => 'Mname',
            'fname' => 'Fname',
            'age' => 'Age',
            'exam_date' => 'Exam Date',
            'mrk_read' => 'Mrk Read',
            'mrk_write' => 'Mrk Write',
            'mrk_numer' => 'Mrk Numer',
            'mrk_total' => 'Mrk Total',
            'result' => 'Result',
            'date_dec' => 'Date Dec',
        ];
    }
}
