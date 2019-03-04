<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "result_basket".
 *
 * @property int $id
 * @property int $exam_type
 * @property string $yr
 * @property string $stream
 * @property string $olrolo
 * @property string $olroll11
 * @property string $olroll
 * @property string $olsub1
 * @property string $olach1
 * @property string $olmr11
 * @property double $mod11
 * @property string $olmr21
 * @property double $mod21
 * @property string $olmr31
 * @property double $mod31
 * @property double $oltot1
 * @property string $olres1
 * @property string $od1
 * @property double $olsub2
 * @property string $olach2
 * @property string $olmr12
 * @property double $mod12
 * @property string $olmr22
 * @property double $mod22
 * @property string $olmr32
 * @property double $mod32
 * @property double $oltot2
 * @property string $olres2
 * @property string $od2
 * @property double $olsub3
 * @property string $olach3
 * @property string $olmr13
 * @property double $mod13
 * @property string $olmr23
 * @property double $mod23
 * @property string $olmr33
 * @property double $mod33
 * @property double $oltot3
 * @property string $olres3
 * @property string $od3
 * @property double $olsub4
 * @property string $olach4
 * @property string $olmr14
 * @property double $mod14
 * @property string $olmr24
 * @property double $mod24
 * @property string $olmr34
 * @property double $mod34
 * @property double $oltot4
 * @property string $olres4
 * @property string $od4
 * @property double $olsub5
 * @property string $olach5
 * @property string $olmr15
 * @property double $mod15
 * @property string $olmr25
 * @property double $mod25
 * @property string $olmr35
 * @property double $mod35
 * @property double $oltot5
 * @property string $olres5
 * @property string $od5
 * @property double $olsub6
 * @property string $olach6
 * @property string $olmr16
 * @property string $mod16
 * @property string $olmr26
 * @property string $mod26
 * @property string $olmr36
 * @property double $mod36
 * @property double $oltot6
 * @property string $olres6
 * @property string $od6
 * @property double $olsub7
 * @property string $olach7
 * @property string $olmr17
 * @property double $mod17
 * @property string $olmr27
 * @property double $mod27
 * @property string $olmr37
 * @property double $mod37
 * @property double $oltot7
 * @property string $olres7
 * @property string $od7
 * @property double $olgrtt
 * @property string $oltres
 * @property string $olind
 * @property string $oltag
 * @property string $olenrl
 * @property double $olcent
 * @property string $ex_yr
 * @property string $ode_month
 * @property string $region
 * @property string $regname
 * @property string $name
 * @property string $fname
 * @property string $mname
 * @property string $gname
 * @property string $dtob
 * @property string $dele
 * @property string $c1
 * @property string $c2
 * @property string $c3
 * @property string $c4
 * @property string $c5
 * @property string $fl_no1
 * @property string $fl_no2
 * @property string $cr_type1
 * @property string $cr_type2
 * @property string $cr_type3
 * @property string $cr_type4
 * @property string $cr_type5
 * @property string $crno
 * @property string $aino
 * @property string $rw
 * @property string $remarks
 * @property string $penl
 * @property string $bdate
 * @property string $trade
 * @property string $olmr41
 * @property string $olmr42
 * @property string $olmr43
 * @property string $olmr44
 * @property string $olmr45
 * @property string $olmr46
 * @property string $olmr47
 * @property string $st_name
 * @property int $is_processed
 * @property int $beanstalk_job_id
 * @property string $pros_error
 * @property int $result_stats_id
 *
 * @property BeanstalkJob $beanstalkJob
 * @property ResultStats $resultStats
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
            [['exam_type'], 'required'],
            [['exam_type', 'is_processed', 'beanstalk_job_id', 'result_stats_id'], 'integer'],
            [['olsub1', 'mod16', 'mod26', 'pros_error'], 'string'],
            [['mod11', 'mod21', 'mod31', 'oltot1', 'olsub2', 'mod12', 'mod22', 'mod32', 'oltot2', 'olsub3', 'mod13', 'mod23', 'mod33', 'oltot3', 'olsub4', 'mod14', 'mod24', 'mod34', 'oltot4', 'olsub5', 'mod15', 'mod25', 'mod35', 'oltot5', 'olsub6', 'mod36', 'oltot6', 'olsub7', 'mod17', 'mod27', 'mod37', 'oltot7', 'olgrtt', 'olcent'], 'number'],
            [['yr', 'olenrl'], 'string', 'max' => 10],
            [['stream', 'st_name'], 'string', 'max' => 20],
            [['olrolo'], 'string', 'max' => 9],
            [['olroll11', 'ex_yr'], 'string', 'max' => 11],
            [['olroll', 'ode_month', 'bdate'], 'string', 'max' => 12],
            [['olach1', 'od1', 'olach2', 'od2', 'olach3', 'od3', 'olach4', 'od4', 'olach5', 'od5', 'olach6', 'od6', 'olach7', 'od7', 'olind', 'dele', 'c1', 'c2', 'c3', 'c4', 'c5'], 'string', 'max' => 1],
            [['olmr11', 'olmr21', 'olmr31', 'olmr12', 'olmr22', 'olmr32', 'olmr13', 'olmr23', 'olmr33', 'olmr14', 'olmr24', 'olmr34', 'olmr15', 'olmr25', 'olmr35', 'olmr16', 'olmr26', 'olmr36', 'olmr17', 'olmr27', 'olmr37', 'cr_type1', 'cr_type2', 'cr_type3', 'cr_type4', 'olmr41', 'olmr42', 'olmr43', 'olmr44', 'olmr45', 'olmr46', 'olmr47'], 'string', 'max' => 3],
            [['olres1', 'olres2', 'olres3', 'olres4', 'olres5', 'olres6', 'olres7', 'oltres', 'oltag', 'regname', 'rw', 'penl'], 'string', 'max' => 2],
            [['region'], 'string', 'max' => 5],
            [['name', 'fname'], 'string', 'max' => 35],
            [['mname', 'gname'], 'string', 'max' => 30],
            [['dtob', 'crno', 'aino'], 'string', 'max' => 6],
            [['fl_no1', 'fl_no2', 'cr_type5'], 'string', 'max' => 8],
            [['remarks'], 'string', 'max' => 45],
            [['trade'], 'string', 'max' => 100],
            [['beanstalk_job_id'], 'exist', 'skipOnError' => true, 'targetClass' => BeanstalkJob::className(), 'targetAttribute' => ['beanstalk_job_id' => 'id']],
            [['result_stats_id'], 'exist', 'skipOnError' => true, 'targetClass' => ResultStats::className(), 'targetAttribute' => ['result_stats_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'exam_type' => Yii::t('app', 'Exam Type'),
            'yr' => Yii::t('app', 'Yr'),
            'stream' => Yii::t('app', 'Stream'),
            'olrolo' => Yii::t('app', 'Olrolo'),
            'olroll11' => Yii::t('app', 'Olroll11'),
            'olroll' => Yii::t('app', 'Olroll'),
            'olsub1' => Yii::t('app', 'Olsub1'),
            'olach1' => Yii::t('app', 'Olach1'),
            'olmr11' => Yii::t('app', 'Olmr11'),
            'mod11' => Yii::t('app', 'Mod11'),
            'olmr21' => Yii::t('app', 'Olmr21'),
            'mod21' => Yii::t('app', 'Mod21'),
            'olmr31' => Yii::t('app', 'Olmr31'),
            'mod31' => Yii::t('app', 'Mod31'),
            'oltot1' => Yii::t('app', 'Oltot1'),
            'olres1' => Yii::t('app', 'Olres1'),
            'od1' => Yii::t('app', 'Od1'),
            'olsub2' => Yii::t('app', 'Olsub2'),
            'olach2' => Yii::t('app', 'Olach2'),
            'olmr12' => Yii::t('app', 'Olmr12'),
            'mod12' => Yii::t('app', 'Mod12'),
            'olmr22' => Yii::t('app', 'Olmr22'),
            'mod22' => Yii::t('app', 'Mod22'),
            'olmr32' => Yii::t('app', 'Olmr32'),
            'mod32' => Yii::t('app', 'Mod32'),
            'oltot2' => Yii::t('app', 'Oltot2'),
            'olres2' => Yii::t('app', 'Olres2'),
            'od2' => Yii::t('app', 'Od2'),
            'olsub3' => Yii::t('app', 'Olsub3'),
            'olach3' => Yii::t('app', 'Olach3'),
            'olmr13' => Yii::t('app', 'Olmr13'),
            'mod13' => Yii::t('app', 'Mod13'),
            'olmr23' => Yii::t('app', 'Olmr23'),
            'mod23' => Yii::t('app', 'Mod23'),
            'olmr33' => Yii::t('app', 'Olmr33'),
            'mod33' => Yii::t('app', 'Mod33'),
            'oltot3' => Yii::t('app', 'Oltot3'),
            'olres3' => Yii::t('app', 'Olres3'),
            'od3' => Yii::t('app', 'Od3'),
            'olsub4' => Yii::t('app', 'Olsub4'),
            'olach4' => Yii::t('app', 'Olach4'),
            'olmr14' => Yii::t('app', 'Olmr14'),
            'mod14' => Yii::t('app', 'Mod14'),
            'olmr24' => Yii::t('app', 'Olmr24'),
            'mod24' => Yii::t('app', 'Mod24'),
            'olmr34' => Yii::t('app', 'Olmr34'),
            'mod34' => Yii::t('app', 'Mod34'),
            'oltot4' => Yii::t('app', 'Oltot4'),
            'olres4' => Yii::t('app', 'Olres4'),
            'od4' => Yii::t('app', 'Od4'),
            'olsub5' => Yii::t('app', 'Olsub5'),
            'olach5' => Yii::t('app', 'Olach5'),
            'olmr15' => Yii::t('app', 'Olmr15'),
            'mod15' => Yii::t('app', 'Mod15'),
            'olmr25' => Yii::t('app', 'Olmr25'),
            'mod25' => Yii::t('app', 'Mod25'),
            'olmr35' => Yii::t('app', 'Olmr35'),
            'mod35' => Yii::t('app', 'Mod35'),
            'oltot5' => Yii::t('app', 'Oltot5'),
            'olres5' => Yii::t('app', 'Olres5'),
            'od5' => Yii::t('app', 'Od5'),
            'olsub6' => Yii::t('app', 'Olsub6'),
            'olach6' => Yii::t('app', 'Olach6'),
            'olmr16' => Yii::t('app', 'Olmr16'),
            'mod16' => Yii::t('app', 'Mod16'),
            'olmr26' => Yii::t('app', 'Olmr26'),
            'mod26' => Yii::t('app', 'Mod26'),
            'olmr36' => Yii::t('app', 'Olmr36'),
            'mod36' => Yii::t('app', 'Mod36'),
            'oltot6' => Yii::t('app', 'Oltot6'),
            'olres6' => Yii::t('app', 'Olres6'),
            'od6' => Yii::t('app', 'Od6'),
            'olsub7' => Yii::t('app', 'Olsub7'),
            'olach7' => Yii::t('app', 'Olach7'),
            'olmr17' => Yii::t('app', 'Olmr17'),
            'mod17' => Yii::t('app', 'Mod17'),
            'olmr27' => Yii::t('app', 'Olmr27'),
            'mod27' => Yii::t('app', 'Mod27'),
            'olmr37' => Yii::t('app', 'Olmr37'),
            'mod37' => Yii::t('app', 'Mod37'),
            'oltot7' => Yii::t('app', 'Oltot7'),
            'olres7' => Yii::t('app', 'Olres7'),
            'od7' => Yii::t('app', 'Od7'),
            'olgrtt' => Yii::t('app', 'Olgrtt'),
            'oltres' => Yii::t('app', 'Oltres'),
            'olind' => Yii::t('app', 'Olind'),
            'oltag' => Yii::t('app', 'Oltag'),
            'olenrl' => Yii::t('app', 'Olenrl'),
            'olcent' => Yii::t('app', 'Olcent'),
            'ex_yr' => Yii::t('app', 'Ex Yr'),
            'ode_month' => Yii::t('app', 'Ode Month'),
            'region' => Yii::t('app', 'Region'),
            'regname' => Yii::t('app', 'Regname'),
            'name' => Yii::t('app', 'Name'),
            'fname' => Yii::t('app', 'Fname'),
            'mname' => Yii::t('app', 'Mname'),
            'gname' => Yii::t('app', 'Gname'),
            'dtob' => Yii::t('app', 'Dtob'),
            'dele' => Yii::t('app', 'Dele'),
            'c1' => Yii::t('app', 'C1'),
            'c2' => Yii::t('app', 'C2'),
            'c3' => Yii::t('app', 'C3'),
            'c4' => Yii::t('app', 'C4'),
            'c5' => Yii::t('app', 'C5'),
            'fl_no1' => Yii::t('app', 'Fl No1'),
            'fl_no2' => Yii::t('app', 'Fl No2'),
            'cr_type1' => Yii::t('app', 'Cr Type1'),
            'cr_type2' => Yii::t('app', 'Cr Type2'),
            'cr_type3' => Yii::t('app', 'Cr Type3'),
            'cr_type4' => Yii::t('app', 'Cr Type4'),
            'cr_type5' => Yii::t('app', 'Cr Type5'),
            'crno' => Yii::t('app', 'Crno'),
            'aino' => Yii::t('app', 'Aino'),
            'rw' => Yii::t('app', 'Rw'),
            'remarks' => Yii::t('app', 'Remarks'),
            'penl' => Yii::t('app', 'Penl'),
            'bdate' => Yii::t('app', 'Bdate'),
            'trade' => Yii::t('app', 'Trade'),
            'olmr41' => Yii::t('app', 'Olmr41'),
            'olmr42' => Yii::t('app', 'Olmr42'),
            'olmr43' => Yii::t('app', 'Olmr43'),
            'olmr44' => Yii::t('app', 'Olmr44'),
            'olmr45' => Yii::t('app', 'Olmr45'),
            'olmr46' => Yii::t('app', 'Olmr46'),
            'olmr47' => Yii::t('app', 'Olmr47'),
            'st_name' => Yii::t('app', 'St Name'),
            'is_processed' => Yii::t('app', 'Is Processed'),
            'beanstalk_job_id' => Yii::t('app', 'Beanstalk Job ID'),
            'pros_error' => Yii::t('app', 'Pros Error'),
            'result_stats_id' => Yii::t('app', 'Result Stats ID'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getBeanstalkJob()
    {
        return $this->hasOne(BeanstalkJob::className(), ['id' => 'beanstalk_job_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getResultStats()
    {
        return $this->hasOne(ResultStats::className(), ['id' => 'result_stats_id']);
    }
}
