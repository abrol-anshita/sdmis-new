<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "student_document".
 *
 * @property int $id
 * @property int $student_id
 * @property int $media_id
 * @property int|null $type
 * @property int|null $is_approved
 * @property int|null $modified_by
 * @property int|null $modified_on
 * @property int|null $created_by
 * @property int|null $created_on
 * @property int|null $created_by_type
 *
 * @property Media $media
 * @property User $modifiedBy
 * @property Notification[] $notifications
 * @property Student $student
 */
class StudentDocument extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'student_document';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['student_id', 'media_id'], 'required'],
            [['student_id', 'media_id', 'type', 'is_approved', 'modified_by', 'modified_on', 'created_by', 'created_on', 'created_by_type'], 'integer'],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['modified_by' => 'id']],
            [['media_id'], 'exist', 'skipOnError' => true, 'targetClass' => Media::className(), 'targetAttribute' => ['media_id' => 'id']],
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
            'student_id' => 'Student ID',
            'media_id' => 'Media ID',
            'type' => 'Type',
            'is_approved' => 'Is Approved',
            'modified_by' => 'Modified By',
            'modified_on' => 'Modified On',
            'created_by' => 'Created By',
            'created_on' => 'Created On',
            'created_by_type' => 'Created By Type',
        ];
    }

    /**
     * Gets query for [[Media]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMedia()
    {
        return $this->hasOne(Media::className(), ['id' => 'media_id']);
    }

    /**
     * Gets query for [[ModifiedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getModifiedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'modified_by']);
    }

    /**
     * Gets query for [[Notifications]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getNotifications()
    {
        return $this->hasMany(Notification::className(), ['student_document_id' => 'id']);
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
}
