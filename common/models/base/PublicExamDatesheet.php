<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "public_exam_datesheet".
 *
 * @property int $id
 * @property string $guid
 * @property int $subject_code
 * @property string $date1
 * @property int $created_by
 * @property int $created_on
 * @property int $modified_by
 * @property int $modified_on
 * @property int $is_overseas
 *
 * @property User $createdBy
 * @property User $modifiedBy
 * @property Subject $subjectCode
 * @property PublicExamDatesheetDetail[] $publicExamDatesheetDetails
 */
class PublicExamDatesheet extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'public_exam_datesheet';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['guid', 'date1'], 'required'],
            [['subject_code', 'created_by', 'created_on', 'modified_by', 'modified_on', 'is_overseas'], 'integer'],
            [['date1'], 'safe'],
            [['guid'], 'string', 'max' => 40],
            [['guid'], 'unique'],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['modified_by' => 'id']],
            [['subject_code'], 'exist', 'skipOnError' => true, 'targetClass' => Subject::className(), 'targetAttribute' => ['subject_code' => 'code']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'guid' => Yii::t('app', 'Guid'),
            'subject_code' => Yii::t('app', 'Subject Code'),
            'date1' => Yii::t('app', 'Date1'),
            'created_by' => Yii::t('app', 'Created By'),
            'created_on' => Yii::t('app', 'Created On'),
            'modified_by' => Yii::t('app', 'Modified By'),
            'modified_on' => Yii::t('app', 'Modified On'),
            'is_overseas' => Yii::t('app', 'Is Overseas'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'created_by']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getModifiedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'modified_by']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectCode()
    {
        return $this->hasOne(Subject::className(), ['code' => 'subject_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPublicExamDatesheetDetails()
    {
        return $this->hasMany(PublicExamDatesheetDetail::className(), ['public_exam_datesheet_id' => 'id']);
    }
}
