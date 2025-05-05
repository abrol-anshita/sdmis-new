<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "log_study_center_profile".
 *
 * @property int $id
 * @property string $code
 * @property string|null $name
 * @property string|null $phone_no
 * @property string|null $email
 * @property int|null $category
 * @property int|null $regional_center_code
 * @property int|null $country_code
 * @property int $state_code
 * @property int $district_code
 * @property int $type
 * @property string|null $address
 * @property string|null $pincode
 */
class LogStudyCenterProfile extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'log_study_center_profile';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['code', 'state_code', 'district_code'], 'required'],
            [['category', 'regional_center_code', 'country_code', 'state_code', 'district_code', 'type'], 'integer'],
            [['code', 'pincode'], 'string', 'max' => 6],
            [['name'], 'string', 'max' => 100],
            [['phone_no', 'email'], 'string', 'max' => 50],
            [['address'], 'string', 'max' => 255],
            [['code'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'code' => 'Code',
            'name' => 'Name',
            'phone_no' => 'Phone No',
            'email' => 'Email',
            'category' => 'Category',
            'regional_center_code' => 'Regional Center Code',
            'country_code' => 'Country Code',
            'state_code' => 'State Code',
            'district_code' => 'District Code',
            'type' => 'Type',
            'address' => 'Address',
            'pincode' => 'Pincode',
        ];
    }
}
