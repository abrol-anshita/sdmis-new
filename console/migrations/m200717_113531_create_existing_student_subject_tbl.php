<?php

use yii\db\Migration;

/**
 * Class m200717_113531_create_existing_student_subject_tbl
 */
class m200717_113531_create_existing_student_subject_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("CREATE TABLE `existing_student_subject` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `existing_student_id` int(11) NOT NULL,
            `subject_code` smallint(10) NOT NULL,
            `course_group_id` int(11) NOT NULL,
            `tma_marks` smallint(3) unsigned DEFAULT NULL,
            `tma_revised_marks` smallint(3) unsigned DEFAULT NULL,
            `tma_status` tinyint(1) NOT NULL DEFAULT '0',
            `created_on` int(11) DEFAULT NULL,
            `modified_on` int(11) DEFAULT NULL,
            `created_by` int(11) DEFAULT NULL,
            `modified_by` int(11) DEFAULT NULL,
            PRIMARY KEY (`id`),
            UNIQUE KEY `existing_student_subject_composite` (`existing_student_id`,`subject_code`),
            KEY `existing_student_subject_course_group_id` (`course_group_id`),
            KEY `existing_student_subject_subject_code` (`subject_code`),
            KEY `existing_student_subject_existing_student_id` (`existing_student_id`),
            CONSTRAINT `existing_student_subject_course_group_id` FOREIGN KEY (`course_group_id`) REFERENCES `course_group` (`id`) ON UPDATE NO ACTION,
            CONSTRAINT `existing_student_subject_existing_student_id` FOREIGN KEY (`existing_student_id`) REFERENCES `existing_student` (`id`) ON UPDATE NO ACTION,
            CONSTRAINT `existing_student_subject_subject_code` FOREIGN KEY (`subject_code`) REFERENCES `subject` (`code`) ON UPDATE CASCADE
          ) ENGINE=InnoDB AUTO_INCREMENT=5072183 DEFAULT CHARSET=latin1
        ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m200717_113531_create_existing_student_subject_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m200717_113531_create_existing_student_subject_tbl cannot be reverted.\n";

        return false;
    }
    */
}
