<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "result_correction".
 *
 * @property int $id
 * @property string $guid
 * @property string $title
 * @property string|null $description
 * @property int $is_forward
 * @property int|null $assessment_type
 * @property int $is_active
 * @property int $is_deleted
 * @property int|null $created_on
 * @property int $created_by
 * @property int|null $modified_on
 * @property int $modified_by
 *
 * @property User $createdBy
 * @property User $modifiedBy
 * @property StudentResultCorrection[] $studentResultCorrections
 */
class ResultCorrection extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'result_correction';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['guid', 'title', 'created_by', 'modified_by'], 'required'],
            [['description'], 'string'],
            [['is_forward', 'assessment_type', 'is_active', 'is_deleted', 'created_on', 'created_by', 'modified_on', 'modified_by'], 'integer'],
            [['guid'], 'string', 'max' => 36],
            [['title'], 'string', 'max' => 500],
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
            'id' => 'ID',
            'guid' => 'Guid',
            'title' => 'Title',
            'description' => 'Description',
            'is_forward' => 'Is Forward',
            'assessment_type' => 'Assessment Type',
            'is_active' => 'Is Active',
            'is_deleted' => 'Is Deleted',
            'created_on' => 'Created On',
            'created_by' => 'Created By',
            'modified_on' => 'Modified On',
            'modified_by' => 'Modified By',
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
     * Gets query for [[StudentResultCorrections]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentResultCorrections()
    {
        return $this->hasMany(StudentResultCorrection::className(), ['result_correction_id' => 'id']);
    }
}
