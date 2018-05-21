<?php

use yii\db\Migration;

/**
 * Class m180521_070003_alter_course_group_subject_tbl
 */
class m180521_070003_alter_course_group_subject_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `course_group_subject`   
            CHANGE `course_id` `course_id` SMALLINT(10) NOT NULL,
            CHANGE `subject_id` `subject_id` SMALLINT(10) NOT NULL,
            ADD CONSTRAINT `course_group_subject_course_group_id` FOREIGN KEY (`course_group_id`) REFERENCES `course_group`(`id`) ON UPDATE NO ACTION ON DELETE RESTRICT,
            ADD CONSTRAINT `course_group_subject_course_id` FOREIGN KEY (`course_id`) REFERENCES `course`(`code`) ON UPDATE NO ACTION ON DELETE RESTRICT,
            ADD CONSTRAINT `course_group_subject_subject_id` FOREIGN KEY (`subject_id`) REFERENCES `subject`(`code`) ON UPDATE NO ACTION ON DELETE RESTRICT;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180521_070003_alter_course_group_subject_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180521_070003_alter_course_group_subject_tbl cannot be reverted.\n";

        return false;
    }
    */
}
