<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "download_examination_paper".
 *
 * @property int $id
 * @property int $examination_paper_id
 * @property int $user_id
 * @property string $ipaddress
 * @property string $datetime
 * @property string $useragent
 * @property string $origin
 * @property int $created_on
 *
 * @property User $user
 * @property ExaminationPaper $examinationPaper
 */
class DownloadExaminationPaper extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'download_examination_paper';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['examination_paper_id', 'user_id', 'created_on'], 'integer'],
            [['datetime'], 'safe'],
            [['ipaddress', 'useragent', 'origin'], 'string', 'max' => 255],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_id' => 'id']],
            [['examination_paper_id'], 'exist', 'skipOnError' => true, 'targetClass' => ExaminationPaper::className(), 'targetAttribute' => ['examination_paper_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'examination_paper_id' => Yii::t('app', 'Examination Paper ID'),
            'user_id' => Yii::t('app', 'User ID'),
            'ipaddress' => Yii::t('app', 'Ipaddress'),
            'datetime' => Yii::t('app', 'Datetime'),
            'useragent' => Yii::t('app', 'Useragent'),
            'origin' => Yii::t('app', 'Origin'),
            'created_on' => Yii::t('app', 'Created On'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::className(), ['id' => 'user_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getExaminationPaper()
    {
        return $this->hasOne(ExaminationPaper::className(), ['id' => 'examination_paper_id']);
    }
}
