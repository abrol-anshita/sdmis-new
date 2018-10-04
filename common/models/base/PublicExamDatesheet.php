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
 * @property string $is_overseas
 * @property int $created_by
 * @property int $created_on
 * @property int $modified_by
 * @property int $modified_on
 *
 * @property Subject $subjectCode
 * @property User $createdBy
 * @property User $modifiedBy
 * @property StExamAttendance[] $stExamAttendances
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
            [['id', 'date1', 'created_by'], 'required'],
            [['id', 'subject_code', 'created_by', 'created_on', 'modified_by', 'modified_on'], 'integer'],
            [['date1'], 'safe'],
            [['is_overseas'], 'string'],
            [['guid'], 'string', 'max' => 40],
            [['id'], 'unique'],
            [['subject_code'], 'exist', 'skipOnError' => true, 'targetClass' => Subject::className(), 'targetAttribute' => ['subject_code' => 'code']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['modified_by' => 'id']],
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
            'is_overseas' => Yii::t('app', 'Is Overseas'),
            'created_by' => Yii::t('app', 'Created By'),
            'created_on' => Yii::t('app', 'Created On'),
            'modified_by' => Yii::t('app', 'Modified By'),
            'modified_on' => Yii::t('app', 'Modified On'),
        ];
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
    public function getStExamAttendances()
    {
        return $this->hasMany(StExamAttendance::className(), ['exam_date' => 'date1']);
    }
}
