<?php

use yii\db\Migration;

/**
 * Class m180526_185615_new_student_table
 */
class m180526_185615_new_student_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("CREATE TABLE `student`( `id` INT NOT NULL AUTO_INCREMENT, `guid` VARCHAR(40), `is_deleted` TINYINT(1), `modified_by` INT, `created_by` INT, `modified_on` INT, `created_on` INT, PRIMARY KEY (`id`) ); ")->execute();
    
        $this->db->createCommand("CREATE TABLE `student_document`( `student_id` INT, `media_id` INT, `comment` TEXT, `approved_by` INT, `approved_date` INT, CONSTRAINT `student_document_student_id` FOREIGN KEY (`student_id`) REFERENCES `student`(`id`) ON UPDATE NO ACTION ON DELETE RESTRICT, CONSTRAINT `student_document_media_id` FOREIGN KEY (`media_id`) REFERENCES `media`(`id`) ON UPDATE NO ACTION ON DELETE RESTRICT, CONSTRAINT `student_document_approved_by` FOREIGN KEY (`approved_by`) REFERENCES `user`(`id`) ON UPDATE NO ACTION ON DELETE RESTRICT ); ")->execute();
        
        $this->db->createCommand("CREATE TABLE `student_previous_subject`( `student_id` INT, `subject_code` INT, `subject_name` VARCHAR(255), `is_transfer_of_credit` TINYINT(1), `transfer_of_credit_thory_mark` DOUBLE(10,2), `transfer_of_credit_practical_mark` DOUBLE(10,2), `modified_by` INT, `created_by` INT, `modified_on` INT, `created_on` INT );  ")->execute();
    
        $this->db->createCommand("CREATE TABLE `student_study_center`( `id` INT NOT NULL AUTO_INCREMENT, `guid` VARCHAR(40), `student_id` INT, `study_center_code` INT, `perference` TINYINT(5), `modified_on` INT, `created_on` INT, PRIMARY KEY (`id`) ); ")->execute();
   
        $this->db->createCommand("ALTER TABLE `student` ADD COLUMN `stream_code` INT NULL AFTER `guid`, ADD COLUMN `block_code` INT NULL AFTER `stream_code`, ADD COLUMN `study_center_code` INT NULL AFTER `block_code`, ADD COLUMN `enrollment_no` VARCHAR(50) NULL AFTER `study_center_code`, ADD COLUMN `first_name` VARCHAR(255) NULL AFTER `enrollment_no`, ADD COLUMN `last_name` VARCHAR(255) NULL AFTER `first_name`, ADD COLUMN `father_name` VARCHAR(255) NULL AFTER `last_name`, ADD COLUMN `mother_name` VARCHAR(255) NULL AFTER `father_name`, ADD COLUMN `date_of_birth` DATE NULL AFTER `mother_name`, ADD COLUMN `gender` ENUM('male','female') NULL AFTER `date_of_birth`, ADD COLUMN `aadhaar_number` VARCHAR(20) NULL AFTER `gender`, ADD COLUMN `house_number` VARCHAR(255) NULL AFTER `aadhaar_number`, ADD COLUMN `street` VARCHAR(255) NULL AFTER `house_number`, ADD COLUMN `village` VARCHAR(255) NULL AFTER `street`, ADD COLUMN `country_code` INT NULL AFTER `village`, ADD COLUMN `state_code` INT NULL AFTER `country_code`, ADD COLUMN `district_code` INT NULL AFTER `state_code`, ADD COLUMN `std_code` VARCHAR(11) NULL AFTER `district_code`, ADD COLUMN `telephone` VARCHAR(11) NULL AFTER `std_code`, ADD COLUMN `pincode` VARCHAR(255) NULL AFTER `telephone`, ADD COLUMN `cros_house_number` VARCHAR(255) NULL AFTER `pincode`, ADD COLUMN `cros_street` VARCHAR(255) NULL AFTER `cros_house_number`, ADD COLUMN `cros_village` VARCHAR(255) NULL AFTER `cros_street`, ADD COLUMN `cros_country_code` INT NULL AFTER `cros_village`, ADD COLUMN `cros_state_code` INT NULL AFTER `cros_country_code`, ADD COLUMN `cros_district_code` INT NULL AFTER `cros_state_code`, ADD COLUMN `cros_std_code` VARCHAR(11) NULL AFTER `cros_district_code`, ADD COLUMN `cros_telephone` VARCHAR(11) NULL AFTER `cros_std_code`, ADD COLUMN `cros_pincode` INT NULL AFTER `cros_telephone`, ADD COLUMN `social_class_id` INT NULL AFTER `cros_pincode`, ADD COLUMN `is_exserviceman` TINYINT(1) NULL AFTER `social_class_id`, ADD COLUMN `disability_id` INT NULL AFTER `is_exserviceman`, ADD COLUMN `disadvantage_group_id` INT NULL AFTER `disability_id`, ADD COLUMN `orphan_id` INT NULL AFTER `disadvantage_group_id`, ADD COLUMN `mother_tongue_id` INT NULL AFTER `orphan_id`, ADD COLUMN `nationality_id` INT NULL AFTER `mother_tongue_id`, ADD COLUMN `religion_id` INT NULL AFTER `nationality_id`, ADD COLUMN `previous_qualification_id` INT NULL AFTER `religion_id`, ADD COLUMN `father_educational_qualification_id` INT NULL AFTER `previous_qualification_id`, ADD COLUMN `mother_educational_qualification_id` INT NULL AFTER `father_educational_qualification_id`, ADD COLUMN `residence_place_id` INT NULL AFTER `mother_educational_qualification_id`, ADD COLUMN `geographical_area_id` INT NULL AFTER `residence_place_id`, ADD COLUMN `employment_id` INT NULL AFTER `geographical_area_id`, ADD COLUMN `extra_curricular_id` INT NULL AFTER `employment_id`, ADD COLUMN `annual_family_income_id` INT NULL AFTER `extra_curricular_id`, ADD COLUMN `economically_backward_class_id` INT NULL AFTER `annual_family_income_id`, ADD COLUMN `persuing_pilot_licence` VARCHAR(50) NULL AFTER `economically_backward_class_id`, ADD COLUMN `application_for` VARCHAR(100) NULL AFTER `persuing_pilot_licence`, ADD COLUMN `previous_year_of_passing` VARCHAR(100) NULL AFTER `application_for`, ADD COLUMN `is_enrolled_in_science` TINYINT(1) NULL AFTER `previous_year_of_passing`, ADD COLUMN `is_email_verified` TINYINT(1) DEFAULT 0 NULL AFTER `is_enrolled_in_science`, ADD COLUMN `is_mobile_verified` TINYINT(1) DEFAULT 0 NULL AFTER `is_email_verified`, ADD COLUMN `is_active` TINYINT(1) DEFAULT 1 NULL AFTER `is_mobile_verified`, CHANGE `is_deleted` `is_deleted` TINYINT(1) DEFAULT 0 NULL; ")->execute();
        
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180526_185615_new_student_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180526_185615_new_student_table cannot be reverted.\n";

        return false;
    }
    */
}
