<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "dashboard_notification_detail".
 *
 * @property int $id
 * @property int $notification_id
 * @property int $reference_type
 * @property int $reference_id
 * @property int|null $academic_year_code
 * @property int|null $stream_code
 * @property int|null $block_code
 * @property int|null $course_code
 * @property int|null $application_status
 * @property int|null $pay_status
 * @property int $is_active
 * @property int|null $created_by
 * @property int|null $modified_by
 * @property int|null $created_on
 * @property int|null $modified_on
 *
 * @property AcademicYear $academicYearCode
 * @property Block $blockCode
 * @property Course $courseCode
 * @property DashboardNotification $notification
 * @property Stream $streamCode
 */
class DashboardNotificationDetail extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'dashboard_notification_detail';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['notification_id', 'reference_id'], 'required'],
            [['notification_id', 'reference_type', 'reference_id', 'academic_year_code', 'stream_code', 'block_code', 'course_code', 'application_status', 'pay_status', 'is_active', 'created_by', 'modified_by', 'created_on', 'modified_on'], 'integer'],
            [['academic_year_code'], 'exist', 'skipOnError' => true, 'targetClass' => AcademicYear::className(), 'targetAttribute' => ['academic_year_code' => 'code']],
            [['block_code'], 'exist', 'skipOnError' => true, 'targetClass' => Block::className(), 'targetAttribute' => ['block_code' => 'code']],
            [['course_code'], 'exist', 'skipOnError' => true, 'targetClass' => Course::className(), 'targetAttribute' => ['course_code' => 'code']],
            [['notification_id'], 'exist', 'skipOnError' => true, 'targetClass' => DashboardNotification::className(), 'targetAttribute' => ['notification_id' => 'id']],
            [['stream_code'], 'exist', 'skipOnError' => true, 'targetClass' => Stream::className(), 'targetAttribute' => ['stream_code' => 'code']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'notification_id' => 'Notification ID',
            'reference_type' => 'Reference Type',
            'reference_id' => 'Reference ID',
            'academic_year_code' => 'Academic Year Code',
            'stream_code' => 'Stream Code',
            'block_code' => 'Block Code',
            'course_code' => 'Course Code',
            'application_status' => 'Application Status',
            'pay_status' => 'Pay Status',
            'is_active' => 'Is Active',
            'created_by' => 'Created By',
            'modified_by' => 'Modified By',
            'created_on' => 'Created On',
            'modified_on' => 'Modified On',
        ];
    }

    /**
     * Gets query for [[AcademicYearCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAcademicYearCode()
    {
        return $this->hasOne(AcademicYear::className(), ['code' => 'academic_year_code']);
    }

    /**
     * Gets query for [[BlockCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBlockCode()
    {
        return $this->hasOne(Block::className(), ['code' => 'block_code']);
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
     * Gets query for [[Notification]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getNotification()
    {
        return $this->hasOne(DashboardNotification::className(), ['id' => 'notification_id']);
    }

    /**
     * Gets query for [[StreamCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStreamCode()
    {
        return $this->hasOne(Stream::className(), ['code' => 'stream_code']);
    }
}