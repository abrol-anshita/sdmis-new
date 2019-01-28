<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "eservice".
 *
 * @property int $id
 * @property string $guid
 * @property int $type
 * @property string $title
 * @property int $valid_upto
 * @property int $validation_type
 * @property int $is_active
 * @property int $is_deleted
 * @property int $created_on
 * @property int $created_by
 * @property int $modified_on
 * @property int $modified_by
 *
 * @property User $createdBy
 * @property User $modifiedBy
 * @property EserviceDetail[] $eserviceDetails
 * @property StudentEservice[] $studentEservices
 */
class Eservice extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'eservice';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['guid', 'type', 'title', 'created_by', 'modified_by'], 'required'],
            [['type', 'valid_upto', 'validation_type', 'is_active', 'is_deleted', 'created_on', 'created_by', 'modified_on', 'modified_by'], 'integer'],
            [['guid'], 'string', 'max' => 40],
            [['title'], 'string', 'max' => 2000],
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
            'type' => 'Type',
            'title' => 'Title',
            'valid_upto' => 'Valid Upto',
            'validation_type' => 'Validation Type',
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
    public function getEserviceDetails()
    {
        return $this->hasMany(EserviceDetail::className(), ['eservice_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentEservices()
    {
        return $this->hasMany(StudentEservice::className(), ['eservice_id' => 'id']);
    }
}
