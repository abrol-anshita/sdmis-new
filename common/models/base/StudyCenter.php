<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "study_center".
 *
 * @property int $id
 * @property string $guid
 * @property string $regional_center_code
 * @property string $country_code
 * @property string $state_code
 * @property string $district_code
 * @property string $name
 * @property string $code
 * @property string $is_science
 * @property string $jail
 * @property string $naxal
 * @property string $miniority
 * @property string $madarsa
 * @property string $muslim
 * @property string $board
 * @property string $type
 * @property string $vccode
 * @property string $cordinator_name
 * @property string $cordinator_designation
 * @property string $school
 * @property string $address1
 * @property string $address2
 * @property string $address3
 * @property string $pincode
 * @property string $phone_no1_office
 * @property string $phone_no2_office
 * @property string $phone_no1_residence
 * @property string $phone_no2_residence
 * @property string $fax1
 * @property string $fax2
 * @property string $std_code
 * @property string $email1
 * @property string $email2
 * @property string $email3
 * @property string $course_code
 * @property string $study_medium_code
 * @property string $gender_for
 * @property string $class_room
 * @property string $lab
 * @property string $physics_lab
 * @property string $chemistry_lab
 * @property string $biology_lab
 * @property string $math_lab
 * @property string $computer_lab
 * @property string $home_science_lab
 * @property string $library
 * @property string $total_tgt_staff
 * @property string $total_pgt_staff
 * @property string $affilate_board
 * @property string $town_name
 * @property int $created_by
 * @property int $modified_by
 * @property int $created_on
 * @property int $modified_on
 */
class StudyCenter extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'study_center';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'code'], 'required'],
            [['is_science', 'jail', 'naxal', 'miniority', 'madarsa', 'muslim', 'gender_for'], 'string'],
            [['created_by', 'modified_by', 'created_on', 'modified_on'], 'integer'],
            [['guid'], 'string', 'max' => 36],
            [['regional_center_code', 'district_code', 'code', 'pincode', 'std_code'], 'string', 'max' => 6],
            [['country_code', 'state_code'], 'string', 'max' => 2],
            [['name', 'board', 'cordinator_name', 'cordinator_designation', 'affilate_board', 'town_name'], 'string', 'max' => 100],
            [['type', 'vccode'], 'string', 'max' => 20],
            [['school'], 'string', 'max' => 150],
            [['address1', 'address2', 'address3'], 'string', 'max' => 255],
            [['phone_no1_office', 'phone_no2_office', 'phone_no1_residence', 'phone_no2_residence'], 'string', 'max' => 15],
            [['fax1', 'fax2', 'email1', 'email2', 'email3'], 'string', 'max' => 50],
            [['course_code', 'study_medium_code'], 'string', 'max' => 4],
            [['class_room', 'total_tgt_staff', 'total_pgt_staff'], 'string', 'max' => 10],
            [['lab', 'physics_lab', 'chemistry_lab', 'biology_lab', 'math_lab', 'computer_lab', 'home_science_lab', 'library'], 'string', 'max' => 5],
            [['code'], 'unique'],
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
            'regional_center_code' => Yii::t('app', 'Regional Center Code'),
            'country_code' => Yii::t('app', 'Country Code'),
            'state_code' => Yii::t('app', 'State Code'),
            'district_code' => Yii::t('app', 'District Code'),
            'name' => Yii::t('app', 'Name'),
            'code' => Yii::t('app', 'Code'),
            'is_science' => Yii::t('app', 'Is Science'),
            'jail' => Yii::t('app', 'Jail'),
            'naxal' => Yii::t('app', 'Naxal'),
            'miniority' => Yii::t('app', 'Miniority'),
            'madarsa' => Yii::t('app', 'Madarsa'),
            'muslim' => Yii::t('app', 'Muslim'),
            'board' => Yii::t('app', 'Board'),
            'type' => Yii::t('app', 'Type'),
            'vccode' => Yii::t('app', 'Vccode'),
            'cordinator_name' => Yii::t('app', 'Cordinator Name'),
            'cordinator_designation' => Yii::t('app', 'Cordinator Designation'),
            'school' => Yii::t('app', 'School'),
            'address1' => Yii::t('app', 'Address1'),
            'address2' => Yii::t('app', 'Address2'),
            'address3' => Yii::t('app', 'Address3'),
            'pincode' => Yii::t('app', 'Pincode'),
            'phone_no1_office' => Yii::t('app', 'Phone No1 Office'),
            'phone_no2_office' => Yii::t('app', 'Phone No2 Office'),
            'phone_no1_residence' => Yii::t('app', 'Phone No1 Residence'),
            'phone_no2_residence' => Yii::t('app', 'Phone No2 Residence'),
            'fax1' => Yii::t('app', 'Fax1'),
            'fax2' => Yii::t('app', 'Fax2'),
            'std_code' => Yii::t('app', 'Std Code'),
            'email1' => Yii::t('app', 'Email1'),
            'email2' => Yii::t('app', 'Email2'),
            'email3' => Yii::t('app', 'Email3'),
            'course_code' => Yii::t('app', 'Course Code'),
            'study_medium_code' => Yii::t('app', 'Study Medium Code'),
            'gender_for' => Yii::t('app', 'Gender For'),
            'class_room' => Yii::t('app', 'Class Room'),
            'lab' => Yii::t('app', 'Lab'),
            'physics_lab' => Yii::t('app', 'Physics Lab'),
            'chemistry_lab' => Yii::t('app', 'Chemistry Lab'),
            'biology_lab' => Yii::t('app', 'Biology Lab'),
            'math_lab' => Yii::t('app', 'Math Lab'),
            'computer_lab' => Yii::t('app', 'Computer Lab'),
            'home_science_lab' => Yii::t('app', 'Home Science Lab'),
            'library' => Yii::t('app', 'Library'),
            'total_tgt_staff' => Yii::t('app', 'Total Tgt Staff'),
            'total_pgt_staff' => Yii::t('app', 'Total Pgt Staff'),
            'affilate_board' => Yii::t('app', 'Affilate Board'),
            'town_name' => Yii::t('app', 'Town Name'),
            'created_by' => Yii::t('app', 'Created By'),
            'modified_by' => Yii::t('app', 'Modified By'),
            'created_on' => Yii::t('app', 'Created On'),
            'modified_on' => Yii::t('app', 'Modified On'),
        ];
    }
}
