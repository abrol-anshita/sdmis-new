<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "registration_session".
 *
 * @property int $id
 * @property string $guid
 * @property string $name
 * @property int $is_active
 * @property int $is_deleted
 * @property int $created_on
 * @property int $created_by
 * @property int $modified_on
 * @property int $modified_by
 */
class RegistrationSession extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'registration_session';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['guid', 'name'], 'required'],
            [['created_on', 'created_by', 'modified_on', 'modified_by', 'is_active', 'is_deleted'], 'integer'],
            [['guid'], 'string', 'max' => 40],
            [['name'], 'string', 'max' => 100],
            [['guid'], 'unique'],
            [['name'], 'unique'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'guid' => 'Guid',
            'name' => 'Name',
            'is_active' => 'Is Active',
            'is_deleted' => 'Is Deleted',
            'created_on' => 'Created On',
            'created_by' => 'Created By',
            'modified_on' => 'Modified On',
            'modified_by' => 'Modified By',
        ];
    }
}
