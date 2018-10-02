<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "exam_center_faculty".
 *
 * @property int $id
 * @property int $exam_center_code
 * @property string $auth_token
 * @property int $auth_token_expiry_at
 * @property string $mobile_no
 * @property string $firstname
 * @property string $lastname
 * @property int $login_time
 * @property int $created_on
 */
class ExamCenterFaculty extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'exam_center_faculty';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['exam_center_code', 'auth_token_expiry_at', 'login_time', 'created_on'], 'integer'],
            [['auth_token'], 'string', 'max' => 50],
            [['mobile_no'], 'string', 'max' => 10],
            [['firstname'], 'string', 'max' => 255],
            [['lastname'], 'string', 'max' => 100],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'exam_center_code' => 'Exam Center Code',
            'auth_token' => 'Auth Token',
            'auth_token_expiry_at' => 'Auth Token Expiry At',
            'mobile_no' => 'Mobile No',
            'firstname' => 'Firstname',
            'lastname' => 'Lastname',
            'login_time' => 'Login Time',
            'created_on' => 'Created On',
        ];
    }
}
