<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "list_type".
 *
 * @property int $id
 * @property string $guid
 * @property string $type
 * @property string $name
 * @property string $description
 * @property int $display_order
 * @property int $is_active
 * @property int $is_deleted
 * @property int $modified_by
 * @property int $created_by
 * @property int $modified_on
 * @property int $created_on
 *
 * @property User $createdBy
 * @property User $modifiedBy
 * @property Student[] $students
 * @property Student[] $students0
 * @property Student[] $students1
 * @property Student[] $students2
 * @property Student[] $students3
 * @property Student[] $students4
 * @property Student[] $students5
 * @property Student[] $students6
 * @property Student[] $students7
 * @property Student[] $students8
 * @property Student[] $students9
 * @property Student[] $students10
 * @property Student[] $students11
 * @property Student[] $students12
 * @property Student[] $students13
 * @property Student[] $students14
 */
class ListType extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'list_type';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['guid', 'type'], 'required'],
            [['display_order', 'is_active', 'is_deleted', 'modified_by', 'created_by', 'modified_on', 'created_on'], 'integer'],
            [['guid'], 'string', 'max' => 36],
            [['type'], 'string', 'max' => 20],
            [['name'], 'string', 'max' => 255],
            [['description'], 'string', 'max' => 500],
            [['guid'], 'unique'],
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
            'id' => Yii::t('app', 'ID'),
            'guid' => Yii::t('app', 'Guid'),
            'type' => Yii::t('app', 'Type'),
            'name' => Yii::t('app', 'Name'),
            'description' => Yii::t('app', 'Description'),
            'display_order' => Yii::t('app', 'Display Order'),
            'is_active' => Yii::t('app', 'Is Active'),
            'is_deleted' => Yii::t('app', 'Is Deleted'),
            'modified_by' => Yii::t('app', 'Modified By'),
            'created_by' => Yii::t('app', 'Created By'),
            'modified_on' => Yii::t('app', 'Modified On'),
            'created_on' => Yii::t('app', 'Created On'),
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
    public function getStudents()
    {
        return $this->hasMany(Student::className(), ['residence_place_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudents0()
    {
        return $this->hasMany(Student::className(), ['annual_family_income_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudents1()
    {
        return $this->hasMany(Student::className(), ['disability_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudents2()
    {
        return $this->hasMany(Student::className(), ['disadvantage_group_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudents3()
    {
        return $this->hasMany(Student::className(), ['economically_backward_class_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudents4()
    {
        return $this->hasMany(Student::className(), ['extra_curricular_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudents5()
    {
        return $this->hasMany(Student::className(), ['father_educational_qualification_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudents6()
    {
        return $this->hasMany(Student::className(), ['geographical_area_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudents7()
    {
        return $this->hasMany(Student::className(), ['mother_educational_qualification_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudents8()
    {
        return $this->hasMany(Student::className(), ['mother_tongue_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudents9()
    {
        return $this->hasMany(Student::className(), ['nationality_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudents10()
    {
        return $this->hasMany(Student::className(), ['orphan_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudents11()
    {
        return $this->hasMany(Student::className(), ['previous_qualification_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudents12()
    {
        return $this->hasMany(Student::className(), ['religion_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudents13()
    {
        return $this->hasMany(Student::className(), ['social_class_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudents14()
    {
        return $this->hasMany(Student::className(), ['employment_id' => 'id']);
    }
}
