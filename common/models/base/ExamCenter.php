<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "exam_center".
 *
 * @property int $id
 * @property string $guid
 * @property int $user_id
 * @property int $regional_code
 * @property string $exam_center_code
 * @property string $name
 * @property string $address
 * @property string $address1
 * @property string $address2
 * @property int $country_code
 * @property int $state_code
 * @property int $district_code
 * @property int $pincode
 * @property int $seats_available
 * @property int $is_active
 * @property int $is_deleted
 * @property int $modified_by
 * @property int $created_by
 * @property int $modified_on
 * @property int $created_on
 */
class ExamCenter extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'exam_center';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'regional_code', 'country_code', 'state_code', 'district_code', 'pincode', 'seats_available', 'is_active', 'is_deleted', 'modified_by', 'created_by', 'modified_on', 'created_on'], 'integer'],
            [['address', 'address1', 'address2'], 'string'],
            [['guid'], 'string', 'max' => 36],
            [['exam_center_code'], 'string', 'max' => 20],
            [['name'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'guid' => Yii::t('app', 'Guid'),
            'user_id' => Yii::t('app', 'User ID'),
            'regional_code' => Yii::t('app', 'Regional Code'),
            'exam_center_code' => Yii::t('app', 'Exam Center Code'),
            'name' => Yii::t('app', 'Name'),
            'address' => Yii::t('app', 'Address'),
            'address1' => Yii::t('app', 'Address1'),
            'address2' => Yii::t('app', 'Address2'),
            'country_code' => Yii::t('app', 'Country Code'),
            'state_code' => Yii::t('app', 'State Code'),
            'district_code' => Yii::t('app', 'District Code'),
            'pincode' => Yii::t('app', 'Pincode'),
            'seats_available' => Yii::t('app', 'Seats Available'),
            'is_active' => Yii::t('app', 'Is Active'),
            'is_deleted' => Yii::t('app', 'Is Deleted'),
            'modified_by' => Yii::t('app', 'Modified By'),
            'created_by' => Yii::t('app', 'Created By'),
            'modified_on' => Yii::t('app', 'Modified On'),
            'created_on' => Yii::t('app', 'Created On'),
        ];
    }
}
