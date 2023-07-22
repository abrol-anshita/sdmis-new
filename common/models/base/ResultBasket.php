<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "result_basket".
 *
 * @property string|null $OLROLL9
 * @property string|null $OLROLL
 * @property string|null $OLSUB1
 * @property string|null $SUBNAME1
 * @property string|null $TH1
 * @property string|null $PR1
 * @property string|null $TMA1
 * @property string|null $OLTOT1
 * @property string|null $OLRES1
 * @property string|null $OLSUB2
 * @property string|null $SUBNAME2
 * @property string|null $TH2
 * @property string|null $PR2
 * @property string|null $TMA2
 * @property string|null $OLTOT2
 * @property string|null $OLRES2
 * @property string|null $OLSUB3
 * @property string|null $SUBNAME3
 * @property string|null $TH3
 * @property string|null $PR3
 * @property string|null $TMA3
 * @property string|null $OLTOT3
 * @property string|null $OLRES3
 * @property string|null $OLSUB4
 * @property string|null $SUBNAME4
 * @property string|null $TH4
 * @property string|null $PR4
 * @property string|null $TMA4
 * @property string|null $OLTOT4
 * @property string|null $OLRES4
 * @property string|null $OLSUB5
 * @property string|null $SUBNAME5
 * @property string|null $TH5
 * @property string|null $PR5
 * @property string|null $TMA5
 * @property string|null $OLTOT5
 * @property string|null $OLRES5
 * @property string|null $OLSUB6
 * @property string|null $SUBNAME6
 * @property string|null $TH6
 * @property string|null $PR6
 * @property string|null $TMA6
 * @property string|null $OLTOT6
 * @property string|null $OLRES6
 * @property string|null $OLSUB7
 * @property string|null $SUBNAME7
 * @property string|null $TH7
 * @property string|null $PR7
 * @property string|null $TMA7
 * @property string|null $OLTOT7
 * @property string|null $OLRES7
 * @property string|null $OLTRES
 * @property string|null $OLIND
 * @property string|null $OL
 * @property string|null $OLCENT
 * @property string|null $OLAI
 * @property string|null $OLAI_N
 * @property string|null $EX_YR
 * @property string|null $ODE_MONTH
 * @property string|null $STNAME
 * @property string|null $NAME
 * @property string|null $FNAME
 * @property string|null $MNAME
 * @property string|null $REGION
 * @property string|null $PTAG
 * @property string|null $R
 * @property string|null $OLDRES
 * @property string|null $DSUB1
 * @property string|null $DSUB2
 * @property string|null $DSUB3
 * @property string|null $PENL
 * @property string|null $OLTAG
 * @property string|null $TRADE
 * @property string|null $PEN
 * @property string|null $BDATE
 * @property string|null $BDATE1
 * @property string|null $BDATE2
 * @property int|null $stat_sub1
 * @property int|null $stat_sub2
 * @property int|null $stat_sub3
 * @property int|null $stat_sub4
 * @property int|null $stat_sub5
 * @property int|null $stat_sub6
 * @property int|null $stat_sub7
 * @property int|null $account_sub_head
 * @property int|null $year
 * @property string|null $result_date
 * @property int|null $is_processed
 * @property int|null $beanstalk_job_id
 * @property string|null $pros_error
 * @property int|null $result_stats_id
 * @property int $id
 */
class ResultBasket extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'result_basket';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['stat_sub1', 'stat_sub2', 'stat_sub3', 'stat_sub4', 'stat_sub5', 'stat_sub6', 'stat_sub7', 'account_sub_head', 'year', 'is_processed', 'beanstalk_job_id', 'result_stats_id'], 'integer'],
            [['result_date'], 'safe'],
            [['pros_error'], 'string'],
            [['OLROLL9'], 'string', 'max' => 11],
            [['OLROLL'], 'string', 'max' => 20],
            [['OLSUB1', 'TH1', 'PR1', 'TMA1', 'OLTOT1', 'OLSUB2', 'TH2', 'PR2', 'TMA2', 'OLTOT2', 'OLSUB3', 'TH3', 'PR3', 'TMA3', 'OLTOT3', 'OLSUB4', 'TH4', 'PR4', 'TMA4', 'OLTOT4', 'OLSUB5', 'TH5', 'PR5', 'TMA5', 'OLTOT5', 'OLSUB6', 'TH6', 'PR6', 'TMA6', 'OLTOT6', 'OLSUB7', 'TH7', 'PR7', 'TMA7', 'OLTOT7', 'DSUB1', 'DSUB2', 'DSUB3'], 'string', 'max' => 3],
            [['SUBNAME1', 'SUBNAME2', 'SUBNAME3', 'SUBNAME4', 'SUBNAME5', 'SUBNAME6', 'SUBNAME7'], 'string', 'max' => 60],
            [['OLRES1', 'OLRES2', 'OLRES3', 'OLRES4', 'OLRES5', 'OLRES6', 'OLRES7', 'OLTRES', 'OLAI'], 'string', 'max' => 4],
            [['OLIND'], 'string', 'max' => 1],
            [['OL', 'EX_YR', 'BDATE'], 'string', 'max' => 10],
            [['OLCENT', 'REGION'], 'string', 'max' => 5],
            [['OLAI_N'], 'string', 'max' => 6],
            [['ODE_MONTH'], 'string', 'max' => 12],
            [['STNAME'], 'string', 'max' => 30],
            [['NAME', 'FNAME', 'MNAME'], 'string', 'max' => 50],
            [['PTAG', 'R', 'OLDRES', 'PENL', 'OLTAG'], 'string', 'max' => 2],
            [['TRADE', 'PEN', 'BDATE2'], 'string', 'max' => 100],
            [['BDATE1'], 'string', 'max' => 8],
            [['OLROLL'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'OLROLL9' => 'Olroll 9',
            'OLROLL' => 'Olroll',
            'OLSUB1' => 'Olsub 1',
            'SUBNAME1' => 'Subname 1',
            'TH1' => 'Th 1',
            'PR1' => 'Pr 1',
            'TMA1' => 'Tma 1',
            'OLTOT1' => 'Oltot 1',
            'OLRES1' => 'Olres 1',
            'OLSUB2' => 'Olsub 2',
            'SUBNAME2' => 'Subname 2',
            'TH2' => 'Th 2',
            'PR2' => 'Pr 2',
            'TMA2' => 'Tma 2',
            'OLTOT2' => 'Oltot 2',
            'OLRES2' => 'Olres 2',
            'OLSUB3' => 'Olsub 3',
            'SUBNAME3' => 'Subname 3',
            'TH3' => 'Th 3',
            'PR3' => 'Pr 3',
            'TMA3' => 'Tma 3',
            'OLTOT3' => 'Oltot 3',
            'OLRES3' => 'Olres 3',
            'OLSUB4' => 'Olsub 4',
            'SUBNAME4' => 'Subname 4',
            'TH4' => 'Th 4',
            'PR4' => 'Pr 4',
            'TMA4' => 'Tma 4',
            'OLTOT4' => 'Oltot 4',
            'OLRES4' => 'Olres 4',
            'OLSUB5' => 'Olsub 5',
            'SUBNAME5' => 'Subname 5',
            'TH5' => 'Th 5',
            'PR5' => 'Pr 5',
            'TMA5' => 'Tma 5',
            'OLTOT5' => 'Oltot 5',
            'OLRES5' => 'Olres 5',
            'OLSUB6' => 'Olsub 6',
            'SUBNAME6' => 'Subname 6',
            'TH6' => 'Th 6',
            'PR6' => 'Pr 6',
            'TMA6' => 'Tma 6',
            'OLTOT6' => 'Oltot 6',
            'OLRES6' => 'Olres 6',
            'OLSUB7' => 'Olsub 7',
            'SUBNAME7' => 'Subname 7',
            'TH7' => 'Th 7',
            'PR7' => 'Pr 7',
            'TMA7' => 'Tma 7',
            'OLTOT7' => 'Oltot 7',
            'OLRES7' => 'Olres 7',
            'OLTRES' => 'Oltres',
            'OLIND' => 'Olind',
            'OL' => 'Ol',
            'OLCENT' => 'Olcent',
            'OLAI' => 'Olai',
            'OLAI_N' => 'Olai N',
            'EX_YR' => 'Ex Yr',
            'ODE_MONTH' => 'Ode Month',
            'STNAME' => 'Stname',
            'NAME' => 'Name',
            'FNAME' => 'Fname',
            'MNAME' => 'Mname',
            'REGION' => 'Region',
            'PTAG' => 'Ptag',
            'R' => 'R',
            'OLDRES' => 'Oldres',
            'DSUB1' => 'Dsub 1',
            'DSUB2' => 'Dsub 2',
            'DSUB3' => 'Dsub 3',
            'PENL' => 'Penl',
            'OLTAG' => 'Oltag',
            'TRADE' => 'Trade',
            'PEN' => 'Pen',
            'BDATE' => 'Bdate',
            'BDATE1' => 'Bdate 1',
            'BDATE2' => 'Bdate 2',
            'stat_sub1' => 'Stat Sub 1',
            'stat_sub2' => 'Stat Sub 2',
            'stat_sub3' => 'Stat Sub 3',
            'stat_sub4' => 'Stat Sub 4',
            'stat_sub5' => 'Stat Sub 5',
            'stat_sub6' => 'Stat Sub 6',
            'stat_sub7' => 'Stat Sub 7',
            'account_sub_head' => 'Account Sub Head',
            'year' => 'Year',
            'result_date' => 'Result Date',
            'is_processed' => 'Is Processed',
            'beanstalk_job_id' => 'Beanstalk Job ID',
            'pros_error' => 'Pros Error',
            'result_stats_id' => 'Result Stats ID',
            'id' => 'ID',
        ];
    }
}
