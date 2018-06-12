<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "examination_paper".
 *
 * @property int $id
 * @property string $guid
 * @property int $course_code
 * @property int $subject_code
 * @property string $date
 * @property int $is_verified
 * @property string $filename
 * @property resource $filecontent
 * @property int $created_by
 * @property int $created_on
 *
 * @property Course $courseCode
 * @property User $createdBy
 * @property Subject $subjectCode
 */
class ExaminationPaper extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'examination_paper';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['course_code', 'subject_code', 'is_verified', 'created_by', 'created_on'], 'integer'],
            [['date'], 'safe'],
            [['filecontent'], 'string'],
            [['guid'], 'string', 'max' => 36],
            [['filename'], 'string', 'max' => 255],
            [['guid'], 'unique'],
            [['course_code'], 'exist', 'skipOnError' => true, 'targetClass' => Course::className(), 'targetAttribute' => ['course_code' => 'code']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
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
            'course_code' => Yii::t('app', 'Course Code'),
            'subject_code' => Yii::t('app', 'Subject Code'),
            'date' => Yii::t('app', 'Date'),
            'is_verified' => Yii::t('app', 'Is Verified'),
            'filename' => Yii::t('app', 'Filename'),
            'filecontent' => Yii::t('app', 'Filecontent'),
            'created_by' => Yii::t('app', 'Created By'),
            'created_on' => Yii::t('app', 'Created On'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCourseCode()
    {
        return $this->hasOne(Course::className(), ['code' => 'course_code']);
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
    public function getSubjectCode()
    {
        return $this->hasOne(Subject::className(), ['code' => 'subject_code']);
    }
}
