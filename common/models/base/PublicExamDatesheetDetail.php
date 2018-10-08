<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "public_exam_datesheet_detail".
 *
 * @property int $id
 * @property string $guid
 * @property int $public_exam_center_code
 * @property int $public_exam_datesheet_id
 * @property int $public_sub_exam_center_code
 * @property int $attendance_flag
 * @property int $total_students
 * @property int $total_present
 * @property int $total_absent
 * @property int $total_unfair
 * @property int $modified_by
 * @property int $created_by
 * @property int $modified_on
 * @property int $created_on
 *
 * @property PublicExamDatesheet $publicExamDatesheet
 * @property User $createdBy
 * @property User $modifiedBy
 * @property PublicExamCenter $publicExamCenterCode
 * @property PublicSubExamCenter $publicSubExamCenterCode
 */
class PublicExamDatesheetDetail extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'public_exam_datesheet_detail';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['guid', 'public_exam_center_code', 'created_by'], 'required'],
            [['public_exam_center_code', 'public_exam_datesheet_id', 'public_sub_exam_center_code', 'attendance_flag', 'total_students', 'total_present', 'total_absent', 'total_unfair', 'modified_by', 'created_by', 'modified_on', 'created_on'], 'integer'],
            [['guid'], 'string', 'max' => 40],
            [['guid'], 'unique'],
            [['public_exam_datesheet_id'], 'exist', 'skipOnError' => true, 'targetClass' => PublicExamDatesheet::className(), 'targetAttribute' => ['public_exam_datesheet_id' => 'id']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['modified_by' => 'id']],
            [['public_exam_center_code'], 'exist', 'skipOnError' => true, 'targetClass' => PublicExamCenter::className(), 'targetAttribute' => ['public_exam_center_code' => 'code']],
            [['public_sub_exam_center_code'], 'exist', 'skipOnError' => true, 'targetClass' => PublicSubExamCenter::className(), 'targetAttribute' => ['public_sub_exam_center_code' => 'code']],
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
            'public_exam_center_code' => Yii::t('app', 'Public Exam Center Code'),
            'public_exam_datesheet_id' => Yii::t('app', 'Public Exam Datesheet ID'),
            'public_sub_exam_center_code' => Yii::t('app', 'Public Sub Exam Center Code'),
            'attendance_flag' => Yii::t('app', 'Attendance Flag'),
            'total_students' => Yii::t('app', 'Total Students'),
            'total_present' => Yii::t('app', 'Total Present'),
            'total_absent' => Yii::t('app', 'Total Absent'),
            'total_unfair' => Yii::t('app', 'Total Unfair'),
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
    public function getPublicExamCenterCode()
    {
        return $this->hasOne(PublicExamCenter::className(), ['code' => 'public_exam_center_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPublicSubExamCenterCode()
    {
        return $this->hasOne(PublicSubExamCenter::className(), ['code' => 'public_sub_exam_center_code']);
    }
}
