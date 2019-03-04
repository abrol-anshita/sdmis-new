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
 * @property string $mod11
 * @property string $olmr21
 * @property string $mod21
 * @property string $olmr31
 * @property string $mod31
 * @property string $oltot1
 * @property string $olres1
 * @property string $od1
 * @property string $olsub2
 * @property string $olach2
 * @property string $olmr12
 * @property string $mod12
 * @property string $olmr22
 * @property string $mod22
 * @property string $olmr32
 * @property string $mod32
 * @property string $oltot2
 * @property string $olres2
 * @property string $od2
 * @property string $olsub3
 * @property string $olach3
 * @property string $olmr13
 * @property string $mod13
 * @property string $olmr23
 * @property string $mod23
 * @property string $olmr33
 * @property string $mod33
 * @property string $oltot3
 * @property string $olres3
 * @property string $od3
 * @property string $olsub4
 * @property string $olach4
 * @property string $olmr14
 * @property string $mod14
 * @property string $olmr24
 * @property string $mod24
 * @property string $olmr34
 * @property string $mod34
 * @property string $oltot4
 * @property string $olres4
 * @property string $od4
 * @property string $olsub5
 * @property string $olach5
 * @property string $olmr15
 * @property string $mod15
 * @property string $olmr25
 * @property string $mod25
 * @property string $olmr35
 * @property string $mod35
 * @property string $oltot5
 * @property string $olres5
 * @property string $od5
 * @property string $olsub6
 * @property string $olach6
 * @property string $olmr16
 * @property string $mod16
 * @property string $olmr26
 * @property string $mod26
 * @property string $olmr36
 * @property string $mod36
 * @property string $oltot6
 * @property string $olres6
 * @property string $od6
 * @property string $olsub7
 * @property string $olach7
 * @property string $olmr17
 * @property string $mod17
 * @property string $olmr27
 * @property string $mod27
 * @property string $olmr37
 * @property string $mod37
 * @property string $oltot7
 * @property string $olres7
 * @property string $od7
 * @property string $olgrtt
 * @property string $oltres
 * @property string $olind
 * @property string $oltag
 * @property string $olenrl
 * @property string $olcent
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
            [['pros_error'], 'string'],
            [['yr', 'stream', 'olrolo', 'olroll11', 'olroll', 'olsub1', 'olach1', 'olmr11', 'mod11', 'olmr21', 'mod21', 'olmr31', 'mod31', 'oltot1', 'olres1', 'od1', 'olsub2', 'olach2', 'olmr12', 'mod12', 'olmr22', 'mod22', 'olmr32', 'mod32', 'oltot2', 'olres2', 'od2', 'olsub3', 'olach3', 'olmr13', 'mod13', 'olmr23', 'mod23', 'olmr33', 'mod33', 'oltot3', 'olres3', 'od3', 'olsub4', 'olach4', 'olmr14', 'mod14', 'olmr24', 'mod24', 'olmr34', 'mod34', 'oltot4', 'olres4', 'od4', 'olsub5', 'olach5', 'olmr15', 'mod15', 'olmr25', 'mod25', 'olmr35', 'mod35', 'oltot5', 'olres5', 'od5', 'olsub6', 'olach6', 'olmr16', 'mod16', 'olmr26', 'mod26', 'olmr36', 'mod36', 'oltot6', 'olres6', 'od6', 'olsub7', 'olach7', 'olmr17', 'mod17', 'olmr27', 'mod27', 'olmr37', 'mod37', 'oltot7', 'olres7', 'od7', 'olgrtt', 'oltres', 'olind', 'oltag', 'olenrl', 'olcent', 'ex_yr', 'ode_month', 'region', 'regname', 'name', 'fname', 'mname', 'gname', 'dtob', 'dele', 'c1', 'c2', 'c3', 'c4', 'c5', 'fl_no1', 'fl_no2', 'cr_type1', 'cr_type2', 'cr_type3', 'cr_type4', 'cr_type5', 'crno', 'aino', 'rw', 'penl', 'olmr41', 'olmr42', 'olmr43', 'olmr44', 'olmr45', 'olmr46', 'olmr47', 'st_name'], 'string', 'max' => 50],
            [['remarks'], 'string', 'max' => 45],
            [['bdate'], 'string', 'max' => 12],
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
