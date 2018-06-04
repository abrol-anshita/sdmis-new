<?php

use yii\db\Migration;

/**
 * Class m180604_124101_create_student_subject_tbl
 */
class m180604_124101_create_student_subject_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("CREATE TABLE `student_subject`(  
            `student_id` INT NOT NULL,
            `subject_code` SMALLINT(10) NOT NULL,
            `course_group_id` INT NOT NULL,
            `created_on` INT,
            `modified_on` INT,
            INDEX `student_subject_student_id` (`student_id`),
            INDEX `student_subject_subject_code` (`subject_code`),
            INDEX `student_subject_course_group_id` (`course_group_id`),
            CONSTRAINT `student_subject_student_id` FOREIGN KEY (`student_id`) REFERENCES `student`(`id`) ON UPDATE NO ACTION ON DELETE RESTRICT,
            CONSTRAINT `student_subject_subject_code` FOREIGN KEY (`subject_code`) REFERENCES `subject`(`code`) ON UPDATE NO ACTION ON DELETE RESTRICT,
            CONSTRAINT `student_subject_course_group_id` FOREIGN KEY (`course_group_id`) REFERENCES `course_group`(`id`) ON UPDATE NO ACTION ON DELETE RESTRICT
          );")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180604_124101_create_student_subject_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180604_124101_create_student_subject_tbl cannot be reverted.\n";

        return false;
    }
    */
}
