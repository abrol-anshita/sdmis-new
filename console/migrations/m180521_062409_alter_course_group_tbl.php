<?php

use yii\db\Migration;

/**
 * Class m180521_062409_alter_course_group_tbl
 */
class m180521_062409_alter_course_group_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `course_group`   
            CHANGE `course_id` `course_id` SMALLINT(10) NULL;")->execute();
        
        $this->db->createCommand("ALTER TABLE `course_group`  
            ADD CONSTRAINT `course_group_course_id` FOREIGN KEY (`course_id`) REFERENCES `course`(`code`) ON UPDATE NO ACTION ON DELETE NO ACTION,
            ADD CONSTRAINT `course_group_parent_id` FOREIGN KEY (`parent_id`) REFERENCES `course_group`(`id`) ON UPDATE NO ACTION ON DELETE NO ACTION;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180521_062409_alter_course_group_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180521_062409_alter_course_group_tbl cannot be reverted.\n";

        return false;
    }
    */
}
