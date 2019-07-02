<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "student_previous_subject".
 *
 * @property int $student_id
 * @property int $subject_code
 * @property string $subject_name
 * @property int $is_transfer_of_credit
 * @property double $transfer_of_credit_thory_mark
 * @property double $transfer_of_credit_practical_mark
 * @property int $transfer_of_credit_status
 * @property int $modified_by
 * @property int $created_by
 * @property int $modified_on
 * @property int $created_on
 *
 * @property Student $student
 * @property Subject $subjectCode
 */
class StudentPreviousSubject extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'student_previous_subject';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['student_id'], 'required'],
            [['student_id', 'subject_code', 'is_transfer_of_credit', 'transfer_of_credit_status', 'modified_by', 'created_by', 'modified_on', 'created_on'], 'integer'],
            [['transfer_of_credit_thory_mark', 'transfer_of_credit_practical_mark'], 'number'],
            [['subject_name'], 'string', 'max' => 255],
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
            'student_id' => 'Student ID',
            'subject_code' => 'Subject Code',
            'subject_name' => 'Subject Name',
            'is_transfer_of_credit' => 'Is Transfer Of Credit',
            'transfer_of_credit_thory_mark' => 'Transfer Of Credit Thory Mark',
            'transfer_of_credit_practical_mark' => 'Transfer Of Credit Practical Mark',
            'transfer_of_credit_status' => 'Transfer Of Credit Status',
            'modified_by' => 'Modified By',
            'created_by' => 'Created By',
            'modified_on' => 'Modified On',
            'created_on' => 'Created On',
        ];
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
