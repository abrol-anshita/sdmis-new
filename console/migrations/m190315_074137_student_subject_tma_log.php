<?php

use yii\db\Migration;

/**
 * Class m190315_074137_student_subject_tma_log
 */
class m190315_074137_student_subject_tma_log extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        Yii::$app->db->createCommand("")->execute("CREATE TABLE `student_subject_tma_log` (
            `student_id` int(11) NOT NULL,
            `subject_code` smallint(10) NOT NULL,
            `tma_marks` smallint(2) unsigned NOT NULL,
            `status` tinyint(1) NOT NULL,
            `role_id` int(11) NOT NULL,
            `created_on` int(11) DEFAULT NULL,
            `created_by` int(11) NOT NULL,
            KEY `student_tma_student_id_idx` (`student_id`),
            KEY `student_tma_subject_code_idx` (`subject_code`),
            KEY `student_tma_role_id_idx` (`role_id`),
            KEY `student_tma_created_by_idx` (`created_by`),
            CONSTRAINT `student_tma_created_by` FOREIGN KEY (`created_by`) REFERENCES `user` (`id`) ON UPDATE NO ACTION,
            CONSTRAINT `student_tma_role_id` FOREIGN KEY (`role_id`) REFERENCES `role` (`id`) ON UPDATE NO ACTION,
            CONSTRAINT `student_tma_student_id` FOREIGN KEY (`student_id`) REFERENCES `student` (`id`) ON UPDATE NO ACTION,
            CONSTRAINT `student_tma_subject_code` FOREIGN KEY (`subject_code`) REFERENCES `subject` (`code`) ON UPDATE NO ACTION
          ) ENGINE=InnoDB DEFAULT CHARSET=latin1;"
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m190315_074137_student_subject_tma_log cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m190315_074137_student_subject_tma_log cannot be reverted.\n";

        return false;
    }
    */
}
