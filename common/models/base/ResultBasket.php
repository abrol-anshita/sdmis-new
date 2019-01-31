<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "result_basket".
 *
 * @property string $OLROLL9
 * @property string $OLROLL
 * @property string $OLSUB1
 * @property string $SUBNAME1
 * @property string $TH1
 * @property string $PR1
 * @property string $TMA1
 * @property string $OLTOT1
 * @property string $OLRES1
 * @property string $OLSUB2
 * @property string $SUBNAME2
 * @property string $TH2
 * @property string $PR2
 * @property string $TMA2
 * @property string $OLTOT2
 * @property string $OLRES2
 * @property string $OLSUB3
 * @property string $SUBNAME3
 * @property string $TH3
 * @property string $PR3
 * @property string $TMA3
 * @property string $OLTOT3
 * @property string $OLRES3
 * @property string $OLSUB4
 * @property string $SUBNAME4
 * @property string $TH4
 * @property string $PR4
 * @property string $TMA4
 * @property string $OLTOT4
 * @property string $OLRES4
 * @property string $OLSUB5
 * @property string $SUBNAME5
 * @property string $TH5
 * @property string $PR5
 * @property string $TMA5
 * @property string $OLTOT5
 * @property string $OLRES5
 * @property string $OLSUB6
 * @property string $SUBNAME6
 * @property string $TH6
 * @property string $PR6
 * @property string $TMA6
 * @property string $OLTOT6
 * @property string $OLRES6
 * @property string $OLSUB7
 * @property string $SUBNAME7
 * @property string $TH7
 * @property string $PR7
 * @property string $TMA7
 * @property string $OLTOT7
 * @property string $OLRES7
 * @property string $OLTRES
 * @property string $OLIND
 * @property string $OL
 * @property string $OLCENT
 * @property string $OLAI
 * @property string $OLAI_N
 * @property string $EX_YR
 * @property string $ODE_MONTH
 * @property string $STNAME
 * @property string $NAME
 * @property string $FNAME
 * @property string $MNAME
 * @property string $REGION
 * @property string $PTAG
 * @property string $R
 * @property string $OLDRES
 * @property string $DSUB1
 * @property string $DSUB2
 * @property string $DSUB3
 * @property string $PENL
 * @property string $OLTAG
 * @property string $TRADE
 * @property string $PEN
 * @property string $BDATE
 * @property string $BDATE1
 * @property string $BDATE2
 * @property int $IS_PROCESSED
 * @property int $BEANSTALK_JOB_ID
 * @property string $PROS_ERROR
 * @property int $RESULT_STATS_ID
 *
 * @property BeanstalkJob $bEANSTALKJOB
 * @property ResultStats $rESULTSTATS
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
            [['IS_PROCESSED', 'BEANSTALK_JOB_ID', 'RESULT_STATS_ID'], 'integer'],
            [['PROS_ERROR'], 'string'],
            [['OLROLL9'], 'string', 'max' => 11],
            [['OLROLL', 'SUBNAME1', 'SUBNAME2', 'SUBNAME3', 'SUBNAME4', 'SUBNAME5', 'SUBNAME6', 'SUBNAME7'], 'string', 'max' => 20],
            [['OLSUB1', 'TH1', 'PR1', 'TMA1', 'OLTOT1', 'OLSUB2', 'TH2', 'PR2', 'TMA2', 'OLTOT2', 'OLSUB3', 'TH3', 'PR3', 'TMA3', 'OLTOT3', 'OLSUB4', 'TH4', 'PR4', 'TMA4', 'OLTOT4', 'OLSUB5', 'TH5', 'PR5', 'TMA5', 'OLTOT5', 'OLSUB6', 'TH6', 'PR6', 'TMA6', 'OLTOT6', 'OLSUB7', 'TH7', 'PR7', 'TMA7', 'OLTOT7', 'DSUB1', 'DSUB2', 'DSUB3'], 'string', 'max' => 3],
            [['OLRES1', 'OLRES2', 'OLRES3', 'OLRES4', 'OLRES5', 'OLRES6', 'OLRES7', 'OLTRES', 'OLAI'], 'string', 'max' => 4],
            [['OLIND'], 'string', 'max' => 1],
            [['OL', 'EX_YR', 'BDATE'], 'string', 'max' => 10],
            [['OLCENT', 'REGION'], 'string', 'max' => 5],
            [['OLAI_N'], 'string', 'max' => 6],
            [['ODE_MONTH'], 'string', 'max' => 12],
            [['STNAME', 'NAME', 'FNAME', 'MNAME'], 'string', 'max' => 30],
            [['PTAG', 'R', 'OLDRES', 'PENL', 'OLTAG'], 'string', 'max' => 2],
            [['TRADE', 'PEN', 'BDATE2'], 'string', 'max' => 100],
            [['BDATE1'], 'string', 'max' => 8],
            [['BEANSTALK_JOB_ID'], 'exist', 'skipOnError' => true, 'targetClass' => BeanstalkJob::className(), 'targetAttribute' => ['BEANSTALK_JOB_ID' => 'id']],
            [['RESULT_STATS_ID'], 'exist', 'skipOnError' => true, 'targetClass' => ResultStats::className(), 'targetAttribute' => ['RESULT_STATS_ID' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'OLROLL9' => Yii::t('app', 'Olroll9'),
            'OLROLL' => Yii::t('app', 'Olroll'),
            'OLSUB1' => Yii::t('app', 'Olsub1'),
            'SUBNAME1' => Yii::t('app', 'Subname1'),
            'TH1' => Yii::t('app', 'Th1'),
            'PR1' => Yii::t('app', 'Pr1'),
            'TMA1' => Yii::t('app', 'Tma1'),
            'OLTOT1' => Yii::t('app', 'Oltot1'),
            'OLRES1' => Yii::t('app', 'Olres1'),
            'OLSUB2' => Yii::t('app', 'Olsub2'),
            'SUBNAME2' => Yii::t('app', 'Subname2'),
            'TH2' => Yii::t('app', 'Th2'),
            'PR2' => Yii::t('app', 'Pr2'),
            'TMA2' => Yii::t('app', 'Tma2'),
            'OLTOT2' => Yii::t('app', 'Oltot2'),
            'OLRES2' => Yii::t('app', 'Olres2'),
            'OLSUB3' => Yii::t('app', 'Olsub3'),
            'SUBNAME3' => Yii::t('app', 'Subname3'),
            'TH3' => Yii::t('app', 'Th3'),
            'PR3' => Yii::t('app', 'Pr3'),
            'TMA3' => Yii::t('app', 'Tma3'),
            'OLTOT3' => Yii::t('app', 'Oltot3'),
            'OLRES3' => Yii::t('app', 'Olres3'),
            'OLSUB4' => Yii::t('app', 'Olsub4'),
            'SUBNAME4' => Yii::t('app', 'Subname4'),
            'TH4' => Yii::t('app', 'Th4'),
            'PR4' => Yii::t('app', 'Pr4'),
            'TMA4' => Yii::t('app', 'Tma4'),
            'OLTOT4' => Yii::t('app', 'Oltot4'),
            'OLRES4' => Yii::t('app', 'Olres4'),
            'OLSUB5' => Yii::t('app', 'Olsub5'),
            'SUBNAME5' => Yii::t('app', 'Subname5'),
            'TH5' => Yii::t('app', 'Th5'),
            'PR5' => Yii::t('app', 'Pr5'),
            'TMA5' => Yii::t('app', 'Tma5'),
            'OLTOT5' => Yii::t('app', 'Oltot5'),
            'OLRES5' => Yii::t('app', 'Olres5'),
            'OLSUB6' => Yii::t('app', 'Olsub6'),
            'SUBNAME6' => Yii::t('app', 'Subname6'),
            'TH6' => Yii::t('app', 'Th6'),
            'PR6' => Yii::t('app', 'Pr6'),
            'TMA6' => Yii::t('app', 'Tma6'),
            'OLTOT6' => Yii::t('app', 'Oltot6'),
            'OLRES6' => Yii::t('app', 'Olres6'),
            'OLSUB7' => Yii::t('app', 'Olsub7'),
            'SUBNAME7' => Yii::t('app', 'Subname7'),
            'TH7' => Yii::t('app', 'Th7'),
            'PR7' => Yii::t('app', 'Pr7'),
            'TMA7' => Yii::t('app', 'Tma7'),
            'OLTOT7' => Yii::t('app', 'Oltot7'),
            'OLRES7' => Yii::t('app', 'Olres7'),
            'OLTRES' => Yii::t('app', 'Oltres'),
            'OLIND' => Yii::t('app', 'Olind'),
            'OL' => Yii::t('app', 'Ol'),
            'OLCENT' => Yii::t('app', 'Olcent'),
            'OLAI' => Yii::t('app', 'Olai'),
            'OLAI_N' => Yii::t('app', 'Olai  N'),
            'EX_YR' => Yii::t('app', 'Ex  Yr'),
            'ODE_MONTH' => Yii::t('app', 'Ode  Month'),
            'STNAME' => Yii::t('app', 'Stname'),
            'NAME' => Yii::t('app', 'Name'),
            'FNAME' => Yii::t('app', 'Fname'),
            'MNAME' => Yii::t('app', 'Mname'),
            'REGION' => Yii::t('app', 'Region'),
            'PTAG' => Yii::t('app', 'Ptag'),
            'R' => Yii::t('app', 'R'),
            'OLDRES' => Yii::t('app', 'Oldres'),
            'DSUB1' => Yii::t('app', 'Dsub1'),
            'DSUB2' => Yii::t('app', 'Dsub2'),
            'DSUB3' => Yii::t('app', 'Dsub3'),
            'PENL' => Yii::t('app', 'Penl'),
            'OLTAG' => Yii::t('app', 'Oltag'),
            'TRADE' => Yii::t('app', 'Trade'),
            'PEN' => Yii::t('app', 'Pen'),
            'BDATE' => Yii::t('app', 'Bdate'),
            'BDATE1' => Yii::t('app', 'Bdate1'),
            'BDATE2' => Yii::t('app', 'Bdate2'),
            'IS_PROCESSED' => Yii::t('app', 'Is  Processed'),
            'BEANSTALK_JOB_ID' => Yii::t('app', 'Beanstalk  Job  ID'),
            'PROS_ERROR' => Yii::t('app', 'Pros  Error'),
            'RESULT_STATS_ID' => Yii::t('app', 'Result  Stats  ID'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getBEANSTALKJOB()
    {
        return $this->hasOne(BeanstalkJob::className(), ['id' => 'BEANSTALK_JOB_ID']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getRESULTSTATS()
    {
        return $this->hasOne(ResultStats::className(), ['id' => 'RESULT_STATS_ID']);
    }
}
