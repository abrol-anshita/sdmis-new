<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "public_exam_center".
 *
 * @property int $id
 * @property string $code
 * @property string $guid
 * @property int $regional_code
 * @property int $type
 * @property int $exam_year
 * @property int $exam_month
 * @property string $name
 * @property string $address1
 * @property string $address2
 * @property string $address3
 * @property string $address4
 * @property int $pincode
 * @property int $std_code
 * @property int $phone_office
 * @property int $phone_res
 * @property int $pp_office
 * @property int $pp_res
 * @property string $fax
 * @property string $mobile
 * @property string $email
 * @property string $head_name
 * @property string $head_desig
 * @property int $public_exam_center_type
 * @property int $is_active
 * @property int $is_deleted
 * @property int $modified_by
 * @property int $created_by
 * @property int $modified_on
 * @property int $created_on
 *
 * @property PublicExamAttendance[] $publicExamAttendances
 * @property User $createdBy
 * @property User $modifiedBy
 * @property Regional $regionalCode
 * @property PublicExamCenterAttendanceSummary[] $publicExamCenterAttendanceSummaries
 * @property PublicSubExamCenter[] $publicSubExamCenters
 */
class PublicExamCenter extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'public_exam_center';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['code', 'guid', 'regional_code', 'type', 'exam_year', 'exam_month', 'name', 'address1', 'address2', 'pincode'], 'required'],
            [['regional_code', 'type', 'exam_year', 'exam_month', 'pincode', 'std_code', 'phone_office', 'phone_res', 'pp_office', 'pp_res', 'public_exam_center_type', 'is_active', 'is_deleted', 'modified_by', 'created_by', 'modified_on', 'created_on'], 'integer'],
            [['code', 'fax', 'mobile'], 'string', 'max' => 10],
            [['guid'], 'string', 'max' => 40],
            [['name'], 'string', 'max' => 100],
            [['address1', 'address2', 'address3', 'address4', 'email'], 'string', 'max' => 50],
            [['head_name', 'head_desig'], 'string', 'max' => 30],
            [['code', 'type', 'exam_year', 'exam_month'], 'unique', 'targetAttribute' => ['code', 'type', 'exam_year', 'exam_month']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['modified_by' => 'id']],
            [['regional_code'], 'exist', 'skipOnError' => true, 'targetClass' => Regional::className(), 'targetAttribute' => ['regional_code' => 'code']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'code' => Yii::t('app', 'Code'),
            'guid' => Yii::t('app', 'Guid'),
            'regional_code' => Yii::t('app', 'Regional Code'),
            'type' => Yii::t('app', 'Type'),
            'exam_year' => Yii::t('app', 'Exam Year'),
            'exam_month' => Yii::t('app', 'Exam Month'),
            'name' => Yii::t('app', 'Name'),
            'address1' => Yii::t('app', 'Address1'),
            'address2' => Yii::t('app', 'Address2'),
            'address3' => Yii::t('app', 'Address3'),
            'address4' => Yii::t('app', 'Address4'),
            'pincode' => Yii::t('app', 'Pincode'),
            'std_code' => Yii::t('app', 'Std Code'),
            'phone_office' => Yii::t('app', 'Phone Office'),
            'phone_res' => Yii::t('app', 'Phone Res'),
            'pp_office' => Yii::t('app', 'Pp Office'),
            'pp_res' => Yii::t('app', 'Pp Res'),
            'fax' => Yii::t('app', 'Fax'),
            'mobile' => Yii::t('app', 'Mobile'),
            'email' => Yii::t('app', 'Email'),
            'head_name' => Yii::t('app', 'Head Name'),
            'head_desig' => Yii::t('app', 'Head Desig'),
            'public_exam_center_type' => Yii::t('app', 'Public Exam Center Type'),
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
    public function getPublicExamAttendances()
    {
        return $this->hasMany(PublicExamAttendance::className(), ['public_exam_center_code' => 'code']);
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
    public function getRegionalCode()
    {
        return $this->hasOne(Regional::className(), ['code' => 'regional_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPublicExamCenterAttendanceSummaries()
    {
        return $this->hasMany(PublicExamCenterAttendanceSummary::className(), ['public_exam_center_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPublicSubExamCenters()
    {
        return $this->hasMany(PublicSubExamCenter::className(), ['public_exam_center_id' => 'id']);
    }
}
