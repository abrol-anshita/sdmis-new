<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "student_result_correction".
 *
 * @property int $id
 * @property string $guid
 * @property string $exam_year
 * @property string $exam_block
 * @property int $result_correction_id
 * @property int $student_id
 * @property int $subject_code
 * @property int $student_fee_id
 * @property string|null $previous_details
 * @property string|null $updated_details
 * @property string|null $request_id
 * @property int|null $mapped_centre_code
 * @property int|null $assigned_user_id
 * @property string|null $comments
 * @property int $status
 * @property int|null $status_on
 * @property int|null $status_by
 * @property int|null $verified_on
 * @property int|null $verified_by
 * @property int|null $created_by
 * @property int|null $created_on
 *
 * @property User $assignedUser
 * @property Student $createdBy
 * @property LogStudentResultCorrection[] $logStudentResultCorrections
 * @property Regional $mappedCentreCode
 * @property ResultCorrection $resultCorrection
 * @property Student $student
 * @property StudentFee $studentFee
 * @property StudentResultCorrectionDocument[] $studentResultCorrectionDocuments
 * @property Subject $subjectCode
 */
class StudentResultCorrection extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'student_result_correction';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['guid', 'result_correction_id', 'student_id', 'subject_code', 'student_fee_id'], 'required'],
            [['exam_year','exam_block','result_correction_id', 'student_id', 'subject_code', 'student_fee_id', 'mapped_centre_code', 'assigned_user_id', 'status', 'status_on', 'status_by', 'verified_on', 'verified_by', 'created_by', 'created_on'], 'integer'],
            [['guid'], 'string', 'max' => 36],
            [['previous_details', 'updated_details', 'comments'], 'string', 'max' => 500],
            [['request_id'], 'string', 'max' => 13],
            [['guid'], 'unique'],
            [['request_id'], 'unique'],
            [['mapped_centre_code'], 'exist', 'skipOnError' => true, 'targetClass' => Regional::className(), 'targetAttribute' => ['mapped_centre_code' => 'code']],
            [['assigned_user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['assigned_user_id' => 'id']],
            [['result_correction_id'], 'exist', 'skipOnError' => true, 'targetClass' => ResultCorrection::className(), 'targetAttribute' => ['result_correction_id' => 'id']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => Student::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['student_fee_id'], 'exist', 'skipOnError' => true, 'targetClass' => StudentFee::className(), 'targetAttribute' => ['student_fee_id' => 'id']],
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
            'id' => 'ID',
            'guid' => 'Guid',
            'exam_year' => 'Exam Year',
            'exam_block' => 'Exam Block',
            'result_correction_id' => 'Result Correction ID',
            'student_id' => 'Student ID',
            'subject_code' => 'Subject Code',
            'student_fee_id' => 'Student Fee ID',
            'previous_details' => 'Previous Details',
            'updated_details' => 'Updated Details',
            'request_id' => 'Request ID',
            'mapped_centre_code' => 'Mapped Centre Code',
            'assigned_user_id' => 'Assigned User ID',
            'comments' => 'Comments',
            'status' => 'Status',
            'status_on' => 'Status On',
            'status_by' => 'Status By',
            'verified_on' => 'Verified On',
            'verified_by' => 'Verified By',
            'created_by' => 'Created By',
            'created_on' => 'Created On',
        ];
    }

    /**
     * Gets query for [[AssignedUser]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAssignedUser()
    {
        return $this->hasOne(User::className(), ['id' => 'assigned_user_id']);
    }

    /**
     * Gets query for [[CreatedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(Student::className(), ['id' => 'created_by']);
    }

    /**
     * Gets query for [[LogStudentResultCorrections]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLogStudentResultCorrections()
    {
        return $this->hasMany(LogStudentResultCorrection::className(), ['student_result_correction_id' => 'id']);
    }

    /**
     * Gets query for [[MappedCentreCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMappedCentreCode()
    {
        return $this->hasOne(Regional::className(), ['code' => 'mapped_centre_code']);
    }

    /**
     * Gets query for [[ResultCorrection]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getResultCorrection()
    {
        return $this->hasOne(ResultCorrection::className(), ['id' => 'result_correction_id']);
    }

    /**
     * Gets query for [[Student]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudent()
    {
        return $this->hasOne(Student::className(), ['id' => 'student_id']);
    }

    /**
     * Gets query for [[StudentFee]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentFee()
    {
        return $this->hasOne(StudentFee::className(), ['id' => 'student_fee_id']);
    }

    /**
     * Gets query for [[StudentResultCorrectionDocuments]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentResultCorrectionDocuments()
    {
        return $this->hasMany(StudentResultCorrectionDocument::className(), ['student_result_correction_id' => 'id']);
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
    
    /**
     * Gets query for [[StudentSubject]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentSubject()
    {
        return $this->hasOne(StudentSubject::className(), ['student_id' => 'student_id']);
    }
}
