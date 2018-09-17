<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "theory_hall_ticket".
 *
 * @property int $COURSE_CODE
 * @property string $REGION
 * @property string $AINO
 * @property string $AINO_P
 * @property string $AINO_N
 * @property string $CENT_NO
 * @property string $ROLLNO
 * @property string $ROLLNO_N
 * @property string $EX_SUB1
 * @property string $SUBNAME1
 * @property string $DATE1
 * @property string $TIME1
 * @property string $EX_SUB2
 * @property string $SUBNAME2
 * @property string $DATE2
 * @property string $TIME2
 * @property string $EX_SUB3
 * @property string $SUBNAME3
 * @property string $DATE3
 * @property string $TIME3
 * @property string $EX_SUB4
 * @property string $SUBNAME4
 * @property string $DATE4
 * @property string $TIME4
 * @property string $EX_SUB5
 * @property string $SUBNAME5
 * @property string $DATE5
 * @property string $TIME5
 * @property string $EX_SUB6
 * @property string $SUBNAME6
 * @property string $DATE6
 * @property string $TIME6
 * @property string $EX_SUB7
 * @property string $SUBNAME7
 * @property string $DATE7
 * @property string $TIME7
 * @property string $NAME
 * @property string $FNAME
 * @property string $MNAME
 * @property string $E_T
 */
class TheoryHallTicket extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'theory_hall_ticket';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['COURSE_CODE'], 'integer'],
            [['REGION', 'AINO', 'AINO_P', 'AINO_N', 'CENT_NO', 'ROLLNO', 'ROLLNO_N', 'EX_SUB1', 'SUBNAME1', 'DATE1', 'TIME1', 'EX_SUB2', 'SUBNAME2', 'DATE2', 'TIME2', 'EX_SUB3', 'SUBNAME3', 'DATE3', 'TIME3', 'EX_SUB4', 'SUBNAME4', 'DATE4', 'TIME4', 'EX_SUB5', 'SUBNAME5', 'DATE5', 'TIME5', 'EX_SUB6', 'SUBNAME6', 'DATE6', 'TIME6', 'EX_SUB7', 'SUBNAME7', 'DATE7', 'TIME7', 'NAME', 'FNAME', 'MNAME', 'E_T'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'COURSE_CODE' => Yii::t('app', 'Course  Code'),
            'REGION' => Yii::t('app', 'Region'),
            'AINO' => Yii::t('app', 'Aino'),
            'AINO_P' => Yii::t('app', 'Aino  P'),
            'AINO_N' => Yii::t('app', 'Aino  N'),
            'CENT_NO' => Yii::t('app', 'Cent  No'),
            'ROLLNO' => Yii::t('app', 'Rollno'),
            'ROLLNO_N' => Yii::t('app', 'Rollno  N'),
            'EX_SUB1' => Yii::t('app', 'Ex  Sub1'),
            'SUBNAME1' => Yii::t('app', 'Subname1'),
            'DATE1' => Yii::t('app', 'Date1'),
            'TIME1' => Yii::t('app', 'Time1'),
            'EX_SUB2' => Yii::t('app', 'Ex  Sub2'),
            'SUBNAME2' => Yii::t('app', 'Subname2'),
            'DATE2' => Yii::t('app', 'Date2'),
            'TIME2' => Yii::t('app', 'Time2'),
            'EX_SUB3' => Yii::t('app', 'Ex  Sub3'),
            'SUBNAME3' => Yii::t('app', 'Subname3'),
            'DATE3' => Yii::t('app', 'Date3'),
            'TIME3' => Yii::t('app', 'Time3'),
            'EX_SUB4' => Yii::t('app', 'Ex  Sub4'),
            'SUBNAME4' => Yii::t('app', 'Subname4'),
            'DATE4' => Yii::t('app', 'Date4'),
            'TIME4' => Yii::t('app', 'Time4'),
            'EX_SUB5' => Yii::t('app', 'Ex  Sub5'),
            'SUBNAME5' => Yii::t('app', 'Subname5'),
            'DATE5' => Yii::t('app', 'Date5'),
            'TIME5' => Yii::t('app', 'Time5'),
            'EX_SUB6' => Yii::t('app', 'Ex  Sub6'),
            'SUBNAME6' => Yii::t('app', 'Subname6'),
            'DATE6' => Yii::t('app', 'Date6'),
            'TIME6' => Yii::t('app', 'Time6'),
            'EX_SUB7' => Yii::t('app', 'Ex  Sub7'),
            'SUBNAME7' => Yii::t('app', 'Subname7'),
            'DATE7' => Yii::t('app', 'Date7'),
            'TIME7' => Yii::t('app', 'Time7'),
            'NAME' => Yii::t('app', 'Name'),
            'FNAME' => Yii::t('app', 'Fname'),
            'MNAME' => Yii::t('app', 'Mname'),
            'E_T' => Yii::t('app', 'E  T'),
        ];
    }
}
