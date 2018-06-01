<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "course_medium".
 *
 * @property int $course_code
 * @property int $medium_code
 * @property int $is_active
 * @property int $is_deleted
 * @property int $created_on
 * @property int $created_by
 * @property int $modified_on
 * @property int $modified_by
 *
 * @property Course $courseCode
 * @property User $createdBy
 * @property Medium $mediumCode
 * @property User $modifiedBy
 */
class CourseMedium extends \yii\db\ActiveRecord
{
    public static function primaryKey()
    {
        return ['course_code', 'medium_code'];
    }
    
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'course_medium';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['course_code', 'medium_code'], 'required'],
            [['course_code', 'medium_code', 'created_on', 'created_by', 'modified_on', 'modified_by'], 'integer'],
            [['is_active', 'is_deleted'], 'integer'],
            [['course_code'], 'exist', 'skipOnError' => true, 'targetClass' => Course::className(), 'targetAttribute' => ['course_code' => 'code']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['medium_code'], 'exist', 'skipOnError' => true, 'targetClass' => Medium::className(), 'targetAttribute' => ['medium_code' => 'code']],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['modified_by' => 'id']],
            [['course_code', 'medium_code'], 'unique', 'targetAttribute' => ['course_code', 'medium_code'], 'comboNotUnique' => 'The combination of Course and Medium has already been taken.'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'course_code' => 'Course Code',
            'medium_code' => 'Medium Code',
            'is_active' => 'Is Active',
            'is_deleted' => 'Is Deleted',
            'created_on' => 'Created On',
            'created_by' => 'Created By',
            'modified_on' => 'Modified On',
            'modified_by' => 'Modified By',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCourseCode()
    {
        return $this->hasOne(Course::className(), ['code' => 'course_code']);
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
    public function getMediumCode()
    {
        return $this->hasOne(Medium::className(), ['code' => 'medium_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getModifiedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'modified_by']);
    }
}
