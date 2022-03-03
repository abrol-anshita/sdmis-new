<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "library_users".
 *
 * @property int $id
 * @property string|null $guid
 * @property string $first_name
 * @property string|null $last_name
 * @property string $email
 * @property string $gender
 * @property int $age_group
 * @property int $state_code
 * @property int $profession
 * @property string|null $institute_name
 * @property int|null $class
 * @property string|null $board
 * @property string|null $organization
 * @property string|null $designation
 * @property int|null $modified_on
 * @property int|null $created_on
 *
 * @property State $stateCode
 */
class LibraryUsers extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'library_users';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['first_name', 'email', 'gender', 'age_group', 'state_code', 'profession'], 'required'],
            [['gender'], 'string'],
            [['age_group', 'state_code', 'profession', 'class', 'modified_on', 'created_on'], 'integer'],
            [['guid'], 'string', 'max' => 40],
            [['first_name', 'last_name', 'email', 'institute_name', 'board', 'organization', 'designation'], 'string', 'max' => 255],
            [['email'], 'unique'],
            [['guid'], 'unique'],
            [['state_code'], 'exist', 'skipOnError' => true, 'targetClass' => State::className(), 'targetAttribute' => ['state_code' => 'code']],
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
            'first_name' => 'First Name',
            'last_name' => 'Last Name',
            'email' => 'Email',
            'gender' => 'Gender',
            'age_group' => 'Age Group',
            'state_code' => 'State Code',
            'profession' => 'Profession',
            'institute_name' => 'Institute Name',
            'class' => 'Class',
            'board' => 'Board',
            'organization' => 'Organization',
            'designation' => 'Designation',
            'modified_on' => 'Modified On',
            'created_on' => 'Created On',
        ];
    }

    /**
     * Gets query for [[StateCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStateCode()
    {
        return $this->hasOne(State::className(), ['code' => 'state_code']);
    }
}
