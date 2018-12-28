<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "result_basket".
 *
 * @property string $OLROLL
 * @property string $OLSUB1
 * @property string $OLTOT1
 * @property string $OLRES1
 * @property string $OLSUB2
 * @property string $OLTOT2
 * @property string $OLRES2
 * @property string $OLSUB3
 * @property string $OLTOT3
 * @property string $OLRES3
 * @property string $OLSUB4
 * @property string $OLTOT4
 * @property string $OLRES4
 * @property string $OLSUB5
 * @property string $OLTOT5
 * @property string $OLRES5
 * @property string $OLSUB6
 * @property string $OLTOT6
 * @property string $OLRES6
 * @property string $OLSUB7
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
            [['OLROLL'], 'string', 'max' => 20],
            [['OLSUB1', 'OLTOT1', 'OLSUB2', 'OLTOT2', 'OLSUB3', 'OLTOT3', 'OLSUB4', 'OLTOT4', 'OLSUB5', 'OLTOT5', 'OLSUB6', 'OLTOT6', 'OLSUB7', 'OLTOT7', 'DSUB1', 'DSUB2', 'DSUB3'], 'string', 'max' => 3],
            [['OLRES1', 'OLRES2', 'OLRES3', 'OLRES4', 'OLRES5', 'OLRES6', 'OLRES7', 'OLTRES', 'OLAI'], 'string', 'max' => 4],
            [['OLIND'], 'string', 'max' => 1],
            [['OL', 'EX_YR'], 'string', 'max' => 10],
            [['OLCENT', 'REGION'], 'string', 'max' => 5],
            [['OLAI_N'], 'string', 'max' => 6],
            [['ODE_MONTH'], 'string', 'max' => 12],
            [['PTAG', 'R', 'OLDRES', 'PENL', 'OLTAG'], 'string', 'max' => 2],
            [['TRADE', 'PEN'], 'string', 'max' => 100],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'OLROLL' => 'Olroll',
            'OLSUB1' => 'Olsub1',
            'OLTOT1' => 'Oltot1',
            'OLRES1' => 'Olres1',
            'OLSUB2' => 'Olsub2',
            'OLTOT2' => 'Oltot2',
            'OLRES2' => 'Olres2',
            'OLSUB3' => 'Olsub3',
            'OLTOT3' => 'Oltot3',
            'OLRES3' => 'Olres3',
            'OLSUB4' => 'Olsub4',
            'OLTOT4' => 'Oltot4',
            'OLRES4' => 'Olres4',
            'OLSUB5' => 'Olsub5',
            'OLTOT5' => 'Oltot5',
            'OLRES5' => 'Olres5',
            'OLSUB6' => 'Olsub6',
            'OLTOT6' => 'Oltot6',
            'OLRES6' => 'Olres6',
            'OLSUB7' => 'Olsub7',
            'OLTOT7' => 'Oltot7',
            'OLRES7' => 'Olres7',
            'OLTRES' => 'Oltres',
            'OLIND' => 'Olind',
            'OL' => 'Ol',
            'OLCENT' => 'Olcent',
            'OLAI' => 'Olai',
            'OLAI_N' => 'Olai  N',
            'EX_YR' => 'Ex  Yr',
            'ODE_MONTH' => 'Ode  Month',
            'REGION' => 'Region',
            'PTAG' => 'Ptag',
            'R' => 'R',
            'OLDRES' => 'Oldres',
            'DSUB1' => 'Dsub1',
            'DSUB2' => 'Dsub2',
            'DSUB3' => 'Dsub3',
            'PENL' => 'Penl',
            'OLTAG' => 'Oltag',
            'TRADE' => 'Trade',
            'PEN' => 'Pen',
        ];
    }
}
