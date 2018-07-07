<?php

use yii\db\Migration;

/**
 * Class m180707_073826_alter_student_center_table
 */
class m180707_073826_alter_student_center_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
//        $this->db->createCommand("ALTER TABLE `student_study_center` DROP COLUMN `study_center_code`; ")->execute();
//        $this->db->createCommand("ALTER TABLE `student_study_center` ADD COLUMN `study_center_id` INT NULL AFTER `student_id`, ADD CONSTRAINT `student_study_center_student_id` FOREIGN KEY (`student_id`) REFERENCES `student`(`id`) ON UPDATE NO ACTION ON DELETE RESTRICT, ADD CONSTRAINT `student_study_center_id` FOREIGN KEY (`study_center_id`) REFERENCES `study_center`(`id`) ON UPDATE NO ACTION ON DELETE RESTRICT; ")->execute();
//    
        //$this->db->createCommand("ALTER TABLE `student` DROP COLUMN `study_center_code`, DROP INDEX `student_study_center_code`, DROP FOREIGN KEY `student_study_center_code`; ")->execute();
        $this->db->createCommand("ALTER TABLE `student` ADD COLUMN `study_center_id` INT NULL AFTER `course_code`, ADD CONSTRAINT `students_study_center_id` FOREIGN KEY (`study_center_id`) REFERENCES `study_center`(`id`) ON UPDATE NO ACTION; ")->execute();
        
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180707_073826_alter_student_center_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180707_073826_alter_student_center_table cannot be reverted.\n";

        return false;
    }
    */
}
