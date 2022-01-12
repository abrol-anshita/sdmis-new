<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "mst_qualification".
 *
 * @property int $id
 * @property string|null $guid
 * @property string $name
 * @property int $display_order
 * @property int|null $parent_id
 * @property int $is_active
 * @property int|null $is_deleted
 * @property int|null $created_by
 * @property int|null $created_on
 * @property int|null $modified_by
 * @property int|null $modified_on
 *
 * @property User $createdBy
 * @property User $modifiedBy
 * @property MstQualification[] $mstQualifications
 * @property MstQualification $parent
 * @property SubjectExpertQualification[] $subjectExpertQualifications
 */
class MstQualification extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'mst_qualification';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'display_order'], 'required'],
            [['display_order', 'parent_id', 'is_active', 'is_deleted', 'created_by', 'created_on', 'modified_by', 'modified_on'], 'integer'],
            [['guid'], 'string', 'max' => 36],
            [['name'], 'string', 'max' => 255],
            [['guid'], 'unique'],
            [['parent_id', 'name'], 'unique', 'targetAttribute' => ['parent_id', 'name']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['modified_by' => 'id']],
            [['parent_id'], 'exist', 'skipOnError' => true, 'targetClass' => MstQualification::className(), 'targetAttribute' => ['parent_id' => 'id']],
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
            'name' => 'Name',
            'display_order' => 'Display Order',
            'parent_id' => 'Parent ID',
            'is_active' => 'Is Active',
            'is_deleted' => 'Is Deleted',
            'created_by' => 'Created By',
            'created_on' => 'Created On',
            'modified_by' => 'Modified By',
            'modified_on' => 'Modified On',
        ];
    }

    /**
     * Gets query for [[CreatedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'created_by']);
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
     * Gets query for [[MstQualifications]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMstQualifications()
    {
        return $this->hasMany(MstQualification::className(), ['parent_id' => 'id']);
    }

    /**
     * Gets query for [[Parent]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getParent()
    {
        return $this->hasOne(MstQualification::className(), ['id' => 'parent_id']);
    }

    /**
     * Gets query for [[SubjectExpertQualifications]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectExpertQualifications()
    {
        return $this->hasMany(SubjectExpertQualification::className(), ['qualification_degree_id' => 'id']);
    }
}
