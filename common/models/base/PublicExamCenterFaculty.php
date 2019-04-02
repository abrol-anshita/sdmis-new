<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "public_exam_center_faculty".
 *
 * @property int $id
 * @property int $exam_year
 * @property int $exam_month
 * @property int $public_exam_center_code
 * @property string $auth_token
 * @property int $auth_token_expiry_at
 * @property string $imei
 * @property string $email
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
            [['exam_year', 'exam_month', 'public_exam_center_code'], 'required'],
            [['exam_year', 'exam_month', 'public_exam_center_code', 'auth_token_expiry_at', 'login_time', 'created_on'], 'integer'],
            [['auth_token'], 'string', 'max' => 50],
            [['imei'], 'string', 'max' => 15],
            [['email', 'firstname'], 'string', 'max' => 255],
            [['lastname'], 'string', 'max' => 100],
            [['exam_year', 'exam_month', 'public_exam_center_code', 'imei', 'email'], 'unique', 'targetAttribute' => ['exam_year', 'exam_month', 'public_exam_center_code', 'imei', 'email']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'exam_year' => Yii::t('app', 'Exam Year'),
            'exam_month' => Yii::t('app', 'Exam Month'),
            'public_exam_center_code' => Yii::t('app', 'Public Exam Center Code'),
            'auth_token' => Yii::t('app', 'Auth Token'),
            'auth_token_expiry_at' => Yii::t('app', 'Auth Token Expiry At'),
            'imei' => Yii::t('app', 'Imei'),
            'email' => Yii::t('app', 'Email'),
            'firstname' => Yii::t('app', 'Firstname'),
            'lastname' => Yii::t('app', 'Lastname'),
            'login_time' => Yii::t('app', 'Login Time'),
            'created_on' => Yii::t('app', 'Created On'),
        ];
    }
}
