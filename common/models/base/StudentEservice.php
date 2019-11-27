<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "student_eservice".
 *
 * @property int $id
 * @property string $guid
 * @property int $eservice_id
 * @property int $student_id
 * @property int $student_fees_id
 * @property string $document
 * @property string $previous_details
 * @property string $updated_details
 * @property int $delivery_mode
 * @property string $request_id
 * @property int $previous_media_id
 * @property int $media_id
 * @property string $comments
 * @property int $status
 * @property int $status_on
 * @property int $status_by
 * @property int $verified_on
 * @property int $verified_by
 * @property int $created_by
 * @property int $modified_by
 * @property int $created_on
 * @property int $modified_on
 *
 * @property Notification[] $notifications
 * @property StudentActivity[] $studentActivities
 * @property StudentFee $studentFees
 * @property Student $createdBy
 * @property Eservice $eservice
 * @property Media $media
 * @property Student $modifiedBy
 * @property Media $previousMedia
 * @property Student $student
 * @property StudentWriter[] $studentWriters
 */
class StudentEservice extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'student_eservice';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['eservice_id', 'student_id'], 'required'],
            [['eservice_id', 'student_id', 'student_fees_id', 'delivery_mode', 'previous_media_id', 'media_id', 'status', 'status_on', 'status_by', 'verified_on', 'verified_by', 'created_by', 'modified_by', 'created_on', 'modified_on'], 'integer'],
            [['guid'], 'string', 'max' => 45],
            [['document'], 'string', 'max' => 255],
            [['previous_details', 'updated_details', 'comments'], 'string', 'max' => 1000],
            [['request_id'], 'string', 'max' => 13],
            [['request_id'], 'unique'],
            [['guid'], 'unique'],
            [['student_fees_id'], 'exist', 'skipOnError' => true, 'targetClass' => StudentFee::className(), 'targetAttribute' => ['student_fees_id' => 'id']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => Student::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['eservice_id'], 'exist', 'skipOnError' => true, 'targetClass' => Eservice::className(), 'targetAttribute' => ['eservice_id' => 'id']],
            [['media_id'], 'exist', 'skipOnError' => true, 'targetClass' => Media::className(), 'targetAttribute' => ['media_id' => 'id']],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => Student::className(), 'targetAttribute' => ['modified_by' => 'id']],
            [['previous_media_id'], 'exist', 'skipOnError' => true, 'targetClass' => Media::className(), 'targetAttribute' => ['previous_media_id' => 'id']],
            [['student_id'], 'exist', 'skipOnError' => true, 'targetClass' => Student::className(), 'targetAttribute' => ['student_id' => 'id']],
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
            'eservice_id' => Yii::t('app', 'Eservice ID'),
            'student_id' => Yii::t('app', 'Student ID'),
            'student_fees_id' => Yii::t('app', 'Student Fees ID'),
            'document' => Yii::t('app', 'Document'),
            'previous_details' => Yii::t('app', 'Previous Details'),
            'updated_details' => Yii::t('app', 'Updated Details'),
            'delivery_mode' => Yii::t('app', 'Delivery Mode'),
            'request_id' => Yii::t('app', 'Request ID'),
            'previous_media_id' => Yii::t('app', 'Previous Media ID'),
            'media_id' => Yii::t('app', 'Media ID'),
            'comments' => Yii::t('app', 'Comments'),
            'status' => Yii::t('app', 'Status'),
            'status_on' => Yii::t('app', 'Status On'),
            'status_by' => Yii::t('app', 'Status By'),
            'verified_on' => Yii::t('app', 'Verified On'),
            'verified_by' => Yii::t('app', 'Verified By'),
            'created_by' => Yii::t('app', 'Created By'),
            'modified_by' => Yii::t('app', 'Modified By'),
            'created_on' => Yii::t('app', 'Created On'),
            'modified_on' => Yii::t('app', 'Modified On'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getNotifications()
    {
        return $this->hasMany(Notification::className(), ['student_eservice_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentActivities()
    {
        return $this->hasMany(StudentActivity::className(), ['student_eservice_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentFees()
    {
        return $this->hasOne(StudentFee::className(), ['id' => 'student_fees_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(Student::className(), ['id' => 'created_by']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEservice()
    {
        return $this->hasOne(Eservice::className(), ['id' => 'eservice_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMedia()
    {
        return $this->hasOne(Media::className(), ['id' => 'media_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getModifiedBy()
    {
        return $this->hasOne(Student::className(), ['id' => 'modified_by']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPreviousMedia()
    {
        return $this->hasOne(Media::className(), ['id' => 'previous_media_id']);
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
    public function getStudentWriters()
    {
        return $this->hasMany(StudentWriter::className(), ['student_eservice_id' => 'id']);
    }
}
