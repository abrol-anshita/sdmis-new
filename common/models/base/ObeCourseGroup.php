<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "obe_course_group".
 *
 * @property int $id
 * @property string $guid
 * @property string $obe_level
 * @property string $name
 * @property int $is_active
 * @property int $is_deleted
 * @property int $created_on
 * @property int $created_by
 * @property int $modified_on
 * @property int $modified_by
 *
 * @property User $createdBy
 * @property User $modifiedBy
 * @property ObeCourse $obeLevel
 * @property ObeCourseGroupSubject[] $obeCourseGroupSubjects
 * @property ObeSubject[] $subjectCodes
 */
class ObeCourseGroup extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'obe_course_group';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['guid', 'obe_level', 'name', 'created_by', 'modified_by'], 'required'],
            [['is_active', 'is_deleted', 'created_on', 'created_by', 'modified_on', 'modified_by'], 'integer'],
            [['guid'], 'string', 'max' => 40],
            [['obe_level'], 'string', 'max' => 1],
            [['name'], 'string', 'max' => 30],
            [['guid'], 'unique'],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['modified_by' => 'id']],
            [['obe_level'], 'exist', 'skipOnError' => true, 'targetClass' => ObeCourse::className(), 'targetAttribute' => ['obe_level' => 'level']],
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
            'obe_level' => Yii::t('app', 'Obe Level'),
            'name' => Yii::t('app', 'Name'),
            'is_active' => Yii::t('app', 'Is Active'),
            'is_deleted' => Yii::t('app', 'Is Deleted'),
            'created_on' => Yii::t('app', 'Created On'),
            'created_by' => Yii::t('app', 'Created By'),
            'modified_on' => Yii::t('app', 'Modified On'),
            'modified_by' => Yii::t('app', 'Modified By'),
        ];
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
    public function getObeLevel()
    {
        return $this->hasOne(ObeCourse::className(), ['level' => 'obe_level']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getObeCourseGroupSubjects()
    {
        return $this->hasMany(ObeCourseGroupSubject::className(), ['course_group_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectCodes()
    {
        return $this->hasMany(ObeSubject::className(), ['code' => 'subject_code'])->viaTable('obe_course_group_subject', ['course_group_id' => 'id']);
    }
}
