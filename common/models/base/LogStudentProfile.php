<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "log_student_profile".
 *
 * @property int $id
 * @property string $source_type
 * @property int $tejasvini_id
 * @property int|null $iti_roll_no
 * @property int|null $student_id
 * @property string|null $application_no
 * @property string|null $reference_no
 * @property string|null $enrollment_no
 * @property int|null $stream_block
 * @property int|null $course_name
 * @property string|null $allocated_study_centre
 * @property string|null $student_name
 * @property string|null $father_name
 * @property string|null $mother_name
 * @property string|null $postal_address
 * @property int $pin_code
 * @property string|null $email
 * @property int|null $mobile_no
 * @property string|null $aadhar_number
 * @property string|null $permanent_address
 * @property int|null $pa_pin_code
 * @property string|null $date_of_birth
 * @property string|null $gender
 * @property string|null $category
 * @property string|null $social_category
 * @property string|null $disability
 * @property string|null $disability_description
 * @property string|null $medium_of_study
 * @property string|null $nationality
 * @property string|null $religious
 * @property string|null $mother_tongue
 * @property string|null $geographical_area
 * @property string|null $extra_curricular
 * @property string|null $identity_no
 * @property string|null $identity_type
 * @property string|null $economical_backward_class
 * @property string|null $previous_qualification
 * @property string|null $previous_qualification_status
 * @property string|null $part_admission
 * @property string|null $dual_enrollment
 * @property string|null $study_centre_preference_1
 * @property string|null $study_centre_preference_2
 * @property string|null $study_centre_preference_3
 * @property string|null $family_income_per_year
 * @property string|null $father_educational_qualification
 * @property string|null $mother_educational_qualification
 * @property string|null $rural_urban
 * @property string|null $nios_subject
 * @property string|null $photo_url
 * @property string|null $photo_bytes
 * @property string|null $signature_url
 * @property string|null $signature_bytes
 * @property string|null $dob_proof_url
 * @property string|null $dob_proof_bytes
 * @property string|null $address_proof_url
 * @property string|null $address_proof_bytes
 * @property string|null $error
 * @property int $status
 * @property string $recieved_data
 * @property string|null $first_step_reponse
 * @property string|null $second_step_reponse
 * @property int|null $modified_by
 * @property int|null $created_by
 * @property int|null $modified_on
 * @property int|null $created_on
 *
 * @property Student $student
 */
class LogStudentProfile extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'log_student_profile';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['source_type', 'tejasvini_id', 'pin_code', 'recieved_data'], 'required'],
            [['tejasvini_id', 'iti_roll_no', 'student_id', 'stream_block', 'course_name', 'pin_code', 'mobile_no', 'pa_pin_code', 'status', 'modified_by', 'created_by', 'modified_on', 'created_on'], 'integer'],
            [['date_of_birth', 'nios_subject', 'recieved_data'], 'safe'],
            [['photo_bytes', 'signature_bytes', 'dob_proof_bytes', 'address_proof_bytes'], 'string'],
            [['source_type'], 'string', 'max' => 16],
            [['application_no', 'reference_no', 'enrollment_no', 'aadhar_number'], 'string', 'max' => 12],
            [['allocated_study_centre', 'study_centre_preference_1', 'study_centre_preference_2', 'study_centre_preference_3'], 'string', 'max' => 7],
            [['student_name', 'father_name', 'mother_name', 'postal_address', 'permanent_address', 'social_category', 'disability', 'disability_description', 'medium_of_study', 'geographical_area', 'extra_curricular', 'identity_no', 'identity_type', 'economical_backward_class', 'part_admission', 'family_income_per_year', 'father_educational_qualification', 'mother_educational_qualification', 'photo_url', 'signature_url', 'dob_proof_url', 'address_proof_url'], 'string', 'max' => 255],
            [['email'], 'string', 'max' => 150],
            [['gender', 'rural_urban'], 'string', 'max' => 1],
            [['category', 'nationality', 'previous_qualification_status', 'dual_enrollment'], 'string', 'max' => 64],
            [['religious', 'mother_tongue'], 'string', 'max' => 32],
            [['previous_qualification'], 'string', 'max' => 128],
            [['error', 'first_step_reponse', 'second_step_reponse'], 'string', 'max' => 2048],
            [['student_id'], 'exist', 'skipOnError' => true, 'targetClass' => Student::className(), 'targetAttribute' => ['student_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'source_type' => 'Source Type',
            'tejasvini_id' => 'Tejasvini ID',
            'iti_roll_no' => 'Iti Roll No',
            'student_id' => 'Student ID',
            'application_no' => 'Application No',
            'reference_no' => 'Reference No',
            'enrollment_no' => 'Enrollment No',
            'stream_block' => 'Stream Block',
            'course_name' => 'Course Name',
            'allocated_study_centre' => 'Allocated Study Centre',
            'student_name' => 'Student Name',
            'father_name' => 'Father Name',
            'mother_name' => 'Mother Name',
            'postal_address' => 'Postal Address',
            'pin_code' => 'Pin Code',
            'email' => 'Email',
            'mobile_no' => 'Mobile No',
            'aadhar_number' => 'Aadhar Number',
            'permanent_address' => 'Permanent Address',
            'pa_pin_code' => 'Pa Pin Code',
            'date_of_birth' => 'Date Of Birth',
            'gender' => 'Gender',
            'category' => 'Category',
            'social_category' => 'Social Category',
            'disability' => 'Disability',
            'disability_description' => 'Disability Description',
            'medium_of_study' => 'Medium Of Study',
            'nationality' => 'Nationality',
            'religious' => 'Religious',
            'mother_tongue' => 'Mother Tongue',
            'geographical_area' => 'Geographical Area',
            'extra_curricular' => 'Extra Curricular',
            'identity_no' => 'Identity No',
            'identity_type' => 'Identity Type',
            'economical_backward_class' => 'Economical Backward Class',
            'previous_qualification' => 'Previous Qualification',
            'previous_qualification_status' => 'Previous Qualification Status',
            'part_admission' => 'Part Admission',
            'dual_enrollment' => 'Dual Enrollment',
            'study_centre_preference_1' => 'Study Centre Preference 1',
            'study_centre_preference_2' => 'Study Centre Preference 2',
            'study_centre_preference_3' => 'Study Centre Preference 3',
            'family_income_per_year' => 'Family Income Per Year',
            'father_educational_qualification' => 'Father Educational Qualification',
            'mother_educational_qualification' => 'Mother Educational Qualification',
            'rural_urban' => 'Rural Urban',
            'nios_subject' => 'Nios Subject',
            'photo_url' => 'Photo Url',
            'photo_bytes' => 'Photo Bytes',
            'signature_url' => 'Signature Url',
            'signature_bytes' => 'Signature Bytes',
            'dob_proof_url' => 'Dob Proof Url',
            'dob_proof_bytes' => 'Dob Proof Bytes',
            'address_proof_url' => 'Address Proof Url',
            'address_proof_bytes' => 'Address Proof Bytes',
            'error' => 'Error',
            'status' => 'Status',
            'recieved_data' => 'Recieved Data',
            'first_step_reponse' => 'First Step Reponse',
            'second_step_reponse' => 'Second Step Reponse',
            'modified_by' => 'Modified By',
            'created_by' => 'Created By',
            'modified_on' => 'Modified On',
            'created_on' => 'Created On',
        ];
    }

    /**
     * Gets query for [[Student]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudent()
    {
        return $this->hasOne(Student::className(), ['id' => 'student_id']);
    }
}
