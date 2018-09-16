<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "hall_ticket_center".
 *
 * @property string $REGION
 * @property string $R_NAME
 * @property string $TYPE
 * @property int $CENT_NOX
 * @property int $CENT_NOXII
 * @property string $AINO_P
 * @property string $CENT
 * @property int $NO_STD
 * @property string $CENT_NAME
 * @property string $CENT_ADD1
 * @property string $CENT_ADD2
 * @property string $CENT_ADD3
 * @property string $CENT_ADD4
 * @property string $CENT_ADD5
 * @property int $CENT_PIN
 */
class HallTicketCenter extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'hall_ticket_center';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['TYPE'], 'string'],
            [['CENT_NOX', 'CENT_NOXII', 'NO_STD', 'CENT_PIN'], 'integer'],
            [['REGION'], 'string', 'max' => 20],
            [['R_NAME'], 'string', 'max' => 100],
            [['AINO_P', 'CENT', 'CENT_NAME', 'CENT_ADD1', 'CENT_ADD2', 'CENT_ADD3', 'CENT_ADD4', 'CENT_ADD5'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'REGION' => Yii::t('app', 'Region'),
            'R_NAME' => Yii::t('app', 'R  Name'),
            'TYPE' => Yii::t('app', 'Type'),
            'CENT_NOX' => Yii::t('app', 'Cent  Nox'),
            'CENT_NOXII' => Yii::t('app', 'Cent  Noxii'),
            'AINO_P' => Yii::t('app', 'Aino  P'),
            'CENT' => Yii::t('app', 'Cent'),
            'NO_STD' => Yii::t('app', 'No  Std'),
            'CENT_NAME' => Yii::t('app', 'Cent  Name'),
            'CENT_ADD1' => Yii::t('app', 'Cent  Add1'),
            'CENT_ADD2' => Yii::t('app', 'Cent  Add2'),
            'CENT_ADD3' => Yii::t('app', 'Cent  Add3'),
            'CENT_ADD4' => Yii::t('app', 'Cent  Add4'),
            'CENT_ADD5' => Yii::t('app', 'Cent  Add5'),
            'CENT_PIN' => Yii::t('app', 'Cent  Pin'),
        ];
    }
}
