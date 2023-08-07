<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "log_student_delete".
 *
 * @property int $id
 * @property string $guid
 * @property string $name
 * @property string $email
 * @property string $mobile_no
 * @property int $stream_code
 * @property int $block_code
 * @property int $course_code
 * @property string $master_name
 * @property string $registration_date
 * @property string $last_modified_date
 * @property resource|null $data
 * @property int|null $created_on
 * @property int|null $created_by
 */
class LogStudentDelete extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'log_student_delete';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['guid', 'name', 'email', 'mobile_no', 'stream_code', 'block_code', 'course_code', 'master_name', 'registration_date', 'last_modified_date'], 'required'],
            [['stream_code', 'block_code', 'course_code', 'created_on', 'created_by'], 'integer'],
            [['registration_date', 'last_modified_date'], 'safe'],
            [['data'], 'string'],
            [['guid'], 'string', 'max' => 36],
            [['name', 'email'], 'string', 'max' => 225],
            [['mobile_no'], 'string', 'max' => 10],
            [['master_name'], 'string', 'max' => 255],
            [['guid'], 'unique'],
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
            'email' => 'Email',
            'mobile_no' => 'Mobile No',
            'stream_code' => 'Stream Code',
            'block_code' => 'Block Code',
            'course_code' => 'Course Code',
            'master_name' => 'Master Name',
            'registration_date' => 'Registration Date',
            'last_modified_date' => 'Last Modified Date',
            'data' => 'Data',
            'created_on' => 'Created On',
            'created_by' => 'Created By',
        ];
    }
}
