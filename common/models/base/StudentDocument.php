<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "student_document".
 *
 * @property int $id
 * @property int $student_id
 * @property int $media_id
 * @property int $type
 * @property int $is_approved
 * @property int $modified_by
 * @property int $modified_date
 *
 * @property User $modifiedBy
 * @property Media $media
 * @property Student $student
 */
class StudentDocument extends \yii\db\ActiveRecord
{
    public static function primaryKey()
    {
        return ['student_id', 'media_id', 'type'];
    }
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
            [['student_id', 'media_id', 'type', 'is_approved', 'modified_by', 'modified_date'], 'integer'],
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
            'id' => Yii::t('app', 'ID'),
            'student_id' => Yii::t('app', 'Student ID'),
            'media_id' => Yii::t('app', 'Media ID'),
            'type' => Yii::t('app', 'Type'),
            'is_approved' => Yii::t('app', 'Is Approved'),
            'modified_by' => Yii::t('app', 'Modified By'),
            'modified_date' => Yii::t('app', 'Modified Date'),
        ];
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
    public function getMedia()
    {
        return $this->hasOne(Media::className(), ['id' => 'media_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudent()
    {
        return $this->hasOne(Student::className(), ['id' => 'student_id']);
    }
}
