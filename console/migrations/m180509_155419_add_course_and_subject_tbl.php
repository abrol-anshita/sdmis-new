<?php

use yii\db\Migration;

/**
 * Class m180509_155419_add_course_and_subject_tbl
 */
class m180509_155419_add_course_and_subject_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("CREATE TABLE `course`(
            `id` INT(11) NOT NULL AUTO_INCREMENT,
            `guid` VARCHAR(40) NOT NULL,
            `name` VARCHAR(100) NOT NULL,
            `code` VARCHAR(20),
            `maximum_subjects` INT(2),
            `part_admission_maximum_subjects` INT(2),
            `is_active` TINYINT(1) DEFAULT 1,
            `is_deleted` TINYINT(1) DEFAULT 0, 
            `created_on` INT(11), 
            `created_by` INT(11), 
            `modified_on` INT(11), 
            `modified_by` INT(11),
            PRIMARY KEY (`id`),
            UNIQUE INDEX `course_guid` (`guid`),
            CONSTRAINT `course_created_by` FOREIGN KEY (`created_by`) REFERENCES `user`(`id`) ON UPDATE NO ACTION ON DELETE SET NULL,
            CONSTRAINT `course_modified_by` FOREIGN KEY (`modified_by`) REFERENCES `user`(`id`) ON UPDATE NO ACTION ON DELETE SET NULL
        );")->execute();
        
        $this->db->createCommand("CREATE TABLE `course_group`(
            `id` INT(11) NOT NULL AUTO_INCREMENT,
            `guid` VARCHAR(40) NOT NULL,
            `parent_id` INT(11), 
            `name` VARCHAR(100) NOT NULL, 
            `course_id` INT(11),
            `max_limit` INT(2), 
            `is_active` TINYINT(1), 
            `is_deleted` TINYINT(1) DEFAULT 0,
            `created_on` INT(11),
            `created_by` INT(11), 
            `modified_on` INT(11),
            `modified_by` INT(11),
            PRIMARY KEY (`id`),
            UNIQUE INDEX `course_group_guid` (`guid`),
            CONSTRAINT `course_group_created_by` FOREIGN KEY (`created_by`) REFERENCES `user`(`id`) ON UPDATE NO ACTION ON DELETE SET NULL,
            CONSTRAINT `course_group_modified_by` FOREIGN KEY (`modified_by`) REFERENCES `user`(`id`) ON UPDATE NO ACTION ON DELETE SET NULL
        );")->execute();
        
        $this->db->createCommand("CREATE TABLE `subject`(
            `id` INT(11) NOT NULL AUTO_INCREMENT,
            `guid` VARCHAR(40) NOT NULL,
            `name` VARCHAR(100) NOT NULL,
            `code` VARCHAR(20),
            `is_practical` TINYINT(1) DEFAULT 0,
            `is_active` TINYINT(1) DEFAULT 1,
            `is_deleted` TINYINT(1) DEFAULT 0, 
            `created_on` INT(11),
            `created_by` INT(11), 
            `modified_on` INT(11), 
            `modified_by` INT(11),
            PRIMARY KEY (`id`),
            UNIQUE INDEX `subject_guid` (`guid`),
            CONSTRAINT `subject_created_by` FOREIGN KEY (`created_by`) REFERENCES `user`(`id`) ON UPDATE NO ACTION ON DELETE SET NULL,
            CONSTRAINT `subject_modified_by` FOREIGN KEY (`modified_by`) REFERENCES `user`(`id`) ON UPDATE NO ACTION ON DELETE SET NULL 
        ); ")->execute();
        
        $this->db->createCommand("CREATE TABLE `course_group_subject`(
            `id` INT(11) NOT NULL AUTO_INCREMENT,
            `course_group_id` INT(11) NOT NULL,
            `course_id` INT(11) NOT NULL,
            `subject_id` INT(11) NOT NULL,
            `created_on` INT(11),
            `modified_on` INT(11),
            PRIMARY KEY (`id`),
            CONSTRAINT `course_group_subject_course_group_id` FOREIGN KEY (`course_group_id`) REFERENCES `course_group`(`id`) ON UPDATE NO ACTION ON DELETE CASCADE,
            CONSTRAINT `course_group_subject_course_id` FOREIGN KEY (`course_id`) REFERENCES `course`(`id`) ON UPDATE NO ACTION ON DELETE CASCADE,
            CONSTRAINT `course_group_subject_subject_id` FOREIGN KEY (`subject_id`) REFERENCES `subject`(`id`) ON UPDATE NO ACTION ON DELETE CASCADE 
        );")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180509_155419_add_course_and_subject_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180509_155419_add_course_and_subject_tbl cannot be reverted.\n";

        return false;
    }
    */
}
