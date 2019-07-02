<?php

use yii\db\Migration;

/**
 * Class m181228_065644_pcp_tables
 */
class m181228_065644_pcp_tables extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand(" CREATE TABLE `pcp_batch` (
                `id` INT(11) NOT NULL AUTO_INCREMENT,
                `guid` VARCHAR(36) NOT NULL,
                `study_center_id` INT(11) NOT NULL,
                `academic_year_code` SMALLINT(6) NOT NULL,
                `block_code` SMALLINT(6) NOT NULL,
                `course_code` SMALLINT(2) DEFAULT NULL,
                `medium_code` SMALLINT(3) DEFAULT NULL,
                `subject_code` SMALLINT(10) NOT NULL,
                `name` INT(9) NOT NULL,
                `created_by` INT(11) DEFAULT NULL,
                `modified_by` INT(11) DEFAULT NULL,
                `created_on` INT(11) DEFAULT NULL,
                `modified_on` INT(11) DEFAULT NULL,
                PRIMARY KEY (`id`),
                UNIQUE KEY `unique_guid` (`guid`),
                UNIQUE KEY `composite_study_center_academic_block_subject` (study_center_id, academic_year_code, block_code, subject_code),
                CONSTRAINT `fk_pcp_batch_academic_year_code` FOREIGN KEY (`academic_year_code`) REFERENCES `academic_year` (`code`) ON DELETE NO ACTION ON UPDATE NO ACTION,
                CONSTRAINT `fk_pcp_batch_block_code` FOREIGN KEY (`block_code`) REFERENCES `block` (`code`) ON DELETE NO ACTION ON UPDATE NO ACTION,
                CONSTRAINT `fk_pcp_batch_course_code` FOREIGN KEY (`course_code`) REFERENCES `course` (`code`) ON DELETE NO ACTION ON UPDATE NO ACTION,
                CONSTRAINT `fk_pcp_batch_created_by` FOREIGN KEY (`created_by`) REFERENCES `user` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
                CONSTRAINT `fk_pcp_batch_medium_code` FOREIGN KEY (`medium_code`) REFERENCES `medium` (`code`) ON DELETE NO ACTION ON UPDATE NO ACTION,
                CONSTRAINT `fk_pcp_batch_modified_by` FOREIGN KEY (`modified_by`) REFERENCES `user` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
                CONSTRAINT `fk_pcp_batch_study_center_id` FOREIGN KEY (`study_center_id`) REFERENCES `study_center` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
                CONSTRAINT `fk_pcp_batch_subject_code` FOREIGN KEY (`subject_code`) REFERENCES `subject` (`code`) ON DELETE NO ACTION ON UPDATE NO ACTION
               ); ")->execute();
        $this->db->createCommand(" CREATE TABLE `pcp_calendar` (
                `id` INT(11) NOT NULL AUTO_INCREMENT,
                `guid` VARCHAR(36) NOT NULL,
                `pcp_batch_id` INT(11) DEFAULT NULL,
                `date` DATE NOT NULL,
                `start_time` VARCHAR(10) NOT NULL,
                `end_time` VARCHAR(10) NOT NULL,
                `tutor_name` VARCHAR(255) NOT NULL,
                `created_by` INT(11) DEFAULT NULL,
                `modified_by` INT(11) DEFAULT NULL,
                `created_on` INT(11) DEFAULT NULL,
                `modified_on` INT(11) DEFAULT NULL,
                PRIMARY KEY (`id`),
                UNIQUE KEY `unique_guid` (`guid`),
                CONSTRAINT `pcp_calendar_batch_id` FOREIGN KEY (`pcp_batch_id`) REFERENCES `pcp_batch` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION,
                CONSTRAINT `pcp_calendar_created_by` FOREIGN KEY (`created_by`) REFERENCES `user` (`id`) ON DELETE SET NULL ON UPDATE NO ACTION,
                CONSTRAINT `pcp_calendar_modified_by` FOREIGN KEY (`modified_by`) REFERENCES `user` (`id`) ON DELETE SET NULL); ")->execute();
        $this->db->createCommand(" CREATE TABLE `pcp_batch_student` (
                `pcp_batch_id` INT(11) NOT NULL,
                `student_id` INT(11) NOT NULL,
                modified_on INT(11) DEFAULT NULL,
                UNIQUE KEY `pcp_batch_id_student_id` (`pcp_batch_id`, student_id),
                CONSTRAINT `fk_pcp_batch_student_batch_id` FOREIGN KEY (`pcp_batch_id`) REFERENCES `pcp_batch` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION,
                CONSTRAINT `fk_pcp_batch_student_id` FOREIGN KEY (`student_id`) REFERENCES `student` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION)")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m181228_065644_pcp_tables cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m181228_065644_pcp_tables cannot be reverted.\n";

        return false;
    }
    */
}
