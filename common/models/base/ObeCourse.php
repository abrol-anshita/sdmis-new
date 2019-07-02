<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "obe_course".
 *
 * @property string $level
 * @property string $guid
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
 * @property ObeCourseGroup[] $obeCourseGroups
 * @property ObeSubject[] $obeSubjects
 */
class ObeCourse extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'obe_course';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['level', 'guid', 'created_by', 'modified_by'], 'required'],
            [['is_active', 'is_deleted', 'created_on', 'created_by', 'modified_on', 'modified_by'], 'integer'],
            [['level'], 'string', 'max' => 1],
            [['guid'], 'string', 'max' => 40],
            [['name'], 'string', 'max' => 30],
            [['guid'], 'unique'],
            [['name'], 'unique'],
            [['level'], 'unique'],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['modified_by' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'level' => Yii::t('app', 'Level'),
            'guid' => Yii::t('app', 'Guid'),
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
    public function getObeCourseGroups()
    {
        return $this->hasMany(ObeCourseGroup::className(), ['obe_level' => 'level']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getObeSubjects()
    {
        return $this->hasMany(ObeSubject::className(), ['obe_level' => 'level']);
    }
}
