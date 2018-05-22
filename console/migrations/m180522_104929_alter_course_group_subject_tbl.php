<?php

use yii\db\Migration;

/**
 * Class m180522_104929_alter_course_group_subject_tbl
 */
class m180522_104929_alter_course_group_subject_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `course_group_subject`   
            CHANGE `subject_id` `subject_code` SMALLINT(10) NOT NULL;")->execute();
        
        $this->db->createCommand("ALTER TABLE `course_group_subject`   
            DROP INDEX `course_group_subject_subject_id`,
            ADD  INDEX `course_group_subject_subject_code` (`subject_code`);")->execute();
        
        $this->db->createCommand("ALTER TABLE `course_group_subject` 
                ADD CONSTRAINT `course_group_subject_subject_code` FOREIGN KEY (`subject_code`) REFERENCES `subject`(`code`) ON UPDATE NO ACTION,
                DROP FOREIGN KEY `course_group_subject_subject_id`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180522_104929_alter_course_group_subject_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180522_104929_alter_course_group_subject_tbl cannot be reverted.\n";

        return false;
    }
    */
}
