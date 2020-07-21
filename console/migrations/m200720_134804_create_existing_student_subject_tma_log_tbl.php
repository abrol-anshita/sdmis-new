<?php

use yii\db\Migration;

/**
 * Class m200720_134804_create_existing_student_subject_tma_log_tbl
 */
class m200720_134804_create_existing_student_subject_tma_log_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("CREATE TABLE `existing_student_subject_tma_log` (
            `existing_student_id` int(11) NOT NULL,
            `subject_code` smallint(10) NOT NULL,
            `tma_marks` smallint(2) unsigned NOT NULL,
            `status` tinyint(1) NOT NULL,
            `role_id` int(11) NOT NULL,
            `created_on` int(11) DEFAULT NULL,
            `created_by` int(11) NOT NULL,
            KEY `existing_student_tma_existing_student_id_idx` (`existing_student_id`),
            KEY `existing_student_tma_subject_code_idx` (`subject_code`),
            KEY `existing_student_tma_role_id_idx` (`role_id`),
            KEY `existing_student_tma_created_by_idx` (`created_by`),
            CONSTRAINT `existing_student_tma_created_by` FOREIGN KEY (`created_by`) REFERENCES `user` (`id`) ON UPDATE NO ACTION,
            CONSTRAINT `existing_student_tma_existing_student_id` FOREIGN KEY (`existing_student_id`) REFERENCES `existing_student` (`id`) ON UPDATE NO ACTION,
            CONSTRAINT `existing_student_tma_role_id` FOREIGN KEY (`role_id`) REFERENCES `role` (`id`) ON UPDATE NO ACTION,
            CONSTRAINT `existing_student_tma_subject_code` FOREIGN KEY (`subject_code`) REFERENCES `subject` (`code`) ON UPDATE NO ACTION
          ) ENGINE=InnoDB DEFAULT CHARSET=latin1
          ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m200720_134804_create_existing_student_subject_tma_log_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m200720_134804_create_existing_student_subject_tma_log_tbl cannot be reverted.\n";

        return false;
    }
    */
}
