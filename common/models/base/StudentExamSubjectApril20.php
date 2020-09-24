<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "student_exam_subject_april20".
 *
 * @property int $id
 * @property int $student_id
 * @property int $subject_code
 * @property int $restricted_category 1-admission_expire, 2-less than 2 year gap, 3-subject not eligible in this exam session, 4-more than one subject on a day
 * @property int $is_consent
 * @property int $is_paid
 * @property int $regional_centre_code
 * @property int $modified_on
 * @property int $created_on
 *
 * @property Regional $regionalCentreCode
 * @property Student $student
 * @property Subject $subjectCode
 */
class StudentExamSubjectApril20 extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'student_exam_subject_april20';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['student_id', 'subject_code', 'restricted_category', 'is_consent', 'is_paid', 'regional_centre_code', 'modified_on', 'created_on'], 'integer'],
            [['subject_code'], 'required'],
            [['regional_centre_code'], 'exist', 'skipOnError' => true, 'targetClass' => Regional::className(), 'targetAttribute' => ['regional_centre_code' => 'code']],
            [['student_id'], 'exist', 'skipOnError' => true, 'targetClass' => Student::className(), 'targetAttribute' => ['student_id' => 'id']],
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
            'student_id' => Yii::t('app', 'Student ID'),
            'subject_code' => Yii::t('app', 'Subject Code'),
            'restricted_category' => Yii::t('app', 'Restricted Category'),
            'is_consent' => Yii::t('app', 'Is Consent'),
            'is_paid' => Yii::t('app', 'Is Paid'),
            'regional_centre_code' => Yii::t('app', 'Regional Centre Code'),
            'modified_on' => Yii::t('app', 'Modified On'),
            'created_on' => Yii::t('app', 'Created On'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getRegionalCentreCode()
    {
        return $this->hasOne(Regional::className(), ['code' => 'regional_centre_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudent()
    {
        return $this->hasOne(Student::className(), ['id' => 'student_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectCode()
    {
        return $this->hasOne(Subject::className(), ['code' => 'subject_code']);
    }
}
