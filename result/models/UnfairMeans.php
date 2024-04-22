<?php

namespace result\models;

use Yii;

/**
 * This is the model class for table "unfair_means".
 *
 * @property string $flg
 * @property string $region
 * @property string $sl_no
 * @property string $rollno_n
 * @property string $ex_sub1
 * @property string $ex_stat1
 * @property string $ex_sub2
 * @property string $ex_stat2
 * @property string $ex_sub3
 * @property string $ex_stat3
 * @property string $ex_sub4
 * @property string $ex_stat4
 * @property string $ex_sub5
 * @property string $ex_stat5
 * @property string $ex_sub6
 * @property string $ex_stat6
 * @property string $ex_sub7
 * @property string $ex_stat7
 * @property string $name
 * @property string $fname
 * @property string $mname
 * @property string $adds1
 * @property string $adds2
 * @property string $adds3
 * @property string $adds4
 * @property string $distt
 * @property string $state
 * @property string $pin
 * @property string $oltag
 * @property string $mdate
 * @property string $ldate
 */
class UnfairMeans extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'unfair_means';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['sl_no', 'pin'], 'string'],
            [['flg', 'ex_stat1', 'ex_stat2', 'ex_stat3', 'ex_stat4', 'ex_stat5', 'ex_stat6', 'ex_stat7', 'oltag','oltres'], 'string', 'max' => 2],
            [['region'], 'string', 'max' => 5],
            [['rollno_n'], 'string', 'max' => 12],
            [['ex_sub1', 'ex_sub2', 'ex_sub3', 'ex_sub4', 'ex_sub5', 'ex_sub6', 'ex_sub7'], 'string', 'max' => 3],
            [['name', 'fname', 'mname', 'adds1', 'adds2', 'adds3', 'adds4', 'distt', 'state'], 'string', 'max' => 35],
            [['mdate', 'ldate'], 'string', 'max' => 10],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'flg' => 'Flg',
            'region' => 'Region',
            'sl_no' => 'Sl No',
            'rollno_n' => 'Rollno N',
            'ex_sub1' => 'Ex Sub1',
            'ex_stat1' => 'Ex Stat1',
            'ex_sub2' => 'Ex Sub2',
            'ex_stat2' => 'Ex Stat2',
            'ex_sub3' => 'Ex Sub3',
            'ex_stat3' => 'Ex Stat3',
            'ex_sub4' => 'Ex Sub4',
            'ex_stat4' => 'Ex Stat4',
            'ex_sub5' => 'Ex Sub5',
            'ex_stat5' => 'Ex Stat5',
            'ex_sub6' => 'Ex Sub6',
            'ex_stat6' => 'Ex Stat6',
            'ex_sub7' => 'Ex Sub7',
            'ex_stat7' => 'Ex Stat7',
            'name' => 'Name',
            'fname' => 'Fname',
            'mname' => 'Mname',
            'adds1' => 'Adds1',
            'adds2' => 'Adds2',
            'adds3' => 'Adds3',
            'adds4' => 'Adds4',
            'distt' => 'Distt',
            'state' => 'State',
            'pin' => 'Pin',
            'oltag' => 'Oltag',
			'oltres' => 'Oltres',
            'mdate' => 'Mdate',
            'ldate' => 'Ldate',
        ];
    }
}
