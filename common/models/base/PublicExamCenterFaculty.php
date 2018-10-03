<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "public_exam_center_faculty".
 *
 * @property int $id
 * @property int $public_exam_center_code
 * @property string $auth_token
 * @property int $auth_token_expiry_at
 * @property string $mobile_no
 * @property string $firstname
 * @property string $lastname
 * @property int $login_time
 * @property int $created_on
 */
class PublicExamCenterFaculty extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'public_exam_center_faculty';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['public_exam_center_code', 'auth_token_expiry_at', 'login_time', 'created_on'], 'integer'],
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
            'id' => Yii::t('app', 'ID'),
            'public_exam_center_code' => Yii::t('app', 'Public Exam Center Code'),
            'auth_token' => Yii::t('app', 'Auth Token'),
            'auth_token_expiry_at' => Yii::t('app', 'Auth Token Expiry At'),
            'mobile_no' => Yii::t('app', 'Mobile No'),
            'firstname' => Yii::t('app', 'Firstname'),
            'lastname' => Yii::t('app', 'Lastname'),
            'login_time' => Yii::t('app', 'Login Time'),
            'created_on' => Yii::t('app', 'Created On'),
        ];
    }
}
