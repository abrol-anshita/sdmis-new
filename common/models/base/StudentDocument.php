<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "student_document".
 *
 * @property int $student_id
 * @property int $media_id
 * @property string $comment
 * @property int $approved_by
 * @property int $approved_date
 *
 * @property User $approvedBy
 * @property Media $media
 * @property Student $student
 */
class StudentDocument extends \yii\db\ActiveRecord
{
    public static function primaryKey() {
        return ['student_id', 'media_id'];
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
            [['student_id', 'media_id', 'approved_by', 'approved_date', 'type'], 'integer'],
            [['comment'], 'string'],
            [['approved_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['approved_by' => 'id']],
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
            'student_id' => Yii::t('app', 'Student ID'),
            'media_id' => Yii::t('app', 'Media ID'),
            'comment' => Yii::t('app', 'Comment'),
            'approved_by' => Yii::t('app', 'Approved By'),
            'approved_date' => Yii::t('app', 'Approved Date'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getApprovedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'approved_by']);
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
