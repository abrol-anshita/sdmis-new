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
 * @property int $created_by
 * @property int $modified_by
 * @property int $created_on
 * @property int $modified_on
 *
 * @property StudentFee $studentFees
 * @property Student $createdBy
 * @property Eservice $eservice
 * @property Media $media
 * @property Student $modifiedBy
 * @property Media $previousMedia
 * @property Student $student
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
            [['eservice_id', 'student_id', 'student_fees_id', 'delivery_mode', 'previous_media_id', 'media_id', 'status', 'status_on', 'status_by', 'created_by', 'modified_by', 'created_on', 'modified_on'], 'integer'],
            [['guid'], 'string', 'max' => 45],
            [['document', 'previous_details', 'updated_details', 'comments'], 'string', 'max' => 255],
            [['request_id'], 'string', 'max' => 13],
            [['request_id'], 'unique'],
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
            'id' => 'ID',
            'guid' => 'Guid',
            'eservice_id' => 'Eservice ID',
            'student_id' => 'Student ID',
            'student_fees_id' => 'Student Fees ID',
            'document' => 'Document',
            'previous_details' => 'Previous Details',
            'updated_details' => 'Updated Details',
            'delivery_mode' => 'Delivery Mode',
            'request_id' => 'Request ID',
            'previous_media_id' => 'Previous Media ID',
            'media_id' => 'Media ID',
            'comments' => 'Comments',
            'status' => 'Status',
            'status_on' => 'Status On',
            'status_by' => 'Status By',
            'created_by' => 'Created By',
            'modified_by' => 'Modified By',
            'created_on' => 'Created On',
            'modified_on' => 'Modified On',
        ];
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
}
