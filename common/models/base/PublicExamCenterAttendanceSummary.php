<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "public_exam_center_attendance_summary".
 *
 * @property int $id
 * @property string $guid
 * @property int $public_exam_center_id
 * @property int $public_sub_exam_center_id
 * @property int $public_exam_datesheet_id
 * @property int $attendance_flag
 * @property int $total_students
 * @property int $total_present
 * @property int $total_absent
 * @property int $total_unfair
 * @property int $total_qr_attendance
 * @property int $modified_by
 * @property int $created_by
 * @property int $modified_on
 * @property int $created_on
 *
 * @property PublicExamDatesheet $publicExamDatesheet
 * @property User $createdBy
 * @property User $modifiedBy
 * @property PublicExamCenter $publicExamCenter
 * @property PublicSubExamCenter $publicSubExamCenter
 */
class PublicExamCenterAttendanceSummary extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'public_exam_center_attendance_summary';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['guid', 'public_exam_center_id', 'public_sub_exam_center_id', 'public_exam_datesheet_id', 'created_by'], 'required'],
            [['public_exam_center_id', 'public_sub_exam_center_id', 'public_exam_datesheet_id', 'attendance_flag', 'total_students', 'total_present', 'total_absent', 'total_unfair', 'total_qr_attendance', 'modified_by', 'created_by', 'modified_on', 'created_on'], 'integer'],
            [['guid'], 'string', 'max' => 40],
            [['guid'], 'unique'],
            [['public_exam_center_id', 'public_sub_exam_center_id', 'public_exam_datesheet_id'], 'unique', 'targetAttribute' => ['public_exam_center_id', 'public_sub_exam_center_id', 'public_exam_datesheet_id']],
            [['public_exam_datesheet_id'], 'exist', 'skipOnError' => true, 'targetClass' => PublicExamDatesheet::className(), 'targetAttribute' => ['public_exam_datesheet_id' => 'id']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['modified_by' => 'id']],
            [['public_exam_center_id'], 'exist', 'skipOnError' => true, 'targetClass' => PublicExamCenter::className(), 'targetAttribute' => ['public_exam_center_id' => 'id']],
            [['public_sub_exam_center_id'], 'exist', 'skipOnError' => true, 'targetClass' => PublicSubExamCenter::className(), 'targetAttribute' => ['public_sub_exam_center_id' => 'id']],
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
            'public_exam_center_id' => Yii::t('app', 'Public Exam Center ID'),
            'public_sub_exam_center_id' => Yii::t('app', 'Public Sub Exam Center ID'),
            'public_exam_datesheet_id' => Yii::t('app', 'Public Exam Datesheet ID'),
            'attendance_flag' => Yii::t('app', 'Attendance Flag'),
            'total_students' => Yii::t('app', 'Total Students'),
            'total_present' => Yii::t('app', 'Total Present'),
            'total_absent' => Yii::t('app', 'Total Absent'),
            'total_unfair' => Yii::t('app', 'Total Unfair'),
            'total_qr_attendance' => Yii::t('app', 'Total Qr Attendance'),
            'modified_by' => Yii::t('app', 'Modified By'),
            'created_by' => Yii::t('app', 'Created By'),
            'modified_on' => Yii::t('app', 'Modified On'),
            'created_on' => Yii::t('app', 'Created On'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPublicExamDatesheet()
    {
        return $this->hasOne(PublicExamDatesheet::className(), ['id' => 'public_exam_datesheet_id']);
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
    public function getPublicExamCenter()
    {
        return $this->hasOne(PublicExamCenter::className(), ['id' => 'public_exam_center_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPublicSubExamCenter()
    {
        return $this->hasOne(PublicSubExamCenter::className(), ['id' => 'public_sub_exam_center_id']);
    }
}
