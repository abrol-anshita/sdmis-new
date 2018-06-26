<?php

use yii\db\Migration;

/**
 * Class m180612_163241_new_exam_on_demand_table
 */
class m180612_163241_new_exam_on_demand_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("CREATE TABLE `exam_on_demand`( `exam_center_id` INT, `student_id` INT, `subject_code` SMALLINT, `proposed_date` DATE, `confirm_date` DATE, CONSTRAINT `on_demand_student_subject_exam_center_id` FOREIGN KEY (`exam_center_id`) REFERENCES `exam_center`(`id`) ON UPDATE NO ACTION ON DELETE RESTRICT, CONSTRAINT `exam_on_demand_student_id` FOREIGN KEY (`student_id`) REFERENCES `student`(`id`) ON UPDATE NO ACTION ON DELETE RESTRICT, CONSTRAINT `exam_on_demand_subject_id` FOREIGN KEY (`subject_code`) REFERENCES `subject`(`code`) ON UPDATE NO ACTION ON DELETE RESTRICT ); ")->execute();
        $this->db->createCommand("CREATE TABLE `examination_paper`( `id` INT NOT NULL AUTO_INCREMENT, `guid` VARCHAR(36), `course_code` SMALLINT, `subject_code` SMALLINT, `date` DATE, `is_verified` TINYINT(1) DEFAULT 0, `filename` VARCHAR(255), `filecontent` LONGBLOB, `created_by` INT, `created_on` INT, PRIMARY KEY (`id`), UNIQUE INDEX `examination_paper_guid` (`guid`), CONSTRAINT `examination_paper_course_code` FOREIGN KEY (`course_code`) REFERENCES `course`(`code`) ON UPDATE NO ACTION ON DELETE RESTRICT, CONSTRAINT `examination_paper_subject_code` FOREIGN KEY (`subject_code`) REFERENCES `subject`(`code`) ON UPDATE NO ACTION ON DELETE RESTRICT, CONSTRAINT `examination_paper_created_by` FOREIGN KEY (`created_by`) REFERENCES `user`(`id`) ON UPDATE NO ACTION ON DELETE RESTRICT );  ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180612_163241_new_exam_on_demand_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180612_163241_new_exam_on_demand_table cannot be reverted.\n";

        return false;
    }
    */
}
