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
 * @property string|null $date
 * @property int|null $is_verified
 * @property string|null $filename
 * @property resource|null $filecontent
 * @property string|null $hash_password
 * @property int $created_by
 * @property int|null $created_on
 *
 * @property Course $courseCode
 * @property User $createdBy
 * @property DownloadExaminationPaper[] $downloadExaminationPapers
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
            [['guid', 'course_code', 'subject_code', 'created_by'], 'required'],
            [['course_code', 'subject_code', 'is_verified', 'created_by', 'created_on'], 'integer'],
            [['date'], 'safe'],
            [['filecontent'], 'string'],
            [['guid'], 'string', 'max' => 36],
            [['filename', 'hash_password'], 'string', 'max' => 255],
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
            'id' => 'ID',
            'guid' => 'Guid',
            'course_code' => 'Course Code',
            'subject_code' => 'Subject Code',
            'date' => 'Date',
            'is_verified' => 'Is Verified',
            'filename' => 'Filename',
            'filecontent' => 'Filecontent',
            'hash_password' => 'Hash Password',
            'created_by' => 'Created By',
            'created_on' => 'Created On',
        ];
    }

    /**
     * Gets query for [[CourseCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCourseCode()
    {
        return $this->hasOne(Course::className(), ['code' => 'course_code']);
    }

    /**
     * Gets query for [[CreatedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'created_by']);
    }

    /**
     * Gets query for [[DownloadExaminationPapers]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDownloadExaminationPapers()
    {
        return $this->hasMany(DownloadExaminationPaper::className(), ['examination_paper_id' => 'id']);
    }

    /**
     * Gets query for [[SubjectCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectCode()
    {
        return $this->hasOne(Subject::className(), ['code' => 'subject_code']);
    }
}
