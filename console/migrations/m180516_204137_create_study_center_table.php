<?php

use yii\db\Migration;

/**
 * Handles the creation of table `study_center`.
 */
class m180516_204137_create_study_center_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("CREATE TABLE `nios-v1`.`study_center`(  
  `id` INT NOT NULL AUTO_INCREMENT,
  `guid` VARCHAR(36),
  `regional_center_code` VARCHAR(6),
  `country_code` VARCHAR(2),
  `state_code` VARCHAR(2),
  `district_code` VARCHAR(6),
  `name` VARCHAR(100) NOT NULL,
  `code` VARCHAR(6) NOT NULL,
  `is_science` ENUM('Y','N'),
  `jail` ENUM('Y','N'),
  `naxal` ENUM('Y','N'),
  `miniority` ENUM('Y','N'),
  `madarsa` ENUM('Y','N'),
  `muslim` ENUM('Y','N'),
  `board` VARCHAR(100),
  `type` VARCHAR(20),
  `vccode` VARCHAR(20),
  `cordinator_name` VARCHAR(100),
  `cordinator_designation` VARCHAR(100),
  `school` VARCHAR(150),
  `address1` VARCHAR(255),
  `address2` VARCHAR(255),
  `address3` VARCHAR(255),
  `pincode` VARCHAR(6),
  `phone_no1_office` VARCHAR(15),
  `phone_no2_office` VARCHAR(15),
  `phone_no1_residence` VARCHAR(15),
  `phone_no2_residence` VARCHAR(15),
  `fax1` VARCHAR(50),
  `fax2` VARCHAR(50),
  `std_code` VARCHAR(6),
  `email1` VARCHAR(50),
  `email2` VARCHAR(50),
  `email3` VARCHAR(50),
  `course_code` VARCHAR(4),
  `study_medium_code` VARCHAR(4),
  `gender_for` ENUM('GIRL','BOY','BOTH'),
  `class_room` VARCHAR(10),
  `lab` VARCHAR(5),
  `physics_lab` VARCHAR(5),
  `chemistry_lab` VARCHAR(5),
  `biology_lab` VARCHAR(5),
  `math_lab` VARCHAR(5),
  `computer_lab` VARCHAR(5),
  `home_science_lab` VARCHAR(5),
  `library` VARCHAR(5),
  `total_tgt_staff` VARCHAR(10),
  `total_pgt_staff` VARCHAR(10),
  `affilate_board` VARCHAR(100),
  `town_name` VARCHAR(100),
  `created_by` INT,
  `modified_by` INT,
  `created_on` INT,
  `modified_on` INT,
   KEY(`id`),
  PRIMARY KEY (`code`)
);
")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('study_center');
    }
}
